#!/usr/bin/env bash
set -euo pipefail

# ---------------------------------------------------------------------------
# App Plantões - Script de deploy
# Uso: bash scripts/deploy.sh
# ---------------------------------------------------------------------------

APP_DIR="/var/www/sites/app_plantoes"
COMPOSE_FILE="docker-compose.prod.yml"
LOG_FILE="$APP_DIR/scripts/deploy.log"
ROLLING_BACK=false

log() { echo "[$(date '+%Y-%m-%d %H:%M:%S')] $*" | tee -a "$LOG_FILE"; }

dc() { docker compose -f "$COMPOSE_FILE" "$@"; }

rollback() {
    if [ "$ROLLING_BACK" = true ]; then
        log "ERRO CRITICO: Rollback falhou. Intervencao manual necessaria."
        exit 2
    fi
    ROLLING_BACK=true

    log "ERRO: Deploy falhou. Revertendo para $PREV_COMMIT"
    cd "$APP_DIR"
    git checkout "$PREV_COMMIT" -- .
    dc build app
    dc up -d app
    wait_for_healthy app 60
    dc up -d --force-recreate nginx
    log "Rollback concluido."
    exit 1
}

trap rollback ERR

# -- Funcoes utilitarias ----------------------------------------------------

wait_for_healthy() {
    local service=$1 max_wait=${2:-60} elapsed=0
    log "Aguardando $service ficar saudavel (max ${max_wait}s)..."
    while [ $elapsed -lt $max_wait ]; do
        local status
        local container_name
        container_name=$(dc ps -q "$service" 2>/dev/null)
        status=$(docker inspect --format='{{.State.Health.Status}}' "$container_name" 2>/dev/null || echo "missing")
        if [ "$status" = "healthy" ]; then
            log "$service saudavel em ${elapsed}s."
            return 0
        fi
        sleep 2
        elapsed=$((elapsed + 2))
    done
    log "AVISO: $service nao ficou saudavel em ${max_wait}s (status: $status)."
    return 1
}

dump_diagnostics() {
    log "=== DIAGNOSTICO ==="
    dc logs --tail=30 app 2>&1 | tee -a "$LOG_FILE"
    dc logs --tail=15 nginx 2>&1 | tee -a "$LOG_FILE"
    dc ps 2>&1 | tee -a "$LOG_FILE"
    log "=== FIM DIAGNOSTICO ==="
}

# -- 1. Estado atual para rollback -----------------------------------------
cd "$APP_DIR"
PREV_COMMIT=$(git rev-parse HEAD)
log "Deploy iniciado. Commit atual: $PREV_COMMIT"

# -- 2. Baixar codigo mais recente -----------------------------------------
log "Baixando codigo..."
git fetch origin main
git reset --hard origin/main
NEW_COMMIT=$(git rev-parse HEAD)
log "Atualizado para: $NEW_COMMIT"

if [ "$PREV_COMMIT" = "$NEW_COMMIT" ]; then
    log "Nenhuma alteracao para deploy. Saindo."
    exit 0
fi

# -- 3. Rebuild e restart containers ---------------------------------------
log "Buildando imagem..."
dc build app

log "Subindo containers..."
dc up -d app

wait_for_healthy app 60

# -- 3.1. Migrations ---------------------------------------------------------
log "Executando migrations..."
dc exec app php artisan migrate --force

# Recria nginx para reconectar ao app atualizado
log "Recarregando nginx..."
dc up -d --force-recreate nginx

# -- 4. Health check -------------------------------------------------------
log "Verificando saude da aplicacao..."
MAX_RETRIES=10
RETRY_INTERVAL=3
HTTP_CODE="000"
for i in $(seq 1 $MAX_RETRIES); do
    HTTP_CODE=$(curl -sf --max-time 5 -o /dev/null -w "%{http_code}" http://127.0.0.1:9001/up 2>/dev/null || echo "000")
    if [ "$HTTP_CODE" = "200" ]; then
        log "Health check OK (HTTP $HTTP_CODE) na tentativa $i."
        break
    fi
    log "Tentativa $i/$MAX_RETRIES - HTTP $HTTP_CODE. Aguardando ${RETRY_INTERVAL}s..."
    sleep "$RETRY_INTERVAL"
done

if [ "$HTTP_CODE" != "200" ]; then
    log "Health check FALHOU apos $MAX_RETRIES tentativas (HTTP $HTTP_CODE)."
    dump_diagnostics
    false
fi

log "Deploy concluido com sucesso. $PREV_COMMIT -> $NEW_COMMIT"
