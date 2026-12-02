<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_home_page(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertViewIs('pages.public.home');
        $response->assertSee('Selamat Datang di');
        $response->assertSee('assets/img/logo/smarsto-logo.png', false);
    }

    public function test_home_page_lists_menus_with_stock_status(): void
    {
        $foodCategory = Category::factory()->create(['name' => 'Makanan Berat']);
        $drinkCategory = Category::factory()->create(['name' => 'Minuman Dingin']);

        Menu::factory()->for($foodCategory)->create(['name' => 'Nasi Ayam Katsu', 'price' => 18000, 'current_stock' => 24]);
        Menu::factory()->for($drinkCategory)->create(['name' => 'Es Teh Lemon', 'current_stock' => 35]);
        Menu::factory()->for($foodCategory)->lowStock()->create(['name' => 'Paket Bento']);
        Menu::factory()->for($foodCategory)->soldOut()->create(['name' => 'Dimsum Ayam']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Nasi Ayam Katsu');
        $response->assertSee('Rp 18.000');
        $response->assertSee('24 porsi');
        $response->assertSee('35 gelas');
        $response->assertSee('Porsi Terbatas');
        $response->assertSee('Habis terjual untuk sesi ini');
        $response->assertSee('Makanan Berat');
        $response->assertViewHas('menus', fn ($menus): bool => $menus->count() === 4 && $menus->last()->name === 'Dimsum Ayam');
    }

    public function test_home_page_can_search_menus(): void
    {
        Menu::factory()->create(['name' => 'Jus Jeruk Murni']);
        Menu::factory()->create(['name' => 'Roti Bakar Coklat']);

        $response = $this->get(route('home', ['search' => 'jeruk']));

        $response->assertOk();
        $response->assertViewHas('menus', fn ($menus): bool => $menus->pluck('name')->all() === ['Jus Jeruk Murni']);
        $response->assertSee('Hasil pencarian untuk');
    }

    public function test_sold_out_menu_is_not_featured(): void
    {
        Menu::factory()->soldOut()->create(['name' => 'Dimsum Ayam']);
        $availableMenu = Menu::factory()->create(['name' => 'Mie Goreng Spesial']);

        $response = $this->get(route('home'));

        $response->assertViewHas('featuredMenu', fn (?Menu $featuredMenu): bool => $featuredMenu?->is($availableMenu) ?? false);
    }
}
