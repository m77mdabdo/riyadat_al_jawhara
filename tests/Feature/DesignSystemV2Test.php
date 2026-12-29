<?php

namespace Tests\Feature;

use App\Actions\Leads\ExportLeadsCsv;
use App\Enums\MenuLocation;
use App\Enums\PageKey;
use App\Models\Lead;
use App\Models\Menu;
use App\Models\Page;
use App\Notifications\NewLeadNotification;
use App\Support\Navigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Tests\TestCase;

class DesignSystemV2Test extends TestCase
{
    use RefreshDatabase;

    private function valid(array $overrides = []): array
    {
        return array_merge(['name' => 'Customer', 'phone' => '0500000000', 'message' => 'Quote', 'consent' => '1'], $overrides);
    }

    public function test_quote_form_offers_an_optional_area_field(): void
    {
        $html = $this->get(route('contact', ['locale' => 'ar']))->assertOk()->getContent();

        $this->assertStringContainsString('name="area_m2"', $html);
        $this->assertStringContainsString('inputmode="numeric"', $html);
        $this->assertStringContainsString(__('site.contact.form_area_m2', [], 'ar'), $html);
    }

    public function test_area_is_stored_and_arabic_digits_are_normalized(): void
    {
        $this->post(route('contact.store'), $this->valid(['area_m2' => '١٢٠']))->assertSessionHasNoErrors();

        $this->assertSame(120, Lead::query()->sole()->area_m2);
    }

    public function test_area_stays_optional_and_rejects_non_numbers(): void
    {
        $this->post(route('contact.store'), $this->valid())->assertSessionHasNoErrors();
        $this->assertNull(Lead::query()->sole()->area_m2);

        $this->post(route('contact.store'), $this->valid(['area_m2' => 'big']))->assertSessionHasErrors('area_m2');
        $this->post(route('contact.store'), $this->valid(['area_m2' => '0']))->assertSessionHasErrors('area_m2');
        $this->assertSame(1, Lead::query()->count());
    }

    public function test_area_field_can_be_hidden_from_the_dashboard(): void
    {
        $this->artisan('app:import-site-content');
        $page = Page::query()->where('key', PageKey::Contact->value)->sole();
        $page->update(['options' => ['fields' => ['area_m2' => ['show' => false]]]]);

        $this->assertStringNotContainsString('name="area_m2"', $this->get(route('contact'))->getContent());

        // A value sent anyway is ignored.
        $this->post(route('contact.store'), $this->valid(['area_m2' => '300']))->assertSessionHasNoErrors();
        $this->assertNull(Lead::query()->sole()->area_m2);
    }

    public function test_area_is_in_the_csv_export_and_lead_email(): void
    {
        $lead = Lead::create(['name' => 'A', 'phone' => '0500000000', 'area_m2' => 1250, 'status' => 'new', 'source' => 'website']);

        $this->assertSame('Area (m2)', last(ExportLeadsCsv::HEADERS));
        $this->assertSame(1250, last(ExportLeadsCsv::row($lead)));

        $html = (string) (new NewLeadNotification($lead))->toMail(new AnonymousNotifiable)->render();
        $this->assertStringContainsString('1,250 m²', $html);
    }

    public function test_built_in_header_has_six_links_and_phones_keep_blog_faq_and_contact(): void
    {
        $this->get(route('home', ['locale' => 'en']));

        $header = array_column(Navigation::main(), 'route');
        $this->assertSame(['home', 'services.index', 'stones.index', 'projects.index', 'gallery', 'about'], $header);

        $mobile = array_column(Navigation::mobile(), 'route');
        foreach (['blog.index', 'faq', 'contact'] as $route) {
            $this->assertContains($route, $mobile);
        }
        $this->assertCount(9, $mobile);

        // The footer still lists every page.
        $footer = array_column(Navigation::footerColumns()[0]['links'], 'route');
        $this->assertContains('faq', $footer);
        $this->assertContains('blog.index', $footer);
    }

    public function test_phone_menu_adds_missing_pages_to_an_edited_header_menu(): void
    {
        $this->artisan('app:import-site-content');
        $header = Menu::query()->where('location', MenuLocation::Header->value)->sole();
        $this->assertSame(6, $header->allItems()->count());

        Navigation::flush();
        $this->get(route('home', ['locale' => 'en']));
        $mobile = array_column(Navigation::mobile(), 'route');
        $this->assertSame(['home', 'services.index', 'stones.index', 'projects.index', 'gallery', 'about', 'blog.index', 'faq', 'contact'], $mobile);
    }

    public function test_home_uses_the_warm_dark_hero_sadu_band_and_gold_action(): void
    {
        $html = $this->get(route('home', ['locale' => 'ar']))->assertOk()->getContent();

        $this->assertStringContainsString('hero-cinema relative bg-night', $html);
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'class="fill-sadu"'), 'Sadu band under the hero and on the footer');
        $this->assertStringContainsString('bg-gold-400 text-night', $html);
        // No label above every heading and no ornament under it (template chrome).
        $this->assertStringNotContainsString(__('site.home.eyebrow_services', [], 'ar'), $html);
    }

    public function test_typography_uses_three_faces_and_three_weights(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));
        foreach (['cairo', 'reem-kufi', '@fontsource-variable/inter'] as $old) {
            $this->assertStringNotContainsString($old, $css);
        }
        $layout = file_get_contents(resource_path('views/components/layout.blade.php'));
        $this->assertStringContainsString('ibm-plex-sans-arabic-latin-400-normal', $layout, 'English preloads the Plex body face');
        $config = file_get_contents(base_path('tailwind.config.js'));
        $this->assertStringContainsString("bold: '600'", $config);

        $html = $this->get(route('home', ['locale' => 'en']))->assertOk()->getContent();
        $this->assertStringNotContainsString('uppercase', $html);
    }
}
