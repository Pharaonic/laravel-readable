# Contributing

Thanks for contributing to this Pharaonic package.

## Branches

Each supported Laravel major has its own line, from the package's documented minimum through its newest supported major. See `MAINTAINING.md` for the actual lines; a package may have an approved minimum above Laravel 6. All lines carry the same package code, with documented compatibility/tooling differences. A line only uses syntax and APIs available on its lowest supported PHP and Laravel. `develop` follows the newest line.

```text
6.x  → Laravel 6
...
13.x → Laravel 13
```

Open fixes against the oldest affected line; maintainers port them to the other lines.

## Before coding

- Target the correct Laravel line.
- Keep changes focused.
- Prefer native Laravel capabilities over new abstractions/dependencies.
- Keep framework-independent logic in the underlying `pharaonic/php-*` library when the package builds on one.
- Preserve public compatibility; configuration keys, publish tags, and Blade/Artisan names are public API.

## Local quality gate

Install dependencies and run:

```bash
composer check
```

The package expects formatting, static analysis, tests, Composer validation, and security audit to pass.

## Pull requests

Keep the PR focused, target the line you started from, and explain what changed and why. Public API additions should be deliberate and small.

Security vulnerabilities must follow `SECURITY.md`, not a public PR or issue.
