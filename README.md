# API de Gestão de Tarefas

API RESTful desenvolvida em Laravel 11 para gerenciamento de tarefas e categorias, utilizando arquitetura Domain-Driven Design (DDD), PostgreSQL, Docker e seguindo os princípios SOLID e Clean Code.

## Características

- **Framework**: Laravel 11 (PHP 8.4)
- **Banco de Dados**: PostgreSQL 16
- **Identificadores**: UUID v4
- **Arquitetura**: Domain-Driven Design (DDD) com módulos isolados
- **Padrões**: Repository Pattern, DTOs, Dependency Injection
- **Validação**: Form Requests com regras robustas
- **Testes**: 27 testes Feature com 145 assertions
- **Análise Estática**: PHPStan/Larastan Nível 5
- **Docker**: Ambiente completamente containerizado

## Requisitos

- Docker
- Docker Compose
- Git

## Instalação

### 1. Clone o repositório

```bash
git clone https://github.com/lucianopalhares/gestao-tarefas.git
cd gestao-tarefas
```

### 2. Configure as variáveis de ambiente

```bash
cp .env.example .env
```

### 3. Suba os containers

```bash
docker compose up -d --build
```

### 4. Gerar chave da aplicação
```bash
docker compose exec app php artisan key:generate
```

### 5. Gerar migrates e dados
```bash
docker compose exec app php artisan migrate --seed
```

### 6. Rodar a suíte de testes (PHPUnit + SQLite in-memory)
```bash
docker compose exec app php artisan test
```

### 7. Rodar a análise estática (PHPStan Nível 5)
```bash
docker compose exec app composer analyze
```

### 8. Acesse a API

A API estará disponível em: `http://localhost:8000/api`

## Como Testar a API

### Documentação Completa

A documentação completa da API com exemplos de chamadas curl, payloads JSON e respostas está disponível em:

📄 **[api-docs.md](./api-docs.md)**

Este arquivo contém:
- Todos os endpoints disponíveis (Categorias e Tarefas)
- Exemplos práticos de requisições curl
- Payloads JSON para POST e PUT
- Respostas de sucesso e erro
- Validações e enums aceitos

### Collections para Insomnia e Postman

Para facilitar os testes, você pode importar as collections prontas disponíveis na raiz do projeto:

#### Insomnia

1. Abra o Insomnia
2. Clique em **Import/Export** → **Import Data** → **From File**
3. Selecione o arquivo **`insomnia-collection.json`**
4. Todas as requisições estarão disponíveis organizadas por recurso

#### Postman

1. Abra o Postman
2. Clique em **Import**
3. Arraste o arquivo **`postman-collection.json`** ou clique em **Upload Files**
4. Confirme a importação

**Variável de Ambiente:**  
Ambas as collections utilizam a variável `base_url` com valor padrão `http://localhost:8000/api`

### Exemplos Rápidos via curl

**Listar Categorias:**
```bash
curl -X GET http://localhost:8000/api/categorias \
  -H "Accept: application/json"
```

**Criar Categoria:**
```bash
curl -X POST http://localhost:8000/api/categorias \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"nome": "Projetos", "cor": "#F59E0B"}'
```

**Listar Tarefas:**
```bash
curl -X GET http://localhost:8000/api/tarefas \
  -H "Accept: application/json"
```

**Criar Tarefa:**
```bash
curl -X POST http://localhost:8000/api/tarefas \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "titulo": "Nova Tarefa",
    "descricao": "Descrição da tarefa",
    "categoria_id": "<UUID_DA_CATEGORIA>",
    "prioridade": "alta",
    "data_vencimento": "2025-12-31 23:59:59"
  }'
```

**Marcar Tarefa como Concluída:**
```bash
curl -X PATCH http://localhost:8000/api/tarefas/<UUID_DA_TAREFA>/concluir \
  -H "Accept: application/json"
```

## Como Executar os Testes

Execute todos os testes automatizados:

```bash
docker compose exec app php artisan test
```

**Resultado esperado:**
- ✅ 27 testes passando
- ✅ 145 assertions
- ✅ Cobertura: CRUD completo de Categorias e Tarefas

### Verificar Código com Pint

```bash
docker compose exec app ./vendor/bin/pint
```

## Estrutura do Projeto

O projeto segue a arquitetura **Domain-Driven Design (DDD)** com módulos isolados:

