<p align="center"><a href="https://pharaonic.dev/packages/laravel/readable" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/laravel-readable/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.2%20|%208.3%20|%208.4%20|%208.5&color=blue&style=flat-square" alt="PHP Version : 8.2 | 8.3 | 8.4 | 8.5"></a>
  <a href="https://laravel.com" target="_blank"><img src="https://img.shields.io/static/v1?label=Laravel&message=12.x&color=F05340&style=flat-square" alt="Laravel Version : 12.x"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/laravel-readable/actions/workflows/build.yml/badge.svg?branch=12.x" alt="Build">
  <br>
  <a href="https://packagist.org/packages/Pharaonic/laravel-readable" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/laravel-readable&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-readable" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-readable/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-readable" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-readable/downloads" alt="Packagist Downloads"></a>
  <a href="https://pharaonic.dev/packages/laravel/readable#ai-ready" target="_blank"><img src="https://img.shields.io/static/v1?label=AI%20Ready&message=Laravel%20Boost&color=8B5CF6&style=flat-square" alt="AI Ready: Laravel Boost"></a>
</p>

<h3 align="center">Readable numbers, dates, durations and file sizes for Laravel.</h3>
<h5 align="center">Powered by <a href="https://pharaonic.dev/packages/php/readable" target="_blank">PHP Readable</a>.</h5>
<br>

## Installation

```bash
composer require pharaonic/laravel-readable
```

The service provider is registered automatically. Publish the translations when you need to change them:

```bash
php artisan vendor:publish --tag=readable-translations
```

## Usage

```php
use Pharaonic\Laravel\Readable\Readable;

Readable::getCompactNumber(77700);  // "77K"
Readable::getDuration(3661);        // "1 hour 1 minute 1 second"
readable_file_size(1500);           // "1.5 KB"
```

```blade
@readableDate($post->published_at) · @readableCompactNumber($post->views) views
```

## Documentation

Full documentation: [Laravel Readable Documentation](https://pharaonic.dev/packages/laravel/readable).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
