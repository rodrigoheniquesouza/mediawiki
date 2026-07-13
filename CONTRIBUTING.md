# Contributing to MediaWiki

Thank you for your interest in contributing! This document outlines the guidelines for contributing to MediaWiki core.

## Development Environment

See [DEVELOPERS.md](./DEVELOPERS.md) for detailed instructions on setting up the local development environment with Docker.

## Coding Standards

### PHP
- **PSR-12** with MediaWiki variants (`mediawiki/mediawiki-codesniffer`)
- **Type hints** required on all methods and properties
- **PHPDoc** complete for public and protected methods
- Run `composer fix` before committing

### JavaScript
- **ESLint** with `eslint-config-wikimedia`
- **JSDoc** for all public functions
- Run `npm run lint` before committing

### CSS/Less
- **Stylelint** with `stylelint-config-wikimedia`
- **BEM** methodology for class naming
- Use **CSS variables** from the Codex design system

### SQL
- Naming convention: `snake_case` for tables/columns
- Indexes documented in the abstract schema (`sql/abstractSchemaChanges/`)
- Migrations via incremental patches in `sql/{mysql,postgres,sqlite}/`

## Development Process

1. Create a branch: `git checkout -b refactor/[area]/[description]`
2. Make your changes following the coding standards
3. Run tests locally
4. Document changes in `CHANGELOG.md`
5. Commit following the Wikimedia standard (see below)
6. Create a Pull Request for review

## Commit Message Format (Wikimedia)

```
type(scope): short subject (#issue)

Detailed body with:
- WHAT was changed
- WHY it was changed
- EXPECTED impact
- References to tasks

Signed-off-by: [your name]
```

**Allowed types:** feat, fix, docs, style, refactor, perf, test, chore, revert

## Pre-Commit Checklist

- [ ] `composer test` (lint + phpcs + minus-x)
- [ ] `composer phpunit:unit` (unit tests)
- [ ] `composer phpunit:integration` (integration tests)
- [ ] `npm test` (ESLint + Stylelint + Jest)
- [ ] `composer phan` (static analysis)
- [ ] Test coverage > 90% for new code
- [ ] CHANGELOG.md updated
- [ ] Documentation updated (if applicable)
- [ ] No new vulnerabilities introduced

## Required Documentation

For each significant change, update:
- `CHANGELOG.md` - Change history
- `ARCHITECTURE.md` - Architecture decisions (if applicable)
- `TEST_PLAN.md` - Testing strategy (if applicable)
- `docs/` - Detailed technical documentation

## Security

- Never commit secrets, passwords, or API keys
- Use `htmlspecialchars()` or `Sanitizer::escapeHtml()` for HTML output
- Avoid `eval()`, `popen()`, `extract()`, and other dangerous functions
- Report vulnerabilities at https://security.mediawiki.org/

## Questions?

See documentation in `docs/` or visit https://www.mediawiki.org/
