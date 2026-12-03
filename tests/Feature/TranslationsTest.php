<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\Readable\Readable;
use Pharaonic\Laravel\Readable\ReadableServiceProvider;

function readableTypeErrorMessage(): string
{
    try {
        Readable::getDecimal(null);
    } catch (TypeError $e) {
        return $e->getMessage();
    }

    throw new RuntimeException('No TypeError was thrown.');
}

test('compact numbers follow the locale', function (string $english, string $arabic, array $arguments) {
    expect(Readable::getCompactNumber(...$arguments))->toBe($english);

    $this->app->setLocale('ar');
    expect(Readable::getCompactNumber(...$arguments))->toBe($arabic);

    $this->app->setLocale('en');
    expect(Readable::getCompactNumber(...$arguments))->toBe($english);
})->with([
    'below a thousand has no unit' => ['999', '999', [999]],
    'thousand' => ['77K', '77 ألف', [77700]],
    'thousand with decimals' => ['77.7K', '77.7 ألف', [77700, true]],
    'negative' => ['-1.5K', '-1.5 ألف', [-1500, true]],
    'million' => ['1.0M', '1.0 مليون', [999999, true]],
    'billion' => ['2B', '2 مليار', [2000000000]],
    'trillion' => ['3T', '3 تريليون', [3000000000000]],
]);

test('helpers and directives follow the locale', function () {
    $this->app->setLocale('ar');

    expect(readable_compact_number(77700))->toBe('77 ألف')
        ->and(ReadableHumanNumber(77700))->toBe('77 ألف')
        ->and(Readable::getHumanNumber(77700))->toBe('77 ألف')
        ->and(renderBlade('@readableCompactNumber(77700)'))->toBe('77 ألف');
});

test('a locale without translations falls back to English', function () {
    $this->app->setLocale('fr');

    expect(Readable::getCompactNumber(77700))->toBe('77K');
});

test('the wrong input type message follows the locale', function () {
    expect(readableTypeErrorMessage())->toBe('Wrong Input Type.');

    $this->app->setLocale('ar');
    expect(readableTypeErrorMessage())->toBe('نوع المدخل غير صحيح.');

    $this->app->setLocale('en');
    expect(readableTypeErrorMessage())->toBe('Wrong Input Type.');
});

test('the application can override a line', function () {
    $this->app['translator']->addLines(['messages.compact.thousand' => ':number thousand'], 'en', 'readable');

    expect(Readable::getCompactNumber(77700))->toBe('77 thousand');
});

test('without a translator the output is English', function () {
    $this->app->setLocale('ar');
    $this->app->offsetUnset('translator');

    expect(Readable::getCompactNumber(77700))->toBe('77K')
        ->and(readableTypeErrorMessage())->toBe('Wrong Input Type.');
});

test('translations publish with the four tags', function () {
    $normalise = fn (string $path): string => str_replace('\\', '/', $path);
    $source = $normalise((string) realpath(__DIR__.'/../../resources/lang'));
    $target = $normalise($this->app->resourcePath('lang/vendor/readable'));

    foreach (['pharaonic', 'laravel-readable', 'pharaonic-translations', 'readable-translations'] as $tag) {
        $paths = ServiceProvider::pathsToPublish(ReadableServiceProvider::class, $tag);

        expect($paths)->toHaveCount(1)
            ->and($normalise((string) realpath((string) array_key_first($paths))))->toBe($source)
            ->and($normalise((string) reset($paths)))->toBe($target);
    }
});