```
gestao-tarefas/
├── app/
│   ├── Modules/                      # Módulos DDD
│   │   ├── Categorias/
│   │   │   ├── Domain/               # Camada de Domínio
│   │   │   │   ├── Entities/
│   │   │   │   │   └── Categoria.php             # Entidade de domínio
│   │   │   │   └── Repositories/
│   │   │   │       └── CategoriaRepositoryInterface.php
│   │   │   ├── Application/          # Camada de Aplicação
│   │   │   │   ├── Services/
│   │   │   │   │   └── CategoriaService.php      # Casos de uso
│   │   │   │   └── DTOs/
│   │   │   │       ├── CreateCategoriaDTO.php
│   │   │   │       └── UpdateCategoriaDTO.php
│   │   │   └── Infrastructure/       # Camada de Infraestrutura
│   │   │       └── Repositories/
│   │   │           └── EloquentCategoriaRepository.php
│   │   └── Tarefas/
│   │       ├── Domain/
│   │       │   ├── Entities/
│   │       │   │   └── Tarefa.php
│   │       │   └── Repositories/
│   │       │       └── TarefaRepositoryInterface.php
│   │       ├── Application/
│   │       │   ├── Services/
│   │       │   │   └── TarefaService.php
│   │       │   └── DTOs/
│   │       │       ├── CreateTarefaDTO.php
│   │       │       └── UpdateTarefaDTO.php
│   │       └── Infrastructure/
│   │           └── Repositories/
│   │               └── EloquentTarefaRepository.php
│   ├── Http/                         # Camada de Apresentação
│   │   ├── Controllers/Api/
│   │   │   ├── CategoriaController.php
│   │   │   └── TarefaController.php
│   │   ├── Requests/
│   │   │   ├── StoreCategoriaRequest.php
│   │   │   ├── UpdateCategoriaRequest.php
│   │   │   ├── StoreTarefaRequest.php
│   │   │   └── UpdateTarefaRequest.php
│   │   └── Resources/
│   │       ├── CategoriaResource.php
│   │       └── TarefaResource.php
│   ├── Providers/
│   │   └── AppServiceProvider.php    # Bindings de DI
│   └── Traits/
│       └── HasUuid.php                # Trait para UUID v4
├── database/
│   ├── migrations/                    # Migrações de banco de dados
│   ├── factories/                     # Factories para testes
│   └── seeders/                       # Seeders com dados de exemplo
├── tests/Feature/Api/
│   ├── CategoriaTest.php             # 10 testes de Categorias
│   └── TarefaTest.php                # 15 testes de Tarefas
├── routes/
│   └── api.php                       # Rotas da API
├── docs/
│   └── adr/
│       └── 0001-escolha-da-arquitetura-ddd.md  # ADR de arquitetura
├── api-docs.md                       # Documentação completa da API
├── insomnia-collection.json          # Collection Insomnia
├── postman-collection.json           # Collection Postman
└── CLAUDE.md                         # Instruções do projeto
```

## Endpoints da API

