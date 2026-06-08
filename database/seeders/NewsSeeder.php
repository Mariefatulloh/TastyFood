<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data berita yang sudah ada
        $news = [
            [
                'title' => 'Tips Makan Sehat Harian untuk Keluarga',
                'slug' => 'tips-makan-sehat-harian',
                'excerpt' => 'Pelajari cara mudah menerapkan pola makan sehat dalam kehidupan sehari-hari keluarga Anda.',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
                'image' => 'contohgambarberita1.png',
                'author' => 'Admin',
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Resep Salad Segar untuk Musim Panas',
                'slug' => 'resep-salad-segar-musim-panas',
                'excerpt' => 'Nikmati kesegaran salad dengan resep mudah dan bahan-bahan yang mudah ditemukan.',
                'content' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
                'image' => 'contohgambarberita2.png',
                'author' => 'Chef Maria',
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Manfaat Makanan Organik untuk Kesehatan',
                'slug' => 'manfaat-makanan-organik',
                'excerpt' => 'Temukan berbagai manfaat kesehatan dari mengonsumsi makanan organik secara rutin.',
                'content' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.',
                'image' => 'contohgambarberita3.png',
                'author' => 'Dr. Health',
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Trend Makanan Sehat Tahun 2024',
                'slug' => 'trend-makanan-sehat-2024',
                'excerpt' => 'Simak prediksi trend makanan sehat yang akan populer di tahun 2024.',
                'content' => 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt.',
                'image' => 'contohgambarberita4.png',
                'author' => 'Food Analyst',
                'status' => 'published',
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Cara Memilih Bahan Makanan yang Berkualitas',
                'slug' => 'cara-memilih-bahan-makanan-berkualitas',
                'excerpt' => 'Panduan lengkap memilih bahan makanan segar dan berkualitas untuk keluarga.',
                'content' => 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.',
                'image' => 'contohgambarberita5.png',
                'author' => 'Nutrition Expert',
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Menu Diet Seimbang untuk Pemula',
                'slug' => 'menu-diet-seimbang-pemula',
                'excerpt' => 'Rekomendasi menu diet seimbang yang mudah diikuti untuk pemula.',
                'content' => 'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur.',
                'image' => 'contohgambarberita6.png',
                'author' => 'Diet Consultant',
                'status' => 'published',
                'published_at' => now()->subDays(6),
            ],
        ];

        // 12 Data berita tambahan
        $additionalNews = [
            [
                'title' => 'Pentingnya Sarapan Pagi untuk Produktivitas',
                'slug' => 'pentingnya-sarapan-pagi',
                'excerpt' => 'Sarapan yang tepat dapat meningkatkan energi dan fokus sepanjang hari.',
                'content' => 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur.',
                'image' => 'contohgambarberita7.png',
                'author' => 'Morning Health',
                'status' => 'published',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Mengolah Sayuran Hijau Agar Tetap Bernutrisi',
                'slug' => 'mengolah-sayuran-hijau',
                'excerpt' => 'Teknik memasak yang benar agar vitamin pada sayuran hijau tidak hilang.',
                'content' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident.',
                'image' => 'contohgambarberita8.png',
                'author' => 'Gardener Chef',
                'status' => 'published',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Jus Detoks Alami untuk Pembersihan Tubuh',
                'slug' => 'jus-detoks-alami',
                'excerpt' => 'Resep jus segar yang membantu proses detoksifikasi tubuh secara alami.',
                'content' => 'Similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.',
                'image' => 'contohgambarberita9.png',
                'author' => 'Healthy Drink',
                'status' => 'published',
                'published_at' => now()->subDays(9),
            ],
            [
                'title' => 'Hindari Makanan Ini untuk Jantung Sehat',
                'slug' => 'hindari-makanan-jantung-sehat',
                'excerpt' => 'Daftar makanan yang sebaiknya dibatasi untuk menjaga kesehatan kardiovaskular.',
                'content' => 'Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae.',
                'image' => 'contohgambarberita10.png',
                'author' => 'Cardio Care',
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Tujuh Sumber Protein Nabati Terbaik',
                'slug' => 'sumber-protein-nabati',
                'excerpt' => 'Alternatif protein tanpa daging yang bagus untuk vegetarian dan vegan.',
                'content' => 'Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat.',
                'image' => 'contohgambarberita11.png',
                'author' => 'Vegan Life',
                'status' => 'published',
                'published_at' => now()->subDays(11),
            ],
            [
                'title' => 'Cara Menyimpan Makanan Agar Tahan Lama',
                'slug' => 'cara-menyimpan-makanan',
                'excerpt' => 'Tips praktis untuk menyimpan bahan makanan agar tetap segar lebih lama.',
                'content' => 'Quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.',
                'image' => 'contohgambarberita12.png',
                'author' => 'Home Keeper',
                'status' => 'published',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Pola Makan Mediterania: Panduan Lengkap',
                'slug' => 'pola-makan-mediterania',
                'excerpt' => 'Pelajari prinsip dan manfaat dari salah satu pola makan tersehat di dunia.',
                'content' => 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.',
                'image' => 'contohgambarberita13.png',
                'author' => 'World Diet',
                'status' => 'published',
                'published_at' => now()->subDays(13),
            ],
            [
                'title' => 'Resiko Konsumsi Gula Berlebihan',
                'slug' => 'resiko-gula-berlebihan',
                'excerpt' => 'Dampak negatif dari terlalu banyak mengonsumsi gula terhadap kesehatan tubuh.',
                'content' => 'Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur.',
                'image' => 'contohgambarberita14.png',
                'author' => 'Sugar Watch',
                'status' => 'published',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Makanan untuk Meningkatkan Kekebalan Tubuh',
                'slug' => 'makanan-kekebalan-tubuh',
                'excerpt' => 'Daftar superfood yang dapat memperkuat sistem imun Anda.',
                'content' => 'Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae.',
                'image' => 'contohgambarberita15.png',
                'author' => 'Immunity Booster',
                'status' => 'published',
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Kreasi Bekal Sehat Anak Sekolah',
                'slug' => 'bekal-sehat-anak-sekolah',
                'excerpt' => 'Ide bekal sekolah yang bergizi, menarik, dan mudah dibuat.',
                'content' => 'Itaque earum rerum hic tenetur a sapiente delectus, ut aut reiciendis voluptatibus maiores alias consequatur aut perferendis doloribus asperiores repellat.',
                'image' => 'contohgambarberita16.png',
                'author' => 'Parenting Chef',
                'status' => 'published',
                'published_at' => now()->subDays(16),
            ],
            [
                'title' => 'Membuat Minyak Zaitun Sendiri di Rumah',
                'slug' => 'membuat-minyak-zaitun',
                'excerpt' => 'Langkah-langkah sederhana untuk membuat minyak zaitun murni (virgin olive oil).',
                'content' => 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur.',
                'image' => 'contohgambarberita17.png',
                'author' => 'Oil Expert',
                'status' => 'published',
                'published_at' => now()->subDays(17),
            ],
            [
                'title' => 'Tips Memasak Hemat Energi dan Waktu',
                'slug' => 'memasak-hemat-energi',
                'excerpt' => 'Strategi memasak yang efisien tanpa mengurangi kualitas rasa dan nutrisi.',
                'content' => 'Similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.',
                'image' => 'contohgambarberita18.png',
                'author' => 'Efficiency Guru',
                'status' => 'published',
                'published_at' => now()->subDays(18),
            ],
        ];

        // Gabungkan kedua array
        $allNews = array_merge($news, $additionalNews);

        // Hapus semua data News yang sudah ada untuk seed ulang yang bersih
        News::truncate();

        // Masukkan data ke database
        foreach ($allNews as $item) {
            // Pastikan slug dibuat dari title jika belum ada
            $item['slug'] = $item['slug'] ?? Str::slug($item['title']);

            News::create($item);
        }
    }
}
