<?php

namespace Tests\Feature;

use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The company works in natural stone only: the default site copy and the
 * demo content never mention marble, granite or quartz.
 */
class NaturalStoneOnlyTest extends TestCase
{
    use RefreshDatabase;

    private const FORBIDDEN = '/رخام|جرانيت|كوارتز|marble|granite|quartz/iu';

    public function test_public_pages_talk_about_natural_stone_only(): void
    {
        $this->seed(DemoSeeder::class);

        foreach (['ar', 'en'] as $locale) {
            foreach (['home', 'stones.index', 'services.index', 'projects.index', 'blog.index', 'faq', 'about', 'contact', 'gallery'] as $route) {
                $html = $this->get(route($route, ['locale' => $locale]))->assertOk()->getContent();
                // Visible text, page title and meta description; file names in
                // attributes (e.g. texture-marble.webp) are internal slot keys.
                preg_match_all('/<meta[^>]+name="description"[^>]+content="([^"]*)"/', $html, $meta);
                $text = strip_tags(preg_replace('#<(script|style)\b[^>]*>.*?</\1>#si', ' ', $html)).' '.implode(' ', $meta[1]);

                $this->assertDoesNotMatchRegularExpression(self::FORBIDDEN, $text, "{$locale} {$route}");
            }
        }
    }

    public function test_the_catalogue_lists_saudi_natural_stones(): void
    {
        $this->seed(DemoSeeder::class);

        $this->get(route('stones.index', ['locale' => 'ar']))->assertOk()
            ->assertSee('حجر الرياض الأبيض')
            ->assertSee('حجر الرياض الأصفر')
            ->assertSee('حجر القصيم الأبيض')
            ->assertSee('بازلت المدينة المنورة');

        $this->get(route('stones.index', ['locale' => 'en']))->assertOk()
            ->assertSee('Riyadh White Stone')
            ->assertSee('Madinah Basalt');
    }
}
