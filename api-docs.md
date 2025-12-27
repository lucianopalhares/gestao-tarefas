# API de Gestão de Tarefas - Documentação

API RESTful desenvolvida em Laravel 11 para gerenciamento de tarefas e categorias.

## Informações Gerais

- **Base URL**: `http://localhost:8000/api`
- **Formato**: JSON
- **IDs**: UUID v4
- **Datas**: Formato `Y-m-d H:i:s` (ex: `2025-12-27 14:30:00`)

## Status Codes

| Código | Descrição |
|--------|-----------|
| 200 | OK - Requisição bem-sucedida |
| 201 | Created - Recurso criado com sucesso |
| 404 | Not Found - Recurso não encontrado |
| 422 | Unprocessable Entity - Erro de validação |

---

## Categorias

### Listar Todas as Categorias

**Endpoint:** `GET /api/categorias`

**Exemplo curl:**
```bash
curl -X GET http://localhost:8000/api/categorias \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "data": [
    {
      "id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "nome": "Trabalho",
      "cor": "#3B82F6",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    },
    {
      "id": "b41fecb4-8c11-4a47-bc60-b4e6f160859f",
      "nome": "Pessoal",
      "cor": "#10B981",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    }
  ]
}
```

---

### Criar Nova Categoria

**Endpoint:** `POST /api/categorias`

