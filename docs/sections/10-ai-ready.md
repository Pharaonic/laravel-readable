## AI Ready

Laravel Readable is AI ready. It ships [Laravel Boost](https://laravel.com/docs/boost) resources, so the coding agent in your application (Claude Code, Cursor, Codex, Copilot, Gemini CLI, Junie…) knows how to use the package.

### Install

With Laravel Boost in your application, run:

```bash title="Terminal" no-line-numbers
php artisan boost:install
```

Boost finds the package's guideline and skill in `vendor/` and lists Laravel Readable among the packages to add; choose it and the agents you use. After updating the package, refresh them with:

```bash title="Terminal" no-line-numbers
php artisan boost:update
```

Requirements: Laravel 10.49 or later with Boost 1 (1.8), which installs the guideline. The skill ships too, but it is a Boost 2 addition and Boost 2 needs Laravel 11.45.3 or later, so on Laravel 10 your agent gets the guideline only.

### What the Agent Learns

| Resource | Loaded | Covers |
| --- | --- | --- |
| Guideline (`resources/boost/guidelines/core.blade.php`) | In every session | The three ways to call a formatter, the main number, date, duration and file-size methods, unescaped directives and strict number input |
| Skill `readable-development` | When the agent formats values for people | Every method with its helper and directive, arguments and outputs, translations, pitfalls, the deprecated 1.x names and testing |

:::tip Keep Them Current
Add `@php artisan boost:update --ansi` to your Composer `post-update-cmd` scripts so the agent always matches the installed release.
:::
