# CHANGELOG

## [1.47.0] - 2026-07-13

### Changed
- Complete refactoring of `Parser::braceSubstitution()`: 388 lines extracted into 11 private methods with single responsibilities
- Complete refactoring of `Parser::finalizeHeadings()`: 297 lines extracted into 2 private methods
- Chain of Responsibility pattern applied to template substitution flow
- Cyclomatic complexity of `braceSubstitution()` reduced from ~30 to ~8

### Fixed
- 3 `SecurityCheck-XSS` suppressions removed from `braceSubstitution()` with inline security documentation
- 1 `SecurityCheck-DoubleEscaped` suppression removed
- Result flags (`nowiki`, `isHTML`, `isRawHTML`, `forceRawInterwiki`) now properly synchronized between extracted methods
- 1 unused variable (`$isChildObj`) removed from `braceSubstitution()` scope

### Security
- Strip markers documented as safe-by-design (non-injectable markers based on \x7f)
- HTML output path validation in `handleBracePostProcessing()`
- 4 phan security suppressions eliminated (total reduced from 18 to 14)

### Performance
- Smaller, more focused functions improve PHP opcode cacheability (CPC)
- Reduced scope of temporary variables

### Technical Debt
- `Parser.php`: 13 new private methods with complete PHPDoc (types, params, return)
- `docs/ANALISE_PARSER.md`: Detailed code smell analysis with metrics
- Project documentation expanded: `ARCHITECTURE.md`, `CONTRIBUTING.md`, `TEST_PLAN.md`

## [1.46.0] - 2026-06-XX
### (previous version - refactoring baseline)
