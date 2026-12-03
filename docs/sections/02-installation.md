## Installation

Install the package with Composer. Laravel discovers the service provider and the `Readable` alias automatically.

### Requirements

- PHP 8.0, 8.1 or 8.2
- Laravel 9.33 or newer within 9.x
- `pharaonic/php-readable` 8.0.3+ on PHP 8.0, 8.1.2+ on PHP 8.1 or 8.2.2+ on PHP 8.2 (installed automatically)
- `ext-intl`, only to spell numbers in a language other than English

### Composer Installation

```bash title="Terminal" no-line-numbers
composer require pharaonic/laravel-readable
```

There is no configuration to publish and no migration to run.

### Translations

The package ships English and Arabic lines for its own text: the compact-number suffixes and the `TypeError` message. Dates and durations are translated by Carbon. To change a line, publish the translations and edit them in `lang/vendor/readable`:

```bash title="Terminal" no-line-numbers
php artisan vendor:publish --tag=readable-translations
```

A locale without a translation falls back to your `fallback_locale`, then to English.

:::success Installation Complete
You're all set! Try `@readableNumber(10203040)` in any Blade view.
:::
