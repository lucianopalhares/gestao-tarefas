# Dev Workflow
Configuração de Desenvolvimento com IA

## Informações do Candidato
**Nome:** Luciano Palhares Rosa
**Data de configuração:** 27/12/2025
**Stack escolhida:** Laravel 11 + PostgreSQL 16 (Docker)

## 1. Ambiente de Desenvolvimento
### 1.1 Ferramentas de IA Configuradas

Ferramenta | Versão | Propósito Principal
--- | --- | ---
Claude Code | [Sua versão] | Automação de codificação, refatoração e geração de testes via CLI
Claude 3.5 Sonnet | Latest | Brainstorming de arquitetura e validação de lógica complexa

### 1.2 IDEs e Extensões
- **IDE:** VS Code
- **Extensões:** Claude Dev, PHP Extension Pack, EditorConfig
- **Configs:** Formatação automática ao salvar para garantir PSR-12 antes da revisão da IA

## 2. MCPs Configurados
### 2.1 Lista de MCPs

MCP | Fonte | Propósito
--- | --- | ---
**Filesystem** | @modelcontextprotocol/server-filesystem | Permite que a IA leia e escreva na estrutura do Laravel com contexto total
**Postgres** | @modelcontextprotocol/server-postgres | Permite que a IA inspecione o schema do banco para validar UUIDs e Enums

### 2.2 Configuração dos MCPs
```json
{
  "mcpServers": {
    "filesystem": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-filesystem", "/var/www/html"]
    },
    "postgres": {
      "command": "npx",
      "args": ["-y", "@modelcontextprotocol/server-postgres", "postgresql://admin:secret@db:5432/gestao_tarefas"]
    }
  }
}
