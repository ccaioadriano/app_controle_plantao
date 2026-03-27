# Controle de Escalas de Plantao

Aplicacao web mobile-first para profissionais da saude que trabalham em multiplos empregos com diferentes ciclos de plantao (ex: 12/36h e 12/60h). O app calcula automaticamente os dias de trabalho e detecta conflitos entre escalas.

## Problema

Profissionais da saude frequentemente trabalham em mais de um emprego com escalas diferentes, o que gera:

- Dificuldade de prever plantoes futuros
- Risco de conflito entre escalas
- Necessidade de calculos manuais repetitivos
- Falta de visao consolidada do mes

Este app automatiza o calculo e a visualizacao, substituindo planilhas e anotacoes manuais.

## Funcionalidades

- **Calendario mensal** com navegacao entre meses e destaque visual dos dias de trabalho
- **Cadastro de escalas** com nome, tipo (12/36, 12/60 ou customizado), data de inicio e cor
- **Deteccao automatica de conflitos** quando duas escalas coincidem no mesmo dia
- **Estatisticas mensais** com contagem de plantoes por emprego e total de conflitos
- **Calculo dinamico** — eventos de trabalho/folga sao computados em tempo real, sem persistencia

## Stack

| Camada | Tecnologia |
|---|---|
| Backend | Laravel 12 |
| Frontend reativo | Livewire 4 |
| Estilos | Tailwind CSS 4 (mobile-first) |
| Banco de dados | SQLite |
| Testes | PHPUnit 11 |
| Formatacao | Laravel Pint |
| Build de assets | Vite 7 |

## Pre-requisitos

- PHP >= 8.2
- Composer
- Node.js e npm

## Instalacao

```bash
# Clone o repositorio
git clone <url-do-repositorio>
cd app_controle_plantao

# Setup completo (instala dependencias, gera .env, roda migrations, builda assets)
composer run setup
```

O comando `setup` executa automaticamente:
1. `composer install`
2. Copia `.env.example` para `.env` (se nao existir)
3. `php artisan key:generate`
4. `php artisan migrate --force`
5. `npm install`
6. `npm run build`

## Uso

```bash
# Desenvolvimento (servidor Laravel + queue + logs + Vite em paralelo)
composer run dev
```

O app estara disponivel em `http://localhost:8000`.

### Rotas principais

| Rota | Descricao |
|---|---|
| `/calendario` | Calendario mensal com visualizacao de plantoes |
| `/escalas` | Lista de escalas cadastradas |
| `/escalas/criar` | Cadastro de nova escala |
| `/escalas/{id}/editar` | Edicao de escala existente |
| `/estatisticas` | Estatisticas mensais de plantoes e conflitos |

## Arquitetura

### Modelo de dados

O app possui um unico modelo de dominio — `Escala`:

| Campo | Tipo | Descricao |
|---|---|---|
| `nome` | string | Nome do emprego (ex: "UPA", "Hospital Julia") |
| `tipo_escala` | string | Tipo do ciclo: `12_36`, `12_60` ou `customizado` |
| `ciclo_dias` | integer | Duracao do ciclo em dias (2 para 12/36, 3 para 12/60) |
| `data_inicio` | date | Data do primeiro plantao |
| `cor` | string | Cor para identificacao visual |
| `ativo` | boolean | Se a escala esta ativa |

Eventos de plantao (trabalho/folga/conflito) sao **calculados dinamicamente** a cada requisicao — nunca persistidos no banco.

### Services

| Service | Responsabilidade |
|---|---|
| `PlantaoService` | Calcula se um dia e dia de trabalho. Formula: `diasPassados % ciclo_dias === 0` |
| `EscalaService` | CRUD de escalas. Resolve `ciclo_dias` a partir do `tipo_escala` |
| `ConflitoService` | Detecta conflitos e agrega estatisticas a partir do calendario mensal |

### Componentes Livewire

| Componente | Descricao |
|---|---|
| `CalendarioMensal` | Grade do calendario com navegacao e modal de detalhes do dia |
| `EscalaForm` | Formulario de criacao/edicao de escala |
| `EscalaLista` | Listagem com opcao de exclusao |
| `Estatisticas` | Contadores mensais e resumo de conflitos |

## Testes

```bash
# Rodar todos os testes
composer run test

# Rodar um arquivo de teste especifico
php artisan test tests/Unit/SomeTest.php

# Rodar um metodo especifico
php artisan test --filter=test_method_name
```

Os testes utilizam SQLite em memoria (`DB_DATABASE=:memory:`) — nao requerem banco externo.

## Formatacao de codigo

```bash
# Formatar com Laravel Pint
./vendor/bin/pint
```

## Regras de negocio

### Escala 12/36
- Ciclo de 48 horas (2 dias): 1 dia trabalha, 1 dia folga

### Escala 12/60
- Ciclo de 72 horas (3 dias): 1 dia trabalha, 2 dias folga

### Calculo de plantao
```
dias_passados = data_atual - data_inicio
se dias_passados % ciclo_dias == 0 → dia de trabalho
```

### Conflito
Quando duas ou mais escalas ativas coincidem no mesmo dia, o sistema marca como conflito.

## Licenca

Este projeto utiliza o framework Laravel, licenciado sob a [MIT License](https://opensource.org/licenses/MIT).
