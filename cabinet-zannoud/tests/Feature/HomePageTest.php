<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_cabinet_details_and_active_services(): void
    {
        $active = Service::factory()->create([
            'title_fr' => 'Consultation Urologique',
            'is_active' => true,
        ]);

        $inactive = Service::factory()->inactive()->create([
            'title_fr' => 'Service masqué',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dr Mohamed Zannoud')
            ->assertSee(config('cabinet.address'))
            ->assertSee(config('cabinet.phone'))
            ->assertSee('wa.me/'.config('cabinet.whatsapp'), false)
            ->assertSee(config('cabinet.map_embed_url'))
            ->assertSee('images/photo-cabinet.jpeg', false)
            ->assertSee(__('messages.about.gallery_caption'))
            ->assertSee('Consultation Urologique')
            ->assertDontSee($inactive->title_fr)
            ->assertSee(__('messages.booking.form_title'));
    }

    public function test_home_page_renders_right_to_left_in_arabic(): void
    {
        Service::factory()->create([
            'title_fr' => 'Consultation Urologique',
            'title_ar' => 'استشارة المسالك البولية',
        ]);

        $this->withSession(['locale' => 'ar'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('lang="ar"', false)
            ->assertSee('استشارة المسالك البولية')
            ->assertSee('العربية');
    }

    public function test_language_switcher_updates_the_session_locale(): void
    {
        $this->from(route('home'))
            ->get(route('lang.switch', ['locale' => 'ar']))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'ar');

        $this->from(route('home'))
            ->get(route('lang.switch', ['locale' => 'fr']))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'fr');
    }

    public function test_language_switcher_ignores_unsupported_locales(): void
    {
        $this->withSession(['locale' => 'ar'])
            ->from(route('home'))
            ->get(route('lang.switch', ['locale' => 'en']))
            ->assertRedirect(route('home'))
            ->assertSessionHas('locale', 'ar');
    }
}
