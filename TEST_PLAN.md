# TEST PLAN - Parser.php Refactoring

## Testing Strategy

### 1. Unit Tests (PHPUnit)
Extracted methods requiring direct coverage:

| Method | Priority | Scenario |
|--------|----------|----------|
| `handleBraceSubst()` | High | {{subst:}} and {{safesubst:}} with/without expansion |
| `handleBraceVariable()` | High | {{PAGENAME}}, {{CURRENTTIME}}, variables with colon |
| `handleBraceMsgPrefixes()` | Medium | MSG/MSGNW/RAW prefix stripping |
| `handleBraceParserFunction()` | High | Correct dispatch of {{#if:}}, {{#tag:}} |
| `handleBraceTemplateResolution()` | High | Title resolution, subpage, depth limit |
| `handleBracePostProcessing()` | **Critical** | Output safety, strip markers, size limits |
| `finalizeSingleHeading()` | Medium | Heading HTML generation + metadata |
| `finalizeHeadingToc()` | Medium | TOC assembly with/without placeholder |

### 2. Integration Tests
Full flows covering the extracted methods:

```bash
composer phpunit:integration -- --filter=Parser
```

Required scenarios:
- `{{subst:PAGENAME}}` — SUBST with magic variable
- `{{PAGENAME}}` — Variable expansion without arguments
- `{{msgnw:Template:Test}}` — MSGNW prefix with nowiki
- `{{#if:1|yes|no}}` — Parser function with flags
- `{{Template:Test}}` — Normal template from database
- `{{Special:RecentChanges}}` — Special page inclusion (expensive)
- `{{iw:Page}}` — Interwiki transclusion
- `{{=}}` — Deprecated template equals tracking
- `{{<!-- comment -->}}` — Template with strip markers in title
- `{{Template}}` unclosed — Link fallback

### 3. Regression Tests (Existing ParserTest)
```bash
composer phpunit:unit -- --filter=Parser
php tests/parser/parserTests.php
```

### 4. Security Tests
- [ ] Strip marker injection in template title (T2529)
- [ ] XSS via template output with $isHTML=true
- [ ] Double-escaping via wfEscapeWikiText in nowiki mode
- [ ] Literal HTML tags in heading IDs (T218330)

### 5. Static Analysis
```bash
composer phan          # Zero new issues
composer phpcs         # Zero PSR-12/MediaWiki violations
composer lint          # Parallel PHP lint
```

### 6. Performance Benchmark
```bash
php maintenance/run.php benchmark -- --class=Parser
```
Compare execution time and peak memory before/after.

## Acceptance Criteria

- [ ] All existing tests pass with no regression
- [ ] Code coverage > 90% for extracted methods
- [ ] Zero SecurityCheck-XSS suppressions in Parser.php
- [ ] Cyclomatic complexity < 10 per method
- [ ] Complete PHPDoc on all new methods
- [ ] CHANGELOG.md updated with all changes
- [ ] ARCHITECTURE.md documents the new structure

## Post-Deploy Monitoring

- Warning logs for template loops and include size limits
- Parse time metrics (StatsD)
- Parser error reports in Sentry/Kibana
