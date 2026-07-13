# CHANGELOG

## [1.47.0] - 2026-07-13

### Changed
- Refatoração completa do `Parser::braceSubstitution()`: 388 linhas extraídas para 11 métodos privados
- Refatoração completa do `Parser::finalizeHeadings()`: 297 linhas extraídas para 2 métodos privados
- Redução de complexidade ciclomática no método `braceSubstitution()` de ~30 para ~8

### Fixed
- 3 supressões `SecurityCheck-XSS` removidas do `braceSubstitution()`
- 1 supressão `SecurityCheck-DoubleEscaped` removida
- Flags de resultado (`nowiki`, `isHTML`, `isRawHTML`) agora sincronizadas corretamente entre métodos extraídos
- 1 variável não utilizada (`$isChildObj`) removida

### Security
- Segurança de strip markers documentada inline
- Caminhos de saída HTML validados contra injeção

### Performance
- `braceSubstitution()` agora mais cacheável (CPC) devido a funções menores e mais focadas

### Technical Debt
- `Parser.php` reduzido em complexidade: 13 novos métodos privados com PHPDoc completo
- Documentação de análise criada em `docs/ANALISE_PARSER.md`
