# TEST PLAN - Parser.php Refactoring

## Estratégia

### 1. Testes Existentes
Executar todos os testes atuais para garantir 0 regressões:

```bash
composer phpunit:unit -- --filter=Parser
composer phpunit:integration -- --filter=Parser
```

### 2. Testes de Unidade (Novos)
Métodos extraídos que precisam de cobertura unitária:

| Método | Prioridade | Tipo |
|--------|-----------|------|
| `handleBraceSubst()` | Alta | Template expansion |
| `handleBraceVariable()` | Alta | Magic variable expansion |
| `handleBraceMsgPrefixes()` | Média | MSG/MSGNW/RAW parsing |
| `handleBraceParserFunction()` | Alta | Parser function dispatch |
| `handleBraceTemplateResolution()` | Alta | Title resolution |
| `handleBracePostProcessing()` | Crítica | Output safety |
| `finalizeSingleHeading()` | Média | Heading HTML generation |
| `finalizeHeadingToc()` | Média | TOC assembly |

### 3. Testes de Regressão
Cenários críticos para `braceSubstitution()`:

- `{{subst:PAGENAME}}` - SUBST com variável
- `{{PAGENAME}}` - Variável mágica
- `{{msgnw:Template:Test}}` - MSGNW prefix
- `{{#if:1|yes|no}}` - Parser function
- `{{Template:Test}}` - Template normal
- `{{Special:RecentChanges}}` - Special page inclusion
- `{{iw:Page}}` - Interwiki transclusion
- `{{=}}` - Deprecated template equals

### 4. Testes de Segurança
- [ ] Injeção via strip markers
- [ ] XSS via template output
- [ ] Double-escaping via wfEscapeWikiText

### 5. Análise Estática
```bash
composer phan
composer phpcs
```

## Critérios de Aceite
- [ ] Todos os testes existentes passam
- [ ] Nenhuma regressão de performance
- [ ] Cobertura > 90% nos métodos extraídos
- [ ] Zero SecurityCheck-XSS supressões
