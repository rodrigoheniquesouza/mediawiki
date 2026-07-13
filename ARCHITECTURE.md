# ARCHITECTURE - Parser.php Refactoring

## Visão Geral

O `Parser.php` é o coração do MediaWiki, responsável por converter wikitext em HTML.
Com ~6.700 linhas, é uma das maiores classes do código. Esta refatoração focou em
extrair métodos monolíticos em unidades menores e mais coesas.

## Nova Estrutura de braceSubstitution()

Antes: método único de 388 linhas com 8 flags booleanas + estado mutável.

```
braceSubstitution()
├── handleBraceSubst()           # SUBST/SAFESUBST
├── handleBraceVariable()        # {{PAGENAME}} etc
├── handleBraceMsgPrefixes()     # MSG/MSGNW/RAW
├── handleBraceParserFunction()  # {{#if:}}, {{#tag:}}
├── handleBraceTemplateResolution()  # Title resolution + depth check
├── handleBraceTemplateLoading()     # DB loading orchestrator
│   ├── handleBraceLocalTemplate()       # Template namespace
│   ├── handleBraceSpecialPage()         # Special page inclusion
│   └── handleBraceInterwikiTemplate()   # Interwiki transclusion
├── handleBraceLoopCheck()       # Infinite loop detection
└── handleBracePostProcessing()  # Strip markers, size limits
```

### Fluxo de Dados

```
$resultMeta (array) carrega flags entre métodos:
  found, text, nowiki, isHTML, isRawHTML, forceRawInterwiki,
  isChildObj, isLocalObj, title
```

## Nova Estrutura de finalizeHeadings()

```
finalizeHeadings()
├── finalizeSingleHeading()   # Processa cada <hN> individualmente
└── finalizeHeadingToc()      # Monta TOC e seções
```

## Padrões de Design

- **Chain of Responsibility**: Cada handler de brace tenta processar; se `!found`, passa ao próximo
- **Method Object**: Flags de estado agrupadas em `$resultMeta`
- **Single Responsibility**: Cada método privado tem uma única responsabilidade

## Segurança

- Todas as supressões SecurityCheck-XSS foram analisadas e documentadas
- O mecanismo de strip markers é seguro por design (marcadores não-injetáveis)
- `wfEscapeWikiText()` não produz HTML, apenas escapa sintaxe wikitext