### Categorias

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/categorias` | Listar todas as categorias |
| POST | `/api/categorias` | Criar nova categoria |
| GET | `/api/categorias/{id}` | Buscar categoria por UUID |
| PUT | `/api/categorias/{id}` | Atualizar categoria |
| DELETE | `/api/categorias/{id}` | Remover categoria |

### Tarefas

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | `/api/tarefas` | Listar todas as tarefas |
| POST | `/api/tarefas` | Criar nova tarefa |
| GET | `/api/tarefas/{id}` | Buscar tarefa por UUID |
| PUT | `/api/tarefas/{id}` | Atualizar tarefa |
| PATCH | `/api/tarefas/{id}/concluir` | Marcar tarefa como concluída |
| DELETE | `/api/tarefas/{id}` | Remover tarefa |

## Decisões Técnicas

### PHP 8.4
Utilizado para aproveitar as últimas melhorias de performance, tipagem estrita e recursos modernos da linguagem.

### UUID v4
Implementado através da trait `HasUuid` para garantir:
- Identificadores únicos universais
- Segurança (não sequenciais)
- Compatibilidade com sistemas distribuídos
- Independência de auto-increment do banco

### Arquitetura Domain-Driven Design (DDD)
A aplicação foi refatorada de MVC tradicional para DDD, com separação clara de responsabilidades:

**Domain (Domínio)**
- **Entities**: Entidades de domínio com lógica de negócio
- **Repository Interfaces**: Contratos de acesso a dados (inversão de dependência)

**Application (Aplicação)**
- **Services**: Casos de uso e orquestração de operações
- **DTOs**: Objetos de transferência de dados imutáveis

**Infrastructure (Infraestrutura)**
- **Repositories**: Implementações concretas usando Eloquent
- **Persistence**: Interação com banco de dados PostgreSQL

**Presentation (Apresentação)**
- **Controllers**: Recebem requisições HTTP e delegam para Services
- **Requests**: Validação de entrada via Form Requests
- **Resources**: Transformação de dados para JSON

**Benefícios**:
- Desacoplamento total entre camadas
- Testabilidade aprimorada (mocks de repositórios)
- Escalabilidade modular
- Conformidade com princípios SOLID

### Repository Pattern
Abstração da camada de persistência:
- **Interfaces de domínio**: Definem contratos independentes de framework
- **Implementações Eloquent**: Adaptadores para o ORM do Laravel
- **Dependency Injection**: Container do Laravel resolve automaticamente
- **Testabilidade**: Fácil substituição por mocks em testes unitários

### DTOs (Data Transfer Objects)
Objetos imutáveis para transferência de dados:
- **CreateDTO / UpdateDTO**: Encapsulam dados de entrada
- **Desacoplamento**: Services não dependem de Form Requests
- **Reutilização**: DTOs podem ser usados em diferentes contextos
- **Type Safety**: Tipagem estrita garante integridade

### Form Requests
Validações centralizadas com mensagens customizadas em português:
- Validação de enums (prioridade, status)
- Validação de UUIDs e foreign keys
- Validação de formatos (cor hexadecimal)

### API Resources
Transformação consistente de dados para JSON:
- Formatação de datas (Y-m-d H:i:s)
- Inclusão de relacionamentos (eager loading)
- Estrutura padronizada de resposta

### Testes Automatizados
A suíte de testes utiliza **SQLite in-memory**, garantindo que o banco de dados PostgreSQL permaneça intacto com os dados dos seeders durante a execução do QA.
27 testes Feature garantindo:
- CRUD completo de ambos os recursos
- Validações de campos obrigatórios
- Validações de enums e formatos
- Tratamento de erros 404 e 422
- Relacionamentos entre entidades

## Comandos Úteis

```bash
# Executar testes
docker compose exec app php artisan test

# Verificar estilo de código
docker compose exec app ./vendor/bin/pint

# Executar seeders
docker compose exec app php artisan db:seed

# Acessar container da aplicação
docker compose exec app bash

# Acessar banco de dados
docker compose exec db psql -U admin -d gestao_tarefas

# Ver logs da aplicação
docker compose logs -f app

# Limpar cache
docker compose exec app php artisan cache:clear

# Listar rotas
docker compose exec app php artisan route:list
```

## Banco de Dados

### Schema

**Categorias:**
- `id` (UUID, PK)
- `nome` (string, unique)
- `cor` (string, formato #RRGGBB)
- `created_at`, `updated_at`

**Tarefas:**
- `id` (UUID, PK)
- `titulo` (string, max 200)
- `descricao` (text, nullable)
- `categoria_id` (UUID, FK → categorias.id, CASCADE)
- `prioridade` (enum: urgente, alta, media, baixa)
- `status` (enum: pendente, em_andamento, concluida, cancelada)
- `data_vencimento` (datetime)
- `data_conclusao` (datetime, nullable)
- `created_at`, `updated_at`

### Seeders

O projeto inclui seeders com dados realistas:
- **CategoriaSeeder**: 6 categorias (Trabalho, Pessoal, Estudos, Saúde, Compras, Lazer)
- **TarefaSeeder**: 12 tarefas vinculadas às categorias

Execute:
```bash
docker compose exec app php artisan db:seed
```

## Padrões de Código

- **Strict Typing**: `declare(strict_types=1);` em todos os arquivos
- **PSR-12**: Padrão de código seguido
- **SOLID**: Princípios aplicados na arquitetura
- **Clean Code**: Código limpo e legível
- **Nomes em Português**: Tabelas, colunas e campos em português (snake_case)

## Documentação

### Documentação de Arquitetura
- **[ADR 0001 - Adoção de DDD](./docs/adr/0001-escolha-da-arquitetura-ddd.md)**: Decisão de refatoração para Domain-Driven Design

### Documentação de IA
- **[DEV-WORKFLOW.md](./DEV-WORKFLOW.md)**: Configuração do fluxo de desenvolvimento
- **[AI_WORKFLOW.md](./AI_WORKFLOW.md)**: Registro do processo de desenvolvimento
- **[CLAUDE.md](./CLAUDE.md)**: Instruções e contexto do projeto

## Licença

Este projeto foi desenvolvido para fins educacionais e de demonstração.

---

**Desenvolvido com Laravel 11 + PostgreSQL + Docker** 🚀
