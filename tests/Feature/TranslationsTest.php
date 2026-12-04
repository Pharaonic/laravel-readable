<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Readable\Tests\Feature;

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\Readable\Readable;
use Pharaonic\Laravel\Readable\ReadableServiceProvider;
use Pharaonic\Laravel\Readable\Tests\TestCase;
use TypeError;

class TranslationsTest extends TestCase
{
    /**
     * @dataProvider compactNumbers
     */
    public function test_compact_numbers_follow_the_locale(string $english, string $arabic, array $arguments): void
    {
        $this->assertSame($english, Readable::getCompactNumber(...$arguments));

        $this->app->setLocale('ar');
        $this->assertSame($arabic, Readable::getCompactNumber(...$arguments));

        $this->app->setLocale('en');
        $this->assertSame($english, Readable::getCompactNumber(...$arguments));
    }

    public static function compactNumbers(): array
    {
        return [
            'below a thousand has no unit' => ['999', '999', [999]],
            'thousand' => ['77K', '77 ألف', [77700]],
            'thousand with decimals' => ['77.7K', '77.7 ألف', [77700, true]],
            'negative' => ['-1.5K', '-1.5 ألف', [-1500, true]],
            'million' => ['1.0M', '1.0 مليون', [999999, true]],
            'billion' => ['2B', '2 مليار', [2000000000]],
            'trillion' => ['3T', '3 تريليون', [3000000000000]],
        ];
    }

    public function test_helpers_and_directives_follow_the_locale(): void
    {
        $this->app->setLocale('ar');

        $this->assertSame('77 ألف', readable_compact_number(77700));
        $this->assertSame('77 ألف', ReadableHumanNumber(77700));
        $this->assertSame('77 ألف', Readable::getHumanNumber(77700));
    }

    public function test_a_locale_without_translations_falls_back_to_english(): void
    {
        $this->app->setLocale('fr');

        $this->assertSame('77K', Readable::getCompactNumber(77700));
    }

    public function test_wrong_input_type_message_follows_the_locale(): void
    {
        $this->assertSame('Wrong Input Type.', $this->typeErrorMessage());

        $this->app->setLocale('ar');
        $this->assertSame('نوع المدخل غير صحيح.', $this->typeErrorMessage());

        $this->app->setLocale('en');
        $this->assertSame('Wrong Input Type.', $this->typeErrorMessage());
    }

    public function test_the_application_can_override_a_line(): void
    {
        $this->app['translator']->addLines(['messages.compact.thousand' => ':number thousand'], 'en', 'readable');

        $this->assertSame('77 thousand', Readable::getCompactNumber(77700));
    }

    public function test_without_a_translator_the_output_is_english(): void
    {
        $this->app->setLocale('ar');
        $this->app->offsetUnset('translator');

        $this->assertSame('77K', Readable::getCompactNumber(77700));
        $this->assertSame('Wrong Input Type.', $this->typeErrorMessage());
    }

    public function test_translations_publish_with_the_four_tags(): void
    {
        $source = realpath(__DIR__.'/../../resources/lang');
        $target = $this->app->resourcePath('lang/vendor/readable');

        foreach (['pharaonic', 'laravel-readable', 'pharaonic-translations', 'readable-translations'] as $tag) {
            $paths = ServiceProvider::pathsToPublish(ReadableServiceProvider::class, $tag);

            $this->assertCount(1, $paths, $tag);
            $this->assertSame($source, realpath((string) array_key_first($paths)), $tag);
            $this->assertSame($target, reset($paths), $tag);
        }
    }

    private function typeErrorMessage(): string
    {
        try {
            Readable::getDecimal(null);
        } catch (TypeError $e) {
            return $e->getMessage();
        }

        $this->fail('No TypeError was thrown.');
    }
}
