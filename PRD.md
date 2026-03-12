# PRD — App de Controle de Escalas de Plantão

## 1. Visão do Produto

Aplicativo mobile simples para controle de escalas de trabalho em múltiplos empregos com diferentes ciclos de plantão (ex: 12/36 e 12/60).

O sistema calcula automaticamente os dias de trabalho no mês atual e identifica conflitos entre escalas, permitindo que o usuário visualize facilmente quando será necessário trocar plantões.

O foco principal do produto é **visualização rápida e clara da agenda de trabalho**.

---

# 2. Problema

Profissionais da saúde frequentemente trabalham em mais de um emprego com escalas diferentes.

Essas escalas criam dificuldades como:

- dificuldade de prever plantões futuros
- risco de conflito de escala
- necessidade manual de calcular dias de trabalho
- dificuldade de visualizar o mês completo

Hoje muitos profissionais resolvem isso com:

- calendário manual
- planilhas
- memória

O aplicativo automatiza esse cálculo.

---

# 3. Objetivos do Produto

O sistema deve permitir que o usuário:

- visualizar todos os plantões do mês
- detectar conflitos automaticamente
- saber quantos plantões terá no mês
- prever conflitos futuros
- reduzir necessidade de cálculos manuais

---

# 4. Público-alvo

Principal:

- enfermeiros
- técnicos de enfermagem
- médicos plantonistas
- profissionais que trabalham em múltiplos plantões

Características:

- usam muito celular
- precisam de consulta rápida
- preferem interfaces simples

---

# 5. Escopo do MVP

O MVP deve conter apenas funcionalidades essenciais.

### Cadastro de escalas

O usuário cadastra seus empregos.

Campos:

- Nome do trabalho
  exemplo: UPA / JULIA
- Tipo de escala
  exemplo:
  - 12/36
  - 12/60
  - customizado
- Data do primeiro plantão (data base)

---

### Cálculo automático de escala

O sistema deve:

- calcular os dias de plantão automaticamente
- gerar escala do mês atual
- permitir visualizar meses futuros

---

### Visualização de calendário

Calendário mensal mostrando:

- dias de trabalho
- dias de folga
- conflitos

---

### Identificação de conflitos

Quando dois empregos têm plantão no mesmo dia:

- o sistema marca o dia como **conflito**
- mostra alerta visual

---

### Estatísticas do mês

Mostrar:

- quantidade de plantões por emprego
- quantidade de conflitos

---

# 6. Funcionalidades futuras (fora do MVP)

Sugestões para evolução:

- sugestão automática de troca de plantão
- exportar calendário
- notificação antes do plantão
- integração com Google Calendar
- widget para tela do celular
- previsão de conflitos em vários meses

---

# 7. Regras de negócio

### Escala 12/36

Ciclo:

48 horas

Equivalente a:

1 dia trabalha

1 dia folga

---

### Escala 12/60

Ciclo:

72 horas

Equivalente a:

1 dia trabalha

2 dias folga

---

### Cálculo

Para cada dia:

```
dias_passados = data_atual - data_inicio
```

Se:

```
dias_passados % ciclo_dias == 0
```

Então:

```
dia_de_trabalho
```

---

### Conflito

Se dois empregos possuem plantão no mesmo dia:

```
conflito = true
```

---

# 8. Estrutura de dados

Modelo simples.

### Escala

```
id
nome
tipo_escala
ciclo_dias
data_inicio
cor
```

---

### Evento de plantão (gerado dinamicamente)

```
data
escala_id
tipo

tipos:
TRABALHO
FOLGA
CONFLITO
```

---

# 9. Experiência do usuário

O aplicativo deve priorizar:

- rapidez
- clareza
- poucas telas
- poucos cliques

Fluxo ideal:

```
Abrir app
↓
ver calendário do mês
↓
dias de plantão destacados
↓
dias de conflito em vermelho
```

---

# 10. Interface visual

Sugestão de cores:

UPA → azul

JULIA → verde

Conflito → vermelho

---

Exemplo:

```
1 🔵
2 ⚪
3 🟢
4 ⚪
5 🔴
```

---

# 11. Telas do aplicativo

### Tela principal

Calendário do mês.

Cada dia mostra:

- plantões
- conflitos

---

### Tela de cadastro de escala

Campos:

- nome do emprego
- tipo de escala
- data do primeiro plantão
- cor

---

### Tela de detalhes do dia

Mostra:

```
Plantões do dia

UPA — Trabalha
JULIA — Trabalha

⚠ Conflito detectado
```

---

# 12. Stack sugerida

Para simplicidade:

Frontend

- React Native (Expo)

ou

- Flutter

Backend (opcional)

- armazenamento local
- SQLite

ou

- AsyncStorage

---

# 13. Métricas de sucesso

O sistema é útil se:

- usuário consulta o app diariamente
- conflitos são detectados antes do plantão
- usuário não precisa calcular escalas manualmente
