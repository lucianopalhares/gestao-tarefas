# ADR 0001: Adoção de Domain-Driven Design (DDD)

**Data:** 2025-12-27
**Status:** Aceito
**Decisores:** Equipe de Desenvolvimento

---

## Contexto

Inicialmente, a API de Gestão de Tarefas foi desenvolvida seguindo o padrão arquitetural MVC (Model-View-Controller) tradicional do Laravel, com a estrutura:

```
app/
├── Models/           (Categoria, Tarefa)
├── Services/         (CategoriaService, TarefaService)
└── Http/Controllers/ (CategoriaController, TarefaController)
```

Embora funcional e adequada para aplicações simples, essa arquitetura apresentava limitações à medida que o sistema crescia:

- **Acoplamento forte** entre camadas (Services dependiam diretamente de Models Eloquent)
- **Testabilidade limitada** (difícil mockar dependências de banco de dados)
- **Falta de separação clara** entre lógica de negócio e infraestrutura
- **Dificuldade de escalabilidade** (adicionar novos módulos exigia modificar estruturas existentes)
- **Dependências diretas** de Form Requests nos Services (violando princípios SOLID)

## Decisão

Decidimos refatorar a aplicação para uma arquitetura baseada em **Domain-Driven Design (DDD)**, organizando o código em módulos isolados com separação clara de responsabilidades:

```
app/Modules/
├── Categorias/
│   ├── Domain/               (Entidades, Interfaces de Repositórios)
│   ├── Application/          (Services, DTOs)
│   └── Infrastructure/       (Implementações Eloquent)
└── Tarefas/
    ├── Domain/
    ├── Application/
    └── Infrastructure/
```

### Princípios Adotados

1. **Separação por Domínio**: Cada módulo de negócio (Categorias, Tarefas) possui sua própria estrutura completa
2. **Inversão de Dependência**: Services dependem de interfaces, não de implementações concretas
3. **DTOs (Data Transfer Objects)**: Objetos imutáveis para transferência de dados, eliminando dependência de Form Requests
4. **Repository Pattern**: Camada de abstração entre domínio e persistência
5. **Dependency Injection**: Container do Laravel resolve automaticamente dependências

## Consequências

### Positivas

- **Escalabilidade**: Novos módulos podem ser adicionados sem afetar código existente
- **Desacoplamento**: Camadas de domínio independentes da infraestrutura (Eloquent, banco de dados)
- **Testabilidade**: Fácil substituir repositórios reais por mocks em testes unitários
- **Manutenibilidade**: Estrutura clara facilita localização e modificação de código
- **Reutilização**: DTOs e interfaces podem ser compartilhados entre diferentes contextos
- **Conformidade com SOLID**: Especialmente princípios de Responsabilidade Única e Inversão de Dependência
- **Evolução independente**: Cada módulo pode evoluir sem impactar outros

### Negativas (Trade-offs)

- **Complexidade inicial**: Mais arquivos e abstrações para desenvolvedores iniciantes compreenderem
- **Overhead de código**: Mais classes (DTOs, Interfaces, Implementações) para manter
- **Curva de aprendizado**: Equipe precisa entender conceitos DDD antes de contribuir efetivamente

### Métricas de Sucesso

- ✅ **27 testes** continuam passando após refatoração (145 assertions)
- ✅ Conformidade com **PSR-12** (64 arquivos formatados)
- ✅ **Tipagem estrita** mantida em todas as classes
- ✅ **PHPDoc completo** em Services e Repositories
- ✅ Injeção de dependência configurada no `AppServiceProvider`

## Implementação

A refatoração incluiu:

1. Criação de **DTOs** (CreateCategoriaDTO, UpdateCategoriaDTO, CreateTarefaDTO, UpdateTarefaDTO)
2. Definição de **Repository Interfaces** (CategoriaRepositoryInterface, TarefaRepositoryInterface)
3. Implementação de **Repositories Eloquent** (EloquentCategoriaRepository, EloquentTarefaRepository)
4. Refatoração de **Services** para usar DTOs e Repositories
5. Atualização de **Controllers** para criar DTOs a partir de Requests
6. Configuração de **bindings** no AppServiceProvider
7. Migração de **Models para Domain/Entities**
8. Atualização de **Factories, Seeders e Tests** com novos namespaces

## Alternativas Consideradas

### 1. Manter MVC Tradicional
- **Prós**: Simplicidade, familiaridade, menos código
- **Contras**: Limitações de escalabilidade e testabilidade
- **Decisão**: Rejeitado - não atende requisitos de crescimento futuro

### 2. Clean Architecture (Arquitetura Hexagonal)
- **Prós**: Máxima separação de concerns, total independência de frameworks
- **Contras**: Overhead excessivo para o tamanho atual do projeto
- **Decisão**: Rejeitado - DDD oferece equilíbrio melhor entre simplicidade e benefícios

### 3. CQRS (Command Query Responsibility Segregation)
- **Prós**: Otimização separada de leitura/escrita
- **Contras**: Complexidade desnecessária para operações CRUD simples
- **Decisão**: Rejeitado - pode ser adotado no futuro se necessário

## Referências

- [Domain-Driven Design: Tackling Complexity in the Heart of Software](https://www.domainlanguage.com/ddd/) - Eric Evans
- [Laravel Beyond CRUD](https://laravel-beyond-crud.com/) - Brent Roose
- [Patterns of Enterprise Application Architecture](https://martinfowler.com/books/eaa.html) - Martin Fowler
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID) - Robert C. Martin

---

**Nota**: Esta decisão foi documentada como parte do processo de melhoria contínua da arquitetura e serve como referência para futuras decisões técnicas.
