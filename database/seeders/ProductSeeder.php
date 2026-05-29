<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // ========== FRESH & CITRUS (category_id = 1) ==========
            [
                'name' => 'California Blue',
                'slug' => 'california-blue',
                'description' => 'Aroma segar khas California dengan sentuhan blue ocean dan citrus. Memberikan kesan muda, energik, dan penuh semangat.',
                'price' => 199000,
                'category_id' => 1,
                'image' => 'image/california-blue.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'California',
                'slug' => 'california',
                'description' => 'Aroma citrus segar dengan nuansa pantai California. Perpaduan lemon, orange blossom, dan marine notes.',
                'price' => 189000,
                'category_id' => 1,
                'image' => 'image/california.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Hawaiian Crush',
                'slug' => 'hawaiian-crush',
                'description' => 'Membawa suasana Hawaii dengan lychee, black tea, rose, lily, dan musk sensual.',
                'price' => 279000,
                'category_id' => 1,
                'image' => 'image/hawaiian-crush.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Musk Aura',
                'slug' => 'musk-aura',
                'description' => 'Aroma musk yang lembut dan tahan lama. Memberikan kesan bersih dan elegan.',
                'price' => 129000,
                'category_id' => 1,
                'image' => 'image/musk-aura.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Utopia',
                'slug' => 'utopia',
                'description' => 'Aroma taman putih dengan white floral, bergamot, white tea, citrus, ylang-ylang, iris, dan jasmine.',
                'price' => 269000,
                'category_id' => 1,
                'image' => 'image/utopia.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Inception',
                'slug' => 'inception',
                'description' => 'Aroma fresh dengan citrus dan aquatic notes. Cocok untuk cuaca panas dan summer.',
                'price' => 299000,
                'category_id' => 1,
                'image' => 'image/inception.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Sorrento',
                'slug' => 'sorrento',
                'description' => 'Terinspirasi dari kota Sorrento, Italia. Aroma citrus segar dengan sentuhan herbal.',
                'price' => 249000,
                'category_id' => 1,
                'image' => 'image/sorrento.jpg',
                'is_active' => true,
            ],

            // ========== SWEET & FLORAL (category_id = 2) ==========
            [
                'name' => 'Enchanted',
                'slug' => 'enchanted',
                'description' => 'Aroma floral negeri dongeng dengan mandarin orange, peony, rose, iris, dan musk.',
                'price' => 149000,
                'category_id' => 2,
                'image' => 'image/enchanted.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Pink Beach',
                'slug' => 'pink-beach',
                'description' => 'Aroma pantai tropis dengan pink floral, bunga eksotis, dan vanilla lembut.',
                'price' => 179000,
                'category_id' => 2,
                'image' => 'image/pink-beach.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Vanilla Clouds',
                'slug' => 'vanilla-clouds',
                'description' => 'Aroma vanilla lembut dengan marshmallow manis dan musk segar. Hangat dan nyaman.',
                'price' => 129000,
                'category_id' => 2,
                'image' => 'image/vanilla-clouds.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Sansa',
                'slug' => 'sansa',
                'description' => 'Aroma floral elegan dengan rose, lily, dan amber. Cocok untuk acara formal.',
                'price' => 219000,
                'category_id' => 2,
                'image' => 'image/sansa.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Sparkling Rose',
                'slug' => 'sparkling-rose',
                'description' => 'Aroma rose mewah dengan plum, sandalwood, patchouli, musk, dan amber.',
                'price' => 289000,
                'category_id' => 2,
                'image' => 'image/sparkling-rose.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Aphrodite',
                'slug' => 'aphrodite',
                'description' => 'Aroma floral mewah terinspirasi dewi cinta. Rose, jasmine, dan vanilla.',
                'price' => 259000,
                'category_id' => 2,
                'image' => 'image/aphrase.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Monaco Royale',
                'slug' => 'monaco-royale',
                'description' => 'Aroma mewah ala Monaco dengan floral eksklusif dan musk.',
                'price' => 299000,
                'category_id' => 2,
                'image' => 'image/monaco-royale.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Dreamscape',
                'slug' => 'dreamscape',
                'description' => 'Aroma floral dreamy dengan lavender, vanilla, dan musk lembut.',
                'price' => 239000,
                'category_id' => 2,
                'image' => 'image/dreamscape.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Reflection',
                'slug' => 'reflection',
                'description' => 'Aroma floral reflektif dengan white floral, tea, dan musk bersih.',
                'price' => 229000,
                'category_id' => 2,
                'image' => 'image/reflection.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Chai Crema Latte',
                'slug' => 'chai-crema-latte',
                'description' => 'Aroma chai tea hangat dengan crema latte. Hangat dan nyaman.',
                'price' => 189000,
                'category_id' => 2,
                'image' => 'image/chai-crema-latte.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Blossom',
                'slug' => 'blossom',
                'description' => 'Aroma bunga yang segar dan menenangkan. Cocok untuk suasana santai.',
                'price' => 159000,
                'category_id' => 2,
                'image' => 'image/Blossom.jpg',
                'is_active' => true,
            ],

            // ========== WOODY & EARTHY (category_id = 3) ==========
            [
                'name' => 'Black Opera',
                'slug' => 'black-opera',
                'description' => 'Parfum unisex elegan dan misterius. Cocok untuk acara formal.',
                'price' => 199000,
                'category_id' => 3,
                'image' => 'image/black-opera.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Verve',
                'slug' => 'verve',
                'description' => 'Aroma woody energik dengan sentuhan spicy. Memberikan semangat ekstra.',
                'price' => 209000,
                'category_id' => 3,
                'image' => 'image/verve.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Dark Secret',
                'slug' => 'dark-secret',
                'description' => 'Aroma misterius dengan dark woody dan amber. Untuk kesan eksklusif.',
                'price' => 249000,
                'category_id' => 3,
                'image' => 'image/dark-secret.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Satin Blanc',
                'slug' => 'satin-blanc',
                'description' => 'Aroma woody lembut semewah satin putih. Sandalwood, musk, dan vanilla.',
                'price' => 239000,
                'category_id' => 3,
                'image' => 'image/satin-blanc.jpg',
                'is_active' => true,
            ],

            // ========== LIMITED EDITION (category_id = 4) ==========
            [
                'name' => 'Mykonos - Invade',
                'slug' => 'mykonos-invade',
                'description' => 'Kolaborasi eksklusif dengan Indonesian E-Sports Team RRQ dan AlterEgo. Extrait de Parfum dengan ketahanan super long lasting.',
                'price' => 299000,
                'category_id' => 4,
                'image' => 'image/invade.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mykonos - Glitch',
                'slug' => 'mykonos-glitch',
                'description' => 'Bagian dari kolaborasi Mykonos x AlterEgo. Aroma unik dan tidak terduga dengan sentuhan digital.',
                'price' => 299000,
                'category_id' => 4,
                'image' => 'image/glitch.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mykonos - Empire',
                'slug' => 'mykonos-empire',
                'description' => 'Bagian dari kolaborasi Mykonos x RRQ. Aroma yang kuat dan berkarakter.',
                'price' => 299000,
                'category_id' => 4,
                'image' => 'image/empire.jpg',
                'is_active' => true,
            ],
            [
                'name' => 'Mykonos - MyEgo',
                'slug' => 'mykonos-myego',
                'description' => 'Aroma yang mencerminkan ego dan percaya diri. Dirancang untuk mereka yang berani menunjukkan jati diri.',
                'price' => 299000,
                'category_id' => 4,
                'image' => 'image/myego.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            // Cek apakah produk sudah ada berdasarkan slug
            $existing = Product::where('slug', $product['slug'])->first();
            
            if ($existing) {
                // Jika sudah ada, update
                $existing->update($product);
            } else {
                // Jika belum ada, buat baru
                Product::create($product);
            }
        }
    }
}