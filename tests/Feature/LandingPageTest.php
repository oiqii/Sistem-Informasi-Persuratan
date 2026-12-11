<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_the_persuratan_landing_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertViewIs('welcome')
            ->assertSee('PORTAL PERSURATAN INTERNAL')
            ->assertSee('Kelola surat masuk, surat keluar, dan disposisi.')
            ->assertSee('Masuk ke Sistem')
            ->assertSee(route('login'))
            ->assertDontSee('Fitur Utama')
            ->assertDontSee('Daftar');
    }

    public function test_authenticated_users_are_offered_the_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'staff']);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSeeText('Dashboard')
            ->assertSee(route('dashboard'));
    }
}
