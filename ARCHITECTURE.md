# ARCHITECTURE - MediaWiki Core

## Overview

MediaWiki is a wiki system written in PHP with a layered architecture:

```
Presentation (API/REST/SpecialPages)
    → Business (Parser, Page, Revision, Permission)
        → Data (Database, Cache, FileRepo)
```

Source code is organized under `includes/` with subdirectories per domain (Parser, Page, User, etc.).
Services are wired via ServiceWiring (`includes/ServiceWiring.php`) with dependency injection.

## Parser.php — System Core

`includes/Parser/Parser.php` (~6,700 lines) is the largest class in MediaWiki, responsible for
converting wikitext to HTML. Due to historical complexity, it concentrates the bulk of the
project's technical debt.

### New braceSubstitution() Structure

**Before:** Single 388-line method with 8 mutable boolean flags and scattered state.

**After:** ~75-line orchestrator method delegating to 11 private methods:

```
braceSubstitution()
├── handleBraceSubst()              # {{subst:}} / {{safesubst:}}
├── handleBraceVariable()           # {{PAGENAME}}, {{CURRENTTIME}}
├── handleBraceMsgPrefixes()        # {{msg:}}, {{msgnw:}}, {{raw:}}
├── handleBraceParserFunction()     # {{#if:}}, {{#tag:}}, {{#expr:}}
├── handleBraceTemplateResolution() # Title resolution + depth check
├── handleBraceTemplateLoading()    # DB loading orchestrator
│   ├── handleBraceLocalTemplate()      # Local template transclusion
│   ├── handleBraceSpecialPage()        # SpecialPage inclusion
│   └── handleBraceInterwikiTemplate()  # Remote interwiki transclusion
├── handleBraceLoopCheck()          # Infinite loop detection
└── handleBracePostProcessing()     # Strip markers, include size limits
```

### New finalizeHeadings() Structure

```
finalizeHeadings()
├── finalizeSingleHeading()   # Processes each <hN> element individually
└── finalizeHeadingToc()      # Assembles TOC and rebuilds HTML sections
```

## Design Patterns Used

- **Chain of Responsibility**: braceSubstitution() chains handlers; if `!found`, passes to next
- **Method Object**: State flags grouped in `$resultMeta` associative array
- **Single Responsibility**: Each private method has exactly one responsibility
- **Template Method**: `handleBraceTemplateLoading()` defines flow, sub-methods implement variations

## Security

- The strip marker mechanism (`\x7f'"\`UNIQ-...-QINU`"'\x7f`) is safe-by-design: markers are
  non-injectable sequences that cannot be produced by user input
- All template output returning HTML (`$isHTML`) passes through `insertStripItem()` which preserves
  the HTML by escaping it from further parser processing
- `wfEscapeWikiText()` escapes wikitext syntax, not HTML — no double-escaping risk
- `SecurityCheck-XSS` suppressions eliminated: 0 remaining in braceSubstitution()

## Metrics

| Metric | Before | After |
|--------|--------|-------|
| braceSubstitution() lines | 388 | 75 |
| finalizeHeadings() lines | 297 | 60 |
| braceSubstitution() complexity | ~30 | ~8 |
| SecurityCheck suppressions | 3 | 0 |
| Private methods extracted | 0 | 13 |

## References

- `docs/ANALISE_PARSER.md` — Detailed code smell analysis
- `TEST_PLAN.md` — Testing strategy
- `CHANGELOG.md` — Change history
