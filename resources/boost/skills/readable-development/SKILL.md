---
name: readable-development
description: Formats numbers, dates, date differences, durations and file sizes as human-readable text with pharaonic/laravel-readable, through Readable static methods, readable_* helpers and @readable* Blade directives. Use when printing counts, prices, dates, "x hours before", durations or byte sizes in a Laravel view, mail, notification or API response.
---

# Laravel Readable Development

## When to use this skill

Use this skill when code prints a value for people: a grouped or compact number, a decimal, a number in words, a date or time, the difference between two dates, a duration in seconds, or a file size. Prefer it to hand-written `number_format()` or byte arithmetic when the package is installed.

## Setup

```bash
composer require pharaonic/laravel-readable
```

Laravel discovers `Pharaonic\Laravel\Readable\ReadableServiceProvider` and the `Readable` alias. There is no configuration file and no migration. The package's own text (compact-number suffixes, the `TypeError` message) is translated in English and Arabic; publish it to edit it in `lang/vendor/readable`:

```bash
php artisan vendor:publish --tag=readable-translations
```

## Three ways to call

Every formatter exists three times with the same arguments and the same output:

| Static method (`Pharaonic\Laravel\Readable\Readable`) | Helper | Blade directive |
| --- | --- | --- |
| `getNumber(int $input, string $delimiter = ',')` | `readable_number()` | `@readableNumber` |
| `getCompactNumber(int $input, bool $showDecimal = false, int $decimals = 0)` | `readable_compact_number()` | `@readableCompactNumber` |
| `getNumberInWords(int\|float $input, string $locale = 'en')` | `readable_number_in_words()` | `@readableNumberInWords` |
| `getDecimal(int\|float $input, int $decimals = 2, string $point = '.', string $delimiter = ',')` | `readable_decimal()` | `@readableDecimal` |
| `getDecimalOrInteger(int\|float $input, int $decimals = 2, string $point = '.', string $delimiter = ',')` | `readable_decimal_or_integer()` | `@readableDecimalOrInteger` |
| `getDate($input, ?string $timezone = null)` | `readable_date()` | `@readableDate` |
| `getTime($input, bool $is12 = false, bool $hasSeconds = false, ?string $timezone = null)` | `readable_time()` | `@readableTime` |
| `getDateTime($input, bool $is12 = false, bool $hasSeconds = false, ?string $timezone = null)` | `readable_date_time()` | `@readableDateTime` |
| `getRelativeDateTime($date, $other = null, ?string $timezone = null)` | `readable_relative_date_time()` | `@readableRelativeDateTime` |
| `getDateTimeLength($old, $new = null, bool $full = false, string $comma = ' ', ?string $timezone = null)` | `readable_date_time_length()` | `@readableDateTimeLength` |
| `getDuration(int $seconds, string $separator = ' ', bool $short = false)` | `readable_duration()` | `@readableDuration` |
| `getFileSize(int $bytes, bool $decimal = true)` | `readable_file_size()` | `@readableFileSize` |

`Readable::prepareDateTime(&$input, ?string $tz = null)` turns a date input into a Carbon instance (copying a Carbon instance before changing its timezone) and returns it.

## Numbers

```php
use Pharaonic\Laravel\Readable\Readable;

Readable::getNumber(10203040);              // "10,203,040"
Readable::getNumber(1234567, ' ');          // "1 234 567"

Readable::getCompactNumber(77700);          // "77K" (truncated without $showDecimal)
Readable::getCompactNumber(77700, true);    // "77.7K"
Readable::getCompactNumber(77749, true, 2); // "77.75K"
Readable::getCompactNumber(999999, true);   // "1.0M" (rounding moves to the next unit)
Readable::getCompactNumber(-1500);          // "-1K"

Readable::getDecimal(60708.546);              // "60,708.55"
Readable::getDecimal(1234.5678, 3, ',', '.'); // "1.234,568"
Readable::getDecimalOrInteger(70.0);          // "70"
Readable::getDecimalOrInteger(70.07);         // "70.07"

Readable::getNumberInWords(7721);           // "seven thousand seven hundred twenty-one"
Readable::getNumberInWords(21, 'fr');       // "vingt-et-un" (needs ext-intl)
```

