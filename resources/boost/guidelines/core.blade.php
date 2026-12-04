## Laravel Readable (pharaonic/laravel-readable)

Turns numbers, dates, durations and file sizes into human-readable text. Every formatter is a static method on `Pharaonic\Laravel\Readable\Readable`, a `readable_*` global helper and an `@readable…` Blade directive with the same arguments. The `readable-development` skill, installed by Boost 2 on Laravel 11.45.3 and later, covers every method, argument and pitfall.

### Conventions

@verbatim
- No configuration and no migration: the service provider and the `Readable` alias are auto-discovered.
- Prefer the canonical names (`getCompactNumber()`, `readable_file_size()`, `@readableRelativeDateTime`). The 1.x names (`getHumanNumber()`, `ReadableSize()`, `@ReadableDiffDateTime`…) are deprecated aliases.
- Directives echo the result unescaped, like `{!! !!}`. Never pass user input as a delimiter or decimal point; use `{{ readable_number($n, $delimiter) }}` when the output must be escaped.
- `getDecimal()`, `getDecimalOrInteger()` and `getNumberInWords()` accept only `int` and `float`: cast database strings first, or they throw `TypeError`.
- Dates accept anything `Carbon::parse()` understands, `null` means now, and the last argument is an optional timezone. Carbon translates dates and durations; the package translates compact-number suffixes (English and Arabic, `readable-translations` publish tag).
@endverbatim

### Main features

- Numbers: grouped (`10,203,040`), compact (`77K`, `77.7K`), decimals, and numbers in words.

@verbatim
<code-snippet name="Numbers" lang="php">
use Pharaonic\Laravel\Readable\Readable;

Readable::getNumber(10203040);           // "10,203,040"
Readable::getCompactNumber(77700, true); // "77.7K"
readable_decimal((float) $order->total); // "60,708.55"
readable_number_in_words(7721);          // "seven thousand seven hundred twenty-one"
</code-snippet>
@endverbatim

- Dates, differences and durations, through Carbon.

@verbatim
<code-snippet name="Dates and durations" lang="php">
Readable::getDate($post->created_at);                                 // "24 April 2020"
Readable::getTime('15:20:22', true);                                  // "03:20 PM"
Readable::getRelativeDateTime(now()->subHours(2));                    // "2 hours before"
Readable::getDateTimeLength('1993-01-02', '2022-03-05', true, ', ');  // "29 years, 2 months, 3 days before"
Readable::getDuration(7777777, ' ', true);                            // "3mos 29m 37s"
</code-snippet>
@endverbatim

- File sizes: decimal units by default (1 KB = 1000 B), binary units with `false` (1 KiB = 1024 B). Negative sizes return `null`.

@verbatim
<code-snippet name="File sizes in Blade" lang="blade">
<p>Size: @readableFileSize($file->size)</p>       {{-- 1536 bytes: 1.54 KB --}}
<p>{{ readable_file_size($file->size, false) }}</p> {{-- 1.5 KiB --}}
</code-snippet>
@endverbatim
