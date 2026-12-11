<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_ac4_database_seeder_creates_demo_accounts_and_menus_with_existing_static_images(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@gumicoffee.test')->first();
        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->isAdmin());

        $customer = User::where('email', 'customer@gumicoffee.test')->first();
        $this->assertNotNull($customer);
        $this->assertSame('customer', $customer->role);
        $this->assertFalse($customer->isAdmin());

        $menus = Menu::all();
        $this->assertGreaterThanOrEqual(20, $menus->count());

        $categories = $menus->pluck('category')->unique()->all();
        $this->assertContains('Coffee', $categories);
        $this->assertContains('Non-Coffee', $categories);
        $this->assertContains('Pastry', $categories);

        $this->assertGreaterThanOrEqual(5, $menus->where('is_available', true)->count());
        $this->assertGreaterThanOrEqual(1, $menus->where('is_available', false)->count());

        $menuNames = $menus->pluck('name')->all();
        $this->assertContains('Es Kopi Susu Gula Aren', $menuNames);
        $this->assertContains('Classic Americano', $menuNames);
        $this->assertContains('Matcha Oat Latte', $menuNames);
        $this->assertContains('Classic Glazed Donut', $menuNames);
        $this->assertContains('Chocolate Bomboloni Donut', $menuNames);
        $this->assertContains('Butter Croissant', $menuNames);
        $this->assertContains('Garlic Cheese Bread', $menuNames);

        foreach ($menus as $menu) {
            $this->assertNotNull($menu->image_path);
            $this->assertStringEndsWith('.jpg', $menu->image_path);
            $this->assertFileExists(public_path($menu->image_path));
            $this->assertStringNotContainsStringIgnoringCase('Braga', $menu->name.' '.$menu->description);
            $this->assertStringNotContainsStringIgnoringCase('Bandung', $menu->name.' '.$menu->description);
            $this->assertStringNotContainsStringIgnoringCase('Jawa Barat', $menu->name.' '.$menu->description);
            $this->assertStringNotContainsStringIgnoringCase('Pangalengan', $menu->name.' '.$menu->description);
            $this->assertStringNotContainsStringIgnoringCase('Kyoto', $menu->name.' '.$menu->description);
        }
    }
}