Suffixes are `K`, `M`, `B` and `T`; values past 999T keep `T`. They follow the application locale: in Arabic `getCompactNumber(77700)` is `77 ألف`.

## Dates and times

Inputs are anything `Carbon::parse()` accepts (strings, timestamps, `DateTime`, Carbon); `null` means now. `$timezone` converts before formatting without modifying the caller's instance.

```php
Readable::getDate('24-04-2020');                         // "24 April 2020"
Readable::getDate('2020-04-24 23:30:00', 'Asia/Riyadh'); // "25 April 2020"
Readable::getTime('15:20:22');                           // "15:20"
Readable::getTime('15:20:22', true, true);               // "03:20:22 PM"
Readable::getDateTime('24-04-2020 17:20:30', true);      // "Friday, April 24, 2020 05:20 PM"

Readable::getRelativeDateTime('01-02-1993 19:00:00', '01-02-2022 19:00:00'); // "29 years before"
Readable::getRelativeDateTime(now()->subHours(2));                           // "2 hours before"

Readable::getDateTimeLength('1993-01-02 19:00:00', '2022-03-05 20:07:07');
// "29 years before"
Readable::getDateTimeLength('1993-01-02 19:00:00', '2022-03-05 20:07:07', true, ' - ');
// "29 years - 2 months - 3 days - 1 hour - 7 minutes - 7 seconds before"
```

The relative methods always compare with a date (now when `$other` is `null`), so they print `before`/`after`, not `ago`/`from now`.

## Durations

```php
Readable::getDuration(3661);               // "1 hour 1 minute 1 second"
Readable::getDuration(7777777, ', ');      // "3 months, 29 minutes, 37 seconds"
Readable::getDuration(7777777, ' ', true); // "3mos 29m 37s"
Readable::getDuration(0);                  // "0 seconds"
```

A year is 365 days and a month 30 days; the sign is ignored. For calendar months between two dates use `getDateTimeLength()`.

## File sizes

```php
Readable::getFileSize(1500);        // "1.5 KB"   (decimal, 1 KB = 1000 B, the default)
Readable::getFileSize(1536);        // "1.54 KB"
Readable::getFileSize(1536, false); // "1.5 KiB"  (binary, 1 KiB = 1024 B)
Readable::getFileSize(0);           // "0 B"
Readable::getFileSize(-1);          // null
```

Units scale up from `B` (`KB`, `MB`, `GB`… or `KiB`, `MiB`, `GiB`…) with up to two decimals, trailing zeros removed.

## Blade

```blade
<p>@readableDate($post->published_at) · @readableCompactNumber($post->views, true) views</p>
<span>Size: @readableFileSize($file->size)</span>
```

## Pitfalls

- Directives echo unescaped output (`{!! !!}`). Never pass user input as a delimiter or decimal point; use the helper inside `{{ }}` when escaping is needed.
- `getDecimal()`, `getDecimalOrInteger()` and `getNumberInWords()` throw `TypeError('Wrong Input Type.')` for numeric strings: cast first, `readable_decimal((float) $order->total)`.
- `getNumberInWords()` with a locale other than `en` needs the intl extension.
- `getFileSize()` returns `null` for negative sizes, so `@readableFileSize(-1)` prints nothing.
- Directives need at least one argument: `@readableDate(null)` for today.
- Times are parsed in the application timezone; pass the viewer's timezone as the last argument.
- Do not write new code with the deprecated 1.x names (`getHumanNumber`, `getNumberToString`, `getDecInt`, `getDiffDateTime`, `getTimeLength`, `getSize`, the `Readable*` helpers and `@Readable*` directives).

## Testing

Freeze time for relative output and set the locale and timezone explicitly:

```php
use Illuminate\Support\Carbon;
use Pharaonic\Laravel\Readable\Readable;

Carbon::setTestNow('2026-01-15 12:00:00');

expect(Readable::getRelativeDateTime('2026-01-15 10:00:00'))->toBe('2 hours before')
    ->and(readable_file_size(1536, false))->toBe('1.5 KiB');

app()->setLocale('ar');
expect(Readable::getCompactNumber(77700))->toBe('77 ألف');
```

Render a directive with `Blade::render('@readableFileSize(1536)')` (Laravel 9+) to assert view output.
