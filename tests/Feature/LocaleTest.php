<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_default_locale_is_english()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('<html lang="en">', false);
        $response->assertSee('Remember me');
    }

    public function test_language_can_be_switched_to_hungarian()
    {
        $this->from('/login')
            ->get('/locale/hu')
            ->assertRedirect('/login')
            ->assertSessionHas('locale', 'hu');

        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('<html lang="hu">', false);
        $response->assertSee('Emlékezzen rám');
        $response->assertSee('Elfelejtette a jelszavát?');
    }

    public function test_language_can_be_switched_back_to_english()
    {
        $this->withSession(['locale' => 'hu'])->get('/locale/en')->assertSessionHas('locale', 'en');

        $this->get('/login')->assertSee('Remember me');
    }

    public function test_unknown_locale_is_rejected()
    {
        $this->get('/locale/xx')->assertNotFound();
        $this->withSession(['locale' => 'xx'])->get('/login')->assertSee('<html lang="en">', false);
    }

    public function test_hungarian_terms_page_is_used()
    {
        $this->withSession(['locale' => 'hu'])->get('/terms-of-service')->assertSee('Felhasználási feltételek');
    }

    public function test_welcome_page_is_translated()
    {
        $this->withSession(['locale' => 'hu'])->get('/')->assertSee('Dokumentáció')->assertSee('Magyar');
    }

    public function test_onboarding_steps_are_translated()
    {
        $this->app->setLocale('hu');

        $this->blade('<x-jet-welcome />')
            ->assertSee('Üdvözöljük az Ambuláncban!')
            ->assertSee('Első lépés')
            ->assertSee('Felhasználási feltételek');
    }

    public function test_every_hungarian_translation_is_filled()
    {
        $translations = json_decode(file_get_contents(resource_path('lang/hu.json')), true);

        $this->assertIsArray($translations);

        foreach ($translations as $key => $value) {
            $this->assertNotSame('', trim($value), "Empty Hungarian translation for: {$key}");
        }
    }
}
