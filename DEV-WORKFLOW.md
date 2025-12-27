# Dev Workflow
Configuração de Desenvolvimento com IA

## Informações do Candidato
**Nome:** Luciano Palhares Rosa
**Data de configuração:** 27/12/2025
**Stack escolhida:** Laravel 11 + PostgreSQL 16 (Docker)

## 1. Ambiente de Desenvolvimento
### 1.1 Ferramentas de IA Configuradas
- **Claude Code:** v2.0.76
- **Status:** Autenticado via Anthropic Console (API Usage Billing)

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
```
### 2.3 Justificativa das Escolhas
A escolha dos MCPs visa maximizar a precisão da IA e reduzir alucinações. O MCP **Filesystem** é fundamental para que o Claude Code compreenda a estrutura modular do Laravel (Models, Services, Controllers) e mantenha a consistência arquitetural. O MCP **Postgres** permite a validação em tempo real do schema, garantindo que as exigências de **UUID v4** e **Enums** sejam rigorosamente seguidas na camada de persistência.

## 3. Estrutura de Prompts
### 3.1 Templates de Prompts Reutilizáveis

**Template: Criação de Model/Entity**
> "Aja como um desenvolvedor Laravel Sênior. Gere um Model para a entidade [NOME] seguindo o padrão de projeto definido no CLAUDE.md. Requisitos: Use Trait de UUID para a chave primária, defina $fillable com [CAMPOS], aplique Casts para datas e Enums, e gere a Migration correspondente."

**Template: Geração de Testes**
> "Utilizando PHPUnit, gere uma suíte de testes (unitários e de integração) para [CLASSE/FUNCIONALIDADE]. Critérios: Garanta cobertura mínima de 70%, teste cenários de sucesso e erro, e use Factories para persistência."

## 4. Estratégias de Validação (Checklist de Qualidade)
Antes de aceitar qualquer código gerado, verifico:
- [ ] O código utiliza **UUID v4** como chave primária?
- [ ] Os Enums de **Status** e **Prioridade** seguem exatamente os valores do desafio?
- [ ] O código respeita os princípios **SOLID** e possui tipagem estrita (`declare(strict_types=1);`)?
- [ ] Existe uma Factory associada e testes automatizados para a nova funcionalidade?

## 5. Instalação e Setup Técnico
### 5.1 Comandos de Instalação da CLI
```bash
# Instalação global via NPM
npm install -g @anthropic-ai/claude-code

# Autenticação via Console Mode (API Key)
# Selecionada Opção 2 no prompt de login
claude

### Configuração de Portabilidade (MCP)
Caso o projeto seja executado em outra máquina, o caminho do MCP Filesystem deve ser atualizado para o diretório local correspondente:
- **Arquivo:** `claude_desktop_config.json` (ou configurações da sua CLI)
- **Campo:** `args` do mcpServer "filesystem"
- **Valor:** Caminho absoluto da nova raiz do projeto.
