<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Photo;
use App\Models\Testimonial;
use App\Models\TimelineEvent;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // Kategori artikel
        foreach ([
            ['Cake & Ulang Tahun', 'cake-ulang-tahun'],
            ['Oleh-Oleh', 'oleh-oleh'],
            ['Parenting & Keluarga', 'parenting-keluarga'],
            ['Produk & Rekomendasi', 'produk-rekomendasi'],
        ] as $i => [$name, $slug]) {
            ArticleCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'sort_order' => $i + 1]);
        }

        Article::query()
            ->where('slug', 'judul-artikel')
            ->where('title', 'Judul Artikel')
            ->delete();

        $categoryIds = ArticleCategory::query()->pluck('id', 'slug');
        $articles = [
            [
                'slug' => 'panduan-menyiapkan-snack-box-acara',
                'title' => 'Panduan Menyiapkan Snack Box untuk Acara Keluarga dan Kantor',
                'category' => 'produk-rekomendasi',
                'excerpt' => 'Menentukan camilan untuk banyak tamu bisa lebih mudah dengan memperhatikan jenis acara, jumlah porsi, dan pilihan rasa.',
                'body' => "Snack box membantu panitia menyiapkan camilan yang praktis untuk dibagikan. Sebelum memilih, catat jumlah tamu dan waktu acara agar jumlah porsinya lebih terencana.\n\nPilih variasi rasa yang sesuai dengan suasana acara. Untuk rapat atau pertemuan keluarga, kombinasi pilihan manis dan gurih dapat memberi variasi tanpa membuat isi kotak terasa berlebihan.\n\nJika ada kebutuhan khusus seperti pantangan bahan atau waktu pengantaran, sampaikan saat bertanya. Ketersediaan produk dan pilihan kemasan dapat berubah, jadi konfirmasikan detailnya kepada tim sebelum memesan.",
                'image' => 'images/produk-roti-modern.webp',
                'read_minutes' => 3,
                'is_featured' => true,
            ],
            [
                'slug' => 'memilih-cake-ulang-tahun-anak',
                'title' => 'Tips Memilih Cake Ulang Tahun Anak yang Disukai Keluarga',
                'category' => 'cake-ulang-tahun',
                'excerpt' => 'Rasa, ukuran, dan desain kue bisa disesuaikan dengan acara agar momen ulang tahun terasa lebih personal.',
                'body' => "Mulailah dari jumlah orang yang akan ikut merayakan. Perkiraan porsi membantu menentukan ukuran cake yang sesuai dan mengurangi sisa setelah acara.\n\nAjak anak memilih rasa atau tema yang ia sukai. Jika menginginkan tulisan, warna, atau hiasan tertentu, siapkan contoh gambar dan tanyakan lebih awal apakah desain tersebut dapat dibuat.\n\nSebelum mengunci pesanan, pastikan kembali nama, tanggal pengambilan, ukuran, dan detail dekorasi. Konfirmasi langsung kepada tim Trans Family Bakery untuk mengetahui pilihan yang tersedia.",
                'image' => 'images/produk-kue-ultah.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
            [
                'slug' => 'ide-hampers-roti-untuk-silaturahmi',
                'title' => 'Ide Hampers Roti untuk Silaturahmi dan Momen Spesial',
                'category' => 'oleh-oleh',
                'excerpt' => 'Hampers sederhana dapat menjadi buah tangan yang hangat. Sesuaikan pilihan dengan penerima dan kesempatan.',
                'body' => "Saat berkunjung ke rumah keluarga atau sahabat, hampers berisi roti dan kue bisa menjadi cara sederhana untuk berbagi. Pilih isi yang mudah dinikmati bersama dan cocok dengan selera penerima.\n\nPertimbangkan kapan hampers akan diberikan dan berapa lama perjalanan menuju lokasi. Tanyakan informasi penyimpanan serta pilihan kemasan yang tersedia ketika memesan.\n\nSebuah kartu ucapan singkat dapat membuat hadiah terasa lebih pribadi. Jika ingin menyiapkan beberapa hampers, konfirmasikan jumlah dan waktu pengambilan lebih awal.",
                'image' => 'images/produk-hampers.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
            [
                'slug' => 'cara-menyimpan-roti-setelah-dibeli',
                'title' => 'Cara Menyimpan Roti agar Tetap Nikmat Setelah Dibeli',
                'category' => 'produk-rekomendasi',
                'excerpt' => 'Perhatikan jenis roti, kemasan, dan petunjuk penyimpanan supaya teksturnya tetap nyaman dinikmati.',
                'body' => "Setelah membeli roti, simpan sesuai petunjuk yang tertera pada kemasan. Untuk roti yang masih berada dalam kemasan tertutup, pastikan kemasan tidak terbuka sebelum akan disantap.\n\nHindari meletakkan roti di tempat yang terkena panas atau sinar matahari langsung. Jenis kue dengan isian atau topping tertentu mungkin memerlukan cara penyimpanan berbeda.\n\nJika ragu, tanyakan kepada staf tentang cara menyimpan produk yang dibeli. Mengikuti saran untuk tiap jenis produk lebih baik daripada menganggap semua roti dan kue memiliki cara penyimpanan yang sama.",
                'image' => 'images/produk-roti-jadul.webp',
                'read_minutes' => 2,
                'is_featured' => false,
            ],
            [
                'slug' => 'oleh-oleh-khas-langkat-untuk-keluarga',
                'title' => 'Memilih Oleh-Oleh Khas Langkat untuk Dibawa Pulang',
                'category' => 'oleh-oleh',
                'excerpt' => 'Cari buah tangan yang sesuai dengan perjalanan dan mudah dibagikan kepada keluarga di rumah.',
                'body' => "Sebelum memilih oleh-oleh, pikirkan siapa saja yang akan menikmatinya dan berapa lama perjalanan pulang. Pilihan yang mudah dibagikan sering cocok untuk dibawa saat berkunjung atau berkumpul bersama keluarga.\n\nPeriksa kemasan dan tanyakan cara membawa serta menyimpan produk. Bila perjalanan cukup jauh, staf dapat membantu menjelaskan pilihan yang tersedia dan hal-hal yang perlu diperhatikan.\n\nSetiap orang punya selera berbeda. Memilih beberapa rasa atau jenis yang disukai keluarga dapat membuat momen berbagi terasa lebih menyenangkan.",
                'image' => 'images/produk-khas-langkat.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
            [
                'slug' => 'menyiapkan-perayaan-keluarga-dengan-kue',
                'title' => 'Menyiapkan Perayaan Keluarga dengan Kue Favorit',
                'category' => 'parenting-keluarga',
                'excerpt' => 'Dari memilih rasa sampai menentukan waktu pengambilan, beberapa langkah kecil membantu persiapan acara lebih tenang.',
                'body' => "Perayaan keluarga tidak harus rumit untuk menjadi berkesan. Tentukan lebih dahulu jumlah tamu dan suasana acara, lalu pilih kue yang sesuai untuk dinikmati bersama.\n\nBicarakan pilihan rasa dan tampilan dengan anggota keluarga. Untuk kue bertema atau pesanan khusus, sampaikan detail yang diinginkan dan berikan waktu bagi toko untuk mengonfirmasi ketersediaannya.\n\nSimpan informasi pesanan seperti tanggal, waktu pengambilan, dan nama pemesan. Dengan begitu, keluarga bisa lebih fokus menikmati acara bersama.",
                'image' => 'images/kolase-2.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
            [
                'slug' => 'memilih-roti-untuk-kebutuhan-harian-dan-acara',
                'title' => 'Pilihan Roti untuk Kebutuhan Harian hingga Acara Bersama',
                'category' => 'produk-rekomendasi',
                'excerpt' => 'Kebutuhan sarapan, camilan, dan acara tentu berbeda. Kenali hal yang bisa dipertimbangkan sebelum memilih roti.',
                'body' => "Untuk kebutuhan sehari-hari, pilih roti yang praktis disajikan dan sesuai dengan selera keluarga. Saat menyiapkan acara, pertimbangkan jumlah tamu, waktu penyajian, serta cara membagikan makanan.\n\nBuat daftar kebutuhan sebelum berkunjung atau memesan. Dengan begitu, pilihan produk, jumlah, dan waktu pengambilan dapat dibicarakan dengan lebih jelas.\n\nJenis dan ketersediaan produk bisa berubah. Hubungi Trans Family Bakery untuk mendapatkan informasi terbaru sebelum membuat rencana.",
                'image' => 'images/produk-roti-jadul.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
            [
                'slug' => 'roti-gurih-untuk-bekal-dan-camilan',
                'title' => 'Roti Gurih untuk Bekal, Perjalanan, dan Camilan Keluarga',
                'category' => 'produk-rekomendasi',
                'excerpt' => 'Camilan gurih bisa menjadi pilihan praktis untuk perjalanan atau waktu istirahat bersama keluarga.',
                'body' => "Saat memilih bekal, pikirkan kapan makanan akan disantap dan bagaimana cara membawanya. Roti dengan porsi praktis dapat memudahkan perjalanan atau waktu istirahat yang singkat.\n\nSimpan bekal di tempat yang bersih dan terlindung. Jika perjalanan panjang, tanyakan cara penyimpanan yang sesuai untuk jenis roti yang dipilih.\n\nSelera setiap anggota keluarga berbeda-beda. Menanyakan pilihan rasa dan ketersediaan lebih dulu akan membantu menemukan camilan yang cocok.",
                'image' => 'images/produk-roti-modern.webp',
                'read_minutes' => 2,
                'is_featured' => false,
            ],
            [
                'slug' => 'roti-manis-untuk-santai-sore',
                'title' => 'Roti Manis sebagai Teman Santai Sore di Rumah',
                'category' => 'produk-rekomendasi',
                'excerpt' => 'Momen santai terasa lebih hangat dengan camilan sederhana yang bisa dinikmati bersama.',
                'body' => "Waktu sore sering menjadi kesempatan untuk berhenti sejenak setelah aktivitas. Menyajikan roti manis bersama minuman hangat bisa menjadi cara sederhana untuk berkumpul dan berbincang.\n\nPilih rasa yang disukai keluarga dan sajikan secukupnya agar mudah dinikmati bersama. Jika ingin mencoba varian tertentu, cek pilihan yang tersedia di katalog atau tanyakan langsung ke outlet.\n\nSimpan sisa roti sesuai petunjuk pada kemasan. Perhatikan juga informasi khusus untuk produk dengan isian atau topping.",
                'image' => 'images/kolase-3.webp',
                'read_minutes' => 2,
                'is_featured' => false,
            ],
            [
                'slug' => 'hal-yang-disiapkan-sebelum-memesan-cake',
                'title' => 'Hal yang Perlu Disiapkan Sebelum Memesan Cake Ulang Tahun',
                'category' => 'cake-ulang-tahun',
                'excerpt' => 'Catatan kecil tentang tanggal, porsi, rasa, dan desain membantu proses pemesanan cake lebih lancar.',
                'body' => "Sebelum memesan cake, tentukan tanggal acara dan perkiraan jumlah orang yang akan menikmati. Informasi ini membantu saat menanyakan ukuran dan pilihan yang tersedia.\n\nJika memiliki ide desain, siapkan referensi sederhana dan jelaskan bagian yang paling penting. Tanyakan juga apakah tulisan, warna, atau dekorasi yang diinginkan bisa disiapkan.\n\nBaca kembali detail pesanan sebelum dikonfirmasi, termasuk nama, tanggal, dan waktu pengambilan. Untuk memastikan pesanan sesuai kebutuhan, hubungi tim lebih awal.",
                'image' => 'images/produk-kue-ultah.webp',
                'read_minutes' => 3,
                'is_featured' => false,
            ],
        ];

        foreach ($articles as $index => $article) {
            Article::firstOrCreate(
                ['slug' => $article['slug']],
                [
                    'article_category_id' => $categoryIds[$article['category']],
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'body' => $article['body'],
                    'image' => $article['image'],
                    'is_featured' => $article['is_featured'],
                    'read_minutes' => $article['read_minutes'],
                    'published_at' => now()->subDays($index),
                ]
            );
        }

        // Testimoni
        foreach ([
            'Nggak nyangka mini cake bisa seenak ini. Meski ukurannya kecil, rasanya tetap sama lembut, manisnya pas, dan benar-benar bikin nagih',
            'Harga yg murah tapi rasa mahal, sangat cocok buat beli oleh oleh',
            'Tempatnya nyaman dan bersih, pilihan kue dan rotinya enak-enak. Aku sering beli di sini. Cuma sayang, ada beberapa roti yang pernah aku coba dan mau cari lagi, ternyata sudah nggak ada. Semoga nanti ada lagi ya',
        ] as $quote) {
            Testimonial::firstOrCreate(['quote' => $quote]);
        }

        // Keterangan foto halaman Tentang (file gambar diunggah belakangan)
        foreach ([
            [null,    'Dari dapur kecil untuk Langkat'],
            ['dapur', 'Setiap pagi, adonan dibuat dengan hati'],
            ['tim',   'Tim kami adalah keluarga'],
        ] as $i => [$kind, $caption]) {
            Photo::firstOrCreate(
                ['placement' => 'tentang_galeri', 'caption' => $caption],
                ['kind' => $kind, 'sort_order' => $i + 1]
            );
        }

        // Garis waktu: baru fakta yang sudah ada di website. Tambah tonggak lain sendiri.
        TimelineEvent::updateOrCreate(['year' => 2010, 'title' => 'Trans Family Bakery berdiri'], [
            'description' => 'Berdiri 8 September 2010 di Langkat.',
            'sort_order' => 1,
        ]);
    }
}
