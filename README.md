### 2. Configure as variáveis de ambiente
cp .env.example .env

### 3. Suba os containers
docker-compose up -d --build

### 4. Acesse a documentação da API
http://localhost:8000/docs

## Como Executar os Testes
docker-compose exec app php artisan test

## Estrutura do Projeto
O projeto segue o padrão MVC do Laravel, utilizando Services para regras de negócio e UUIDs para persistência.

## Decisões Técnicas
- **PHP 8.4**: Utilizado para aproveitar as últimas melhorias de performance e tipagem.
- **UUID v4**: Implementado para garantir identificadores únicos universais e segurança.

## Documentação de IA
- [DEV-WORKFLOW.md](./DEV-WORKFLOW.md): Configuração do fluxo de desenvolvimento.
- [AI_WORKFLOW.md](./AI_WORKFLOW.md): Registro do processo de desenvolvimento.
