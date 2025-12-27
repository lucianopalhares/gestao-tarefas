# Contexto do Projeto - API de Gestão de Tarefas

## Padrões de Código
- Framework: Laravel 11 (PHP 8.4)
- Tipagem: Strict Typing (declare(strict_types=1);)
- Arquitetura: Controller -> Service -> Model
- Padrões: SOLID, Clean Code e PSR-12

## Regras de Base de Dados e Modelo
- IDs: Usar obrigatoriamente UUID (v4)
- Nomes: Tabelas e colunas em snake_case (Português)
- Base de Dados: PostgreSQL
- Prioridades: [urgente, alta, media, baixa]
- Status: [pendente, em_andamento, concluida, cancelada]

## Comandos Úteis
- Testes: php artisan test
- Estilo: ./vendor/bin/pint
- Docker: docker-compose exec app php artisan [comando]