**Campos Obrigatórios:**
- `nome` (string, max: 255, único)
- `cor` (string, formato: #RRGGBB)

**Exemplo curl:**
```bash
curl -X POST http://localhost:8000/api/categorias \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nome": "Projetos",
    "cor": "#F59E0B"
  }'
```

**Payload JSON:**
```json
{
  "nome": "Projetos",
  "cor": "#F59E0B"
}
```

**Resposta (201):**
```json
{
  "data": {
    "id": "8e3c9a4d-1b2f-4c5e-a3d7-9f6e8b2c1a5d",
    "nome": "Projetos",
    "cor": "#F59E0B",
    "created_at": "2025-12-27 15:45:00",
    "updated_at": "2025-12-27 15:45:00"
  }
}
```

---

### Buscar Categoria por ID

**Endpoint:** `GET /api/categorias/{id}`

**Exemplo curl:**
```bash
curl -X GET http://localhost:8000/api/categorias/654b7592-6065-4673-8ba1-0617ce61c461 \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "data": {
    "id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "nome": "Trabalho",
    "cor": "#3B82F6",
    "created_at": "2025-12-27 14:30:00",
    "updated_at": "2025-12-27 14:30:00"
  }
}
```

**Resposta de Erro (404):**
```json
{
  "message": "Categoria não encontrada."
}
```

---

### Atualizar Categoria

**Endpoint:** `PUT /api/categorias/{id}`

**Campos Opcionais:**
- `nome` (string, max: 255, único)
- `cor` (string, formato: #RRGGBB)

**Exemplo curl:**
```bash
curl -X PUT http://localhost:8000/api/categorias/654b7592-6065-4673-8ba1-0617ce61c461 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "nome": "Trabalho Urgente",
    "cor": "#EF4444"
  }'
```

**Payload JSON:**
```json
{
  "nome": "Trabalho Urgente",
  "cor": "#EF4444"
}
```

**Resposta (200):**
```json
{
  "data": {
    "id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "nome": "Trabalho Urgente",
    "cor": "#EF4444",
    "created_at": "2025-12-27 14:30:00",
    "updated_at": "2025-12-27 15:50:00"
  }
}
```

---

### Remover Categoria

**Endpoint:** `DELETE /api/categorias/{id}`

**Exemplo curl:**
```bash
curl -X DELETE http://localhost:8000/api/categorias/654b7592-6065-4673-8ba1-0617ce61c461 \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "message": "Categoria removida com sucesso."
}
```

**Observação:** A remoção de uma categoria remove todas as tarefas associadas (CASCADE).

---

## Tarefas

### Listar Todas as Tarefas

**Endpoint:** `GET /api/tarefas`

**Exemplo curl:**
```bash
curl -X GET http://localhost:8000/api/tarefas \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "data": [
    {
      "id": "918a24e7-4d4f-4229-b644-b600eb5bcf70",
      "titulo": "Reunião de planejamento trimestral",
      "descricao": "Reunião com a equipe para definir metas do próximo trimestre",
      "categoria": {
        "id": "654b7592-6065-4673-8ba1-0617ce61c461",
        "nome": "Trabalho",
        "cor": "#3B82F6",
        "created_at": "2025-12-27 14:30:00",
        "updated_at": "2025-12-27 14:30:00"
      },
      "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "prioridade": "alta",
      "status": "pendente",
      "data_vencimento": "2025-12-30 14:30:00",
      "data_conclusao": null,
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    }
  ]
}
```

---

### Criar Nova Tarefa

**Endpoint:** `POST /api/tarefas`

**Campos Obrigatórios:**
- `titulo` (string, max: 200)
- `categoria_id` (UUID, deve existir)
- `prioridade` (enum: `urgente`, `alta`, `media`, `baixa`)
- `data_vencimento` (datetime)

**Campos Opcionais:**
- `descricao` (text, nullable)
- `status` (enum: `pendente`, `em_andamento`, `concluida`, `cancelada`, default: `pendente`)
- `data_conclusao` (datetime, nullable)

**Exemplo curl:**
```bash
curl -X POST http://localhost:8000/api/tarefas \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "titulo": "Implementar autenticação JWT",
    "descricao": "Adicionar autenticação usando Laravel Sanctum",
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "urgente",
    "status": "em_andamento",
    "data_vencimento": "2025-12-28 18:00:00"
  }'
```

**Payload JSON:**
```json
{
  "titulo": "Implementar autenticação JWT",
  "descricao": "Adicionar autenticação usando Laravel Sanctum",
  "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
  "prioridade": "urgente",
  "status": "em_andamento",
  "data_vencimento": "2025-12-28 18:00:00"
}
```

**Resposta (201):**
```json
{
  "data": {
    "id": "a2f8d9c3-7e4b-4f1a-9d6c-3b5e8a2c7f1d",
    "titulo": "Implementar autenticação JWT",
    "descricao": "Adicionar autenticação usando Laravel Sanctum",
    "categoria": {
      "id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "nome": "Trabalho",
      "cor": "#3B82F6",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    },
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "urgente",
    "status": "em_andamento",
    "data_vencimento": "2025-12-28 18:00:00",
    "data_conclusao": null,
    "created_at": "2025-12-27 16:00:00",
    "updated_at": "2025-12-27 16:00:00"
  }
}
```

---

### Buscar Tarefa por ID

**Endpoint:** `GET /api/tarefas/{id}`

**Exemplo curl:**
```bash
curl -X GET http://localhost:8000/api/tarefas/918a24e7-4d4f-4229-b644-b600eb5bcf70 \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "data": {
    "id": "918a24e7-4d4f-4229-b644-b600eb5bcf70",
    "titulo": "Reunião de planejamento trimestral",
    "descricao": "Reunião com a equipe para definir metas do próximo trimestre",
    "categoria": {
      "id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "nome": "Trabalho",
      "cor": "#3B82F6",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    },
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "alta",
    "status": "pendente",
    "data_vencimento": "2025-12-30 14:30:00",
    "data_conclusao": null,
    "created_at": "2025-12-27 14:30:00",
    "updated_at": "2025-12-27 14:30:00"
  }
}
```

---

### Atualizar Tarefa

**Endpoint:** `PUT /api/tarefas/{id}`

**Campos Opcionais:**
- Todos os campos são opcionais (atualização parcial)

**Exemplo curl:**
```bash
curl -X PUT http://localhost:8000/api/tarefas/918a24e7-4d4f-4229-b644-b600eb5bcf70 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "titulo": "Reunião de planejamento trimestral - URGENTE",
    "prioridade": "urgente",
    "status": "em_andamento"
  }'
```

**Payload JSON:**
```json
{
  "titulo": "Reunião de planejamento trimestral - URGENTE",
  "prioridade": "urgente",
  "status": "em_andamento"
}
```

**Resposta (200):**
```json
{
  "data": {
    "id": "918a24e7-4d4f-4229-b644-b600eb5bcf70",
    "titulo": "Reunião de planejamento trimestral - URGENTE",
    "descricao": "Reunião com a equipe para definir metas do próximo trimestre",
    "categoria": {
      "id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "nome": "Trabalho",
      "cor": "#3B82F6",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    },
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "urgente",
    "status": "em_andamento",
    "data_vencimento": "2025-12-30 14:30:00",
    "data_conclusao": null,
    "created_at": "2025-12-27 14:30:00",
    "updated_at": "2025-12-27 16:15:00"
  }
}
```

---

### Marcar Tarefa como Concluída

**Endpoint:** `PATCH /api/tarefas/{id}/concluir`

**Exemplo curl:**
```bash
curl -X PATCH http://localhost:8000/api/tarefas/918a24e7-4d4f-4229-b644-b600eb5bcf70/concluir \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "data": {
    "id": "918a24e7-4d4f-4229-b644-b600eb5bcf70",
    "titulo": "Reunião de planejamento trimestral",
    "descricao": "Reunião com a equipe para definir metas do próximo trimestre",
    "categoria": {
      "id": "654b7592-6065-4673-8ba1-0617ce61c461",
      "nome": "Trabalho",
      "cor": "#3B82F6",
      "created_at": "2025-12-27 14:30:00",
      "updated_at": "2025-12-27 14:30:00"
    },
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "alta",
    "status": "concluida",
    "data_vencimento": "2025-12-30 14:30:00",
    "data_conclusao": "2025-12-27 16:20:00",
    "created_at": "2025-12-27 14:30:00",
    "updated_at": "2025-12-27 16:20:00"
  }
}
```

**Observação:** Este endpoint automaticamente:
- Altera o `status` para `concluida`
- Define `data_conclusao` com a data/hora atual

---

### Remover Tarefa

**Endpoint:** `DELETE /api/tarefas/{id}`

**Exemplo curl:**
```bash
curl -X DELETE http://localhost:8000/api/tarefas/918a24e7-4d4f-4229-b644-b600eb5bcf70 \
  -H "Accept: application/json"
```

**Resposta (200):**
```json
{
  "message": "Tarefa removida com sucesso."
}
```

---

## Enums Válidos

### Prioridade
- `urgente`
- `alta`
- `media`
- `baixa`

### Status
- `pendente` (padrão)
- `em_andamento`
- `concluida`
- `cancelada`

---

## Exemplos de Erros de Validação

### Erro 422 - Campo Obrigatório Ausente

**Requisição:**
```bash
curl -X POST http://localhost:8000/api/categorias \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"cor": "#FF5733"}'
```

**Resposta (422):**
```json
{
  "message": "O nome da categoria é obrigatório. (and 1 more error)",
  "errors": {
    "nome": [
      "O nome da categoria é obrigatório."
    ]
  }
}
```

### Erro 422 - Enum Inválido

**Requisição:**
```bash
curl -X POST http://localhost:8000/api/tarefas \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "titulo": "Teste",
    "categoria_id": "654b7592-6065-4673-8ba1-0617ce61c461",
    "prioridade": "super_urgente",
    "data_vencimento": "2025-12-28 18:00:00"
  }'
```

**Resposta (422):**
```json
{
  "message": "A prioridade deve ser: urgente, alta, media ou baixa.",
  "errors": {
    "prioridade": [
      "A prioridade deve ser: urgente, alta, media ou baixa."
    ]
  }
}
```

---

## Testes

Execute os testes automatizados:

```bash
docker compose exec app php artisan test
```

**Cobertura:**
- 10 testes para Categorias
- 15 testes para Tarefas
- Total: 27 testes com 145 assertions
