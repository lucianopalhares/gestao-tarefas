# Contexto do Projeto - API de Gestão de Tarefas

## Padrões de Código
- Framework: Laravel 11 (PHP 8.4)
- Tipagem: Strict Typing (declare(strict_types=1);)
- Arquitetura: Domain-Driven Design (DDD) com módulos isolados
- Padrões: SOLID, Clean Code, PSR-12, Repository Pattern, DTOs

## Arquitetura DDD

### Estrutura de Módulos
Cada módulo de negócio (Categorias, Tarefas) possui sua própria estrutura completa em `app/Modules/{Modulo}/`:

**Domain (Domínio)**
- `Domain/Entities/`: Entidades de domínio (ex: Categoria.php, Tarefa.php)
- `Domain/Repositories/`: Interfaces de repositórios (ex: CategoriaRepositoryInterface.php)

**Application (Aplicação)**
- `Application/Services/`: Casos de uso e lógica de negócio (ex: CategoriaService.php)
- `Application/DTOs/`: Data Transfer Objects imutáveis (ex: CreateCategoriaDTO.php, UpdateCategoriaDTO.php)

**Infrastructure (Infraestrutura)**
- `Infrastructure/Repositories/`: Implementações Eloquent (ex: EloquentCategoriaRepository.php)

### Camada de Apresentação
Localizada em `app/Http/`:
- `Controllers/Api/`: Recebem requisições e delegam para Services
- `Requests/`: Form Requests para validação
- `Resources/`: Transformação de dados para JSON

### Princípios Fundamentais
1. **Inversão de Dependência**: Services dependem de interfaces, não de implementações concretas
2. **DTOs**: Objetos imutáveis para transferência de dados entre camadas
3. **Repository Pattern**: Abstração da camada de persistência
4. **Dependency Injection**: Bindings configurados em `AppServiceProvider`

## Regras de Base de Dados e Modelo
- IDs: Usar obrigatoriamente UUID (v4)
- Nomes: Tabelas e colunas em snake_case (Português)
- Base de Dados: PostgreSQL
- Prioridades: [urgente, alta, media, baixa]
- Status: [pendente, em_andamento, concluida, cancelada]

## Fluxo de Desenvolvimento

### Ao Criar/Modificar um Módulo
1. **Definir Entidade** em `Domain/Entities/`
2. **Criar Interface de Repositório** em `Domain/Repositories/`
3. **Criar DTOs** em `Application/DTOs/` (CreateDTO, UpdateDTO)
4. **Implementar Service** em `Application/Services/` usando DTOs e interface de repositório
5. **Implementar Repositório Eloquent** em `Infrastructure/Repositories/`
6. **Configurar Binding** no `AppServiceProvider`
7. **Criar Controller** que transforma Requests em DTOs e chama Service
8. **Criar Form Requests** para validação de entrada
9. **Criar Resources** para formatação de saída

### Exemplo de Fluxo de Requisição
```
Request → FormRequest (validação)
       → Controller (cria DTO a partir do Request)
       → Service (recebe DTO, usa Repository Interface)
       → Repository Implementation (Eloquent)
       → Database (PostgreSQL)
```

## Comandos Úteis
- Testes: `php artisan test`
- Análise Estática: `composer analyze` (PHPStan/Larastan Nível 5)
- Estilo de Código: `./vendor/bin/pint`
- Docker: `docker-compose exec app php artisan [comando]`

## Qualidade de Código
- **PHPStan/Larastan**: Análise estática configurada no nível 5
- **Testes**: 27 testes Feature com 145 assertions (SQLite in-memory)
- **PSR-12**: Formatação automática com Laravel Pint
- **Strict Types**: Obrigatório em todos os arquivos PHP
- **PHPDoc**: Documentação completa em Services e Repositories

## Referências de Arquitetura
- ADR 0001: Decisão de adoção de DDD em `docs/adr/0001-escolha-da-arquitetura-ddd.md`
