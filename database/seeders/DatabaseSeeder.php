<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gumicoffee.test'],
            [
                'name' => 'Admin Gumi',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@gumicoffee.test'],
            [
                'name' => 'Pelanggan Gumi',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        Menu::whereIn('slug', [
            'kopi-susu-gumi',
            'americano-braga',
            'cold-brew-citrus',
            'matcha-oat-kyoto',
            'dark-chocolate-valrhona',
            'butter-croissant-panggang',
        ])->delete();

        $menus = [
            // Coffee
            [
                'name' => 'Es Kopi Susu Gula Aren',
                'slug' => 'es-kopi-susu-gula-aren',
                'category' => 'Coffee',
                'description' => 'Perpaduan double shot espresso arabika dengan susu segar dingin dan manis alami gula aren.',
                'price' => 22000,
                'image_path' => 'images/menus/es-kopi-susu-gula-aren.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Classic Americano',
                'slug' => 'classic-americano',
                'category' => 'Coffee',
                'description' => 'Double shot espresso arabika dengan air mineral murni, menghasilkan karakter rasa tegas dan bersih.',
                'price' => 18000,
                'image_path' => 'images/menus/classic-americano.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Cafe Latte',
                'slug' => 'cafe-latte',
                'category' => 'Coffee',
                'description' => 'Satu shot espresso penuh yang dipadukan dengan susu hangat lembut dan lapisan microfoam tipis.',
                'price' => 24000,
                'image_path' => 'images/menus/cafe-latte.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Cappuccino',
                'slug' => 'cappuccino',
                'category' => 'Coffee',
                'description' => 'Keseimbangan klasik antara espresso, susu hangat, dan busa susu tebal dengan taburan bubuk kakao.',
                'price' => 24000,
                'image_path' => 'images/menus/cappuccino.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Salted Caramel Latte',
                'slug' => 'salted-caramel-latte',
                'category' => 'Coffee',
                'description' => 'Perpaduan espresso, susu bertekstur lembut, dan saus karamel gurih dengan sentuhan garam laut.',
                'price' => 27000,
                'image_path' => 'images/menus/salted-caramel-latte.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Caffe Mocha',
                'slug' => 'caffe-mocha',
                'category' => 'Coffee',
                'description' => 'Kombinasi espresso arabika, saus cokelat pekat, dan susu segar untuk rasa kopi-cokelat yang kaya.',
                'price' => 27000,
                'image_path' => 'images/menus/caffe-mocha.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Vanilla Cold Brew',
                'slug' => 'vanilla-cold-brew',
                'category' => 'Coffee',
                'description' => 'Kopi seduh dingin selama 16 jam dengan aroma vanila lembut dan akhir rasa yang menyegarkan.',
                'price' => 25000,
                'image_path' => 'images/menus/vanilla-cold-brew.jpg',
                'is_available' => false,
            ],

            // Non-Coffee
            [
                'name' => 'Matcha Oat Latte',
                'slug' => 'matcha-oat-latte',
                'category' => 'Non-Coffee',
                'description' => 'Bubuk teh hijau matcha pilihan yang dikocok halus lalu disajikan bersama susu gandum lembut.',
                'price' => 28000,
                'image_path' => 'images/menus/matcha-oat-latte.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Signature Dark Chocolate',
                'slug' => 'signature-dark-chocolate',
                'category' => 'Non-Coffee',
                'description' => 'Minuman cokelat hitam pekat 70 persen kakao dengan tekstur kental dan rasa pahit-manis seimbang.',
                'price' => 26000,
                'image_path' => 'images/menus/signature-dark-chocolate.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Red Velvet Latte',
                'slug' => 'red-velvet-latte',
                'category' => 'Non-Coffee',
                'description' => 'Minuman non-kopi beraroma cocoa red velvet lembut yang berpadu dengan susu segar pilihan.',
                'price' => 25000,
                'image_path' => 'images/menus/red-velvet-latte.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Cookies & Cream Frappe',
                'slug' => 'cookies-and-cream-frappe',
                'category' => 'Non-Coffee',
                'description' => 'Campuran susu dingin, krim vanila, dan remahan biskuit cokelat renyah yang diblender lembut.',
                'price' => 28000,
                'image_path' => 'images/menus/cookies-and-cream-frappe.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Taro Milk Latte',
                'slug' => 'taro-milk-latte',
                'category' => 'Non-Coffee',
                'description' => 'Racikan taro lembut dengan susu segar yang memberikan rasa manis gurih dan tekstur creamy.',
                'price' => 25000,
                'image_path' => 'images/menus/taro-milk-latte.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Lemon Tea Honey',
                'slug' => 'lemon-tea-honey',
                'category' => 'Non-Coffee',
                'description' => 'Seduhan teh hitam segar dengan perasan lemon asli dan madu murni yang menyegarkan.',
                'price' => 20000,
                'image_path' => 'images/menus/lemon-tea-honey.jpg',
                'is_available' => true,
            ],

            // Pastry (Donat & Roti)
            [
                'name' => 'Classic Glazed Donut',
                'slug' => 'classic-glazed-donut',
                'category' => 'Pastry',
                'description' => 'Donat ragi klasik bertekstur empuk dengan lapisan glasir gula vanila tipis yang manis lembut.',
                'price' => 15000,
                'image_path' => 'images/menus/classic-glazed-donut.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Chocolate Bomboloni Donut',
                'slug' => 'chocolate-bomboloni-donut',
                'category' => 'Pastry',
                'description' => 'Donat empuk bertabur gula halus dengan isian krim ganache cokelat pekat yang melimpah.',
                'price' => 18000,
                'image_path' => 'images/menus/chocolate-bomboloni-donut.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Matcha Cream Donut',
                'slug' => 'matcha-cream-donut',
                'category' => 'Pastry',
                'description' => 'Donat lembut dengan lapisan glasir teh hijau dan isian custard krim matcha yang harum.',
                'price' => 18000,
                'image_path' => 'images/menus/matcha-cream-donut.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Strawberry Ring Donut',
                'slug' => 'strawberry-ring-donut',
                'category' => 'Pastry',
                'description' => 'Donat cincin empuk dengan glasir stroberi manis-asam segar dan taburan remah biskuit.',
                'price' => 16000,
                'image_path' => 'images/menus/strawberry-ring-donut.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Butter Croissant',
                'slug' => 'butter-croissant',
                'category' => 'Pastry',
                'description' => 'Roti pastry berlapis mentega yang dipanggang setiap pagi hingga renyah di luar dan lembut di dalam.',
                'price' => 22000,
                'image_path' => 'images/menus/butter-croissant.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Pain au Chocolat',
                'slug' => 'pain-au-chocolat',
                'category' => 'Pastry',
                'description' => 'Roti pastry lipat berlapis mentega renyah dengan isian batang cokelat hitam yang meleleh saat hangat.',
                'price' => 24000,
                'image_path' => 'images/menus/pain-au-chocolat.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Cinnamon Roll',
                'slug' => 'cinnamon-roll',
                'category' => 'Pastry',
                'description' => 'Roti gulung hangat beraroma kayu manis dan gula palem dengan olesan krim keju lembut di atasnya.',
                'price' => 23000,
                'image_path' => 'images/menus/cinnamon-roll.jpg',
                'is_available' => true,
            ],
            [
                'name' => 'Garlic Cheese Bread',
                'slug' => 'garlic-cheese-bread',
                'category' => 'Pastry',
                'description' => 'Roti panggang lembut dengan olesan mentega bawang putih harum, peterseli, dan isian krim keju gurih.',
                'price' => 24000,
                'image_path' => 'images/menus/garlic-cheese-bread.jpg',
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['slug' => $menu['slug']],
                $menu
            );
        }
    }
}
