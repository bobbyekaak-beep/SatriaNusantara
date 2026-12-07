<?php

namespace Database\Seeders;

use App\Models\Soal;
use Illuminate\Database\Seeder;

/**
 * Soal bawaan KELAS 6: 30 soal (3 level x 5 kategori x 2 soal). Kelas 1-5 ada di SoalKelasSeeder.
 * Format baris: [level, kategori, pertanyaan, jawaban_benar, salah_1, salah_2, salah_3, penjelasan]
 */
class SoalSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            [1, 0, '*Baju bodo* adalah pakaian adat dari…', 'Sulawesi Selatan', 'Sumatera Barat', 'Bali', 'Papua', 'Baju bodo dipakai perempuan Bugis dan Makassar di Sulawesi Selatan.'],
            [1, 0, 'Kain *ulos* adalah tenunan khas suku…', 'Batak', 'Dayak', 'Sasak', 'Asmat', 'Ulos ditenun suku Batak di Sumatera Utara dan dipakai dalam acara adat.'],
            [1, 1, '*Honai* adalah rumah adat dari…', 'Papua', 'Aceh', 'Jawa Tengah', 'Kalimantan Barat', 'Honai berbentuk bulat beratap jerami dan hangat di pegunungan Papua.'],
            [1, 1, '*Rumah Gadang* beratap melengkung seperti tanduk kerbau. Rumah ini dari…', 'Sumatera Barat', 'Bali', 'Maluku', 'Sulawesi Utara', 'Atap Rumah Gadang disebut bagonjong, ciri khas rumah adat Minangkabau.'],
            [1, 2, 'Tari *Saman* berasal dari…', 'Aceh', 'Bali', 'Maluku', 'Jawa Barat', 'Dimainkan sambil duduk berbaris dengan gerakan tangan yang kompak.'],
            [1, 2, 'Tari *Kecak* dari *Bali* ditampilkan banyak penari yang menyerukan…', '“cak”', '“hep”', '“dum”', '“tek”', 'Seruan “cak” yang bersahutan menjadi musik pengiring tari Kecak.'],
            [1, 3, '*Angklung* terbuat dari…', 'Bambu', 'Besi', 'Kulit', 'Kaca', 'Angklung dari Jawa Barat dibunyikan dengan cara digoyangkan.'],
            [1, 3, '*Sasando* adalah alat musik petik dari…', 'Nusa Tenggara Timur', 'Aceh', 'Jawa Tengah', 'Sulawesi Utara', 'Sasando dari Pulau Rote memakai penyangga daun lontar yang melengkung.'],
            [1, 4, '*Rendang* berasal dari daerah…', 'Sumatera Barat', 'Bali', 'Papua', 'Kalimantan Timur', 'Rendang dimasak lama dengan santan dan rempah sehingga tahan lama.'],
            [1, 4, '*Papeda*, makanan khas Maluku dan Papua, dibuat dari…', 'Sagu', 'Beras', 'Gandum', 'Jagung', 'Sagu diolah menjadi bubur kental yang lengket bernama papeda.'],
            [2, 0, '*Batik* dibuat dengan menggambar kain memakai cairan panas bernama…', 'Malam (lilin cair)', 'Cat tembok', 'Arang', 'Getah karet', 'Batik khas Jawa digambar dengan malam, yaitu lilin cair yang panas.'],
            [2, 0, '*Tenun ikat* dibuat dengan mengikat … sebelum dicelup warna.', 'Benang', 'Kain jadi', 'Kayu', 'Daun', 'Benang diikat lalu dicelup, sehingga warnanya membentuk corak, seperti tenun dari Nusa Tenggara Timur.'],
            [2, 1, '*Rumah Betang* adalah rumah panjang suku Dayak di…', 'Kalimantan', 'Jawa Barat', 'Bali', 'Maluku', 'Rumah Betang dihuni banyak keluarga yang hidup rukun dalam satu rumah panjang.'],
            [2, 1, '*Tongkonan*, rumah adat suku Toraja, berasal dari…', 'Sulawesi Selatan', 'Sumatera Utara', 'Papua', 'Bali', 'Atap Tongkonan melengkung dan menjulang, ciri khas rumah adat Toraja.'],
            [2, 2, 'Tari *Lenso* dari Maluku dimainkan dengan membawa…', 'Sapu tangan', 'Piring', 'Topeng', 'Kipas', '“Lenso” berarti sapu tangan, yang dikibaskan mengikuti irama.'],
            [2, 2, 'Tari *Piring* berasal dari…', 'Sumatera Barat', 'Papua', 'Kalimantan', 'Nusa Tenggara', 'Penari bergerak lincah sambil membawa piring di telapak tangan.'],
            [2, 3, '*Gamelan* dari Jawa banyak terbuat dari logam, yaitu…', 'Perunggu', 'Emas murni', 'Kaca', 'Plastik', 'Gamelan dimainkan bersama-sama, kebanyakan dengan cara dipukul.'],
            [2, 3, '*Sape’* adalah alat musik petik dari suku…', 'Dayak', 'Batak', 'Sasak', 'Bugis', 'Sape’ dari Kalimantan memiliki dawai dan dimainkan dengan dipetik.'],
            [2, 4, '*Gudeg* khas Yogyakarta dimasak dari…', 'Nangka muda', 'Pepaya muda', 'Pisang muda', 'Kelapa muda', 'Nangka muda dimasak lama dengan santan dan gula kelapa hingga manis.'],
            [2, 4, '*Pempek* khas Palembang dibuat dari daging…', 'Ikan', 'Ayam', 'Sapi', 'Kambing', 'Pempek dari Sumatera Selatan dibuat dari ikan dan sagu, lalu dimakan dengan kuah cuko.'],
            [3, 0, 'Mengapa kain *tenun* dan *batik tulis* sering berharga mahal?', 'Dikerjakan tangan dan butuh waktu lama', 'Dibuat oleh mesin besar', 'Kainnya tidak bisa kusut', 'Hanya punya satu warna', 'Menenun dan membatik dengan tangan perlu ketelatenan, jadi satu kain bisa dikerjakan berhari-hari.'],
            [3, 0, 'Mengapa *pakaian adat* tiap daerah berbeda-beda?', 'Budaya, iklim, dan bahan alamnya berbeda', 'Hanya ada satu pabrik kain', 'Semua daerah dilarang meniru', 'Kain hanya dijual di satu pulau', 'Budaya, cuaca, dan bahan alam yang berbeda membuat corak pakaian tiap daerah unik.'],
            [3, 1, 'Mengapa banyak *rumah adat* dibangun berbentuk *panggung*?', 'Agar terhindar dari banjir, lembap, dan hewan liar', 'Agar rumah terlihat lebih pendek', 'Agar tidak perlu atap', 'Agar mudah dipindah memakai roda', 'Kolong rumah membuat lantai kering, sejuk, dan lebih aman.'],
            [3, 1, 'Mengapa *atap* rumah adat di daerah hujan deras dibuat *miring*?', 'Agar air hujan cepat mengalir turun', 'Agar rumah mudah dicat', 'Agar burung tidak hinggap', 'Agar rumah terlihat lebih tinggi', 'Atap miring menjaga rumah tetap kering karena air tidak menggenang.'],
            [3, 2, 'Mengapa Tari *Saman* butuh gerakan yang sangat *kompak*?', 'Penari harus saling menyesuaikan irama dan gerak', 'Agar penarinya cepat lelah', 'Karena tidak ada musik', 'Karena penari menari sendiri-sendiri', 'Gerakan serempak membuat Saman indah dan menunjukkan kerja sama.'],
            [3, 2, 'Apa manfaat belajar *tari daerah* bagi kita?', 'Ikut menjaga budaya agar tidak punah', 'Agar tari itu bisa dijual mahal', 'Agar hanya orang tertentu yang bisa menari', 'Agar tidak perlu belajar pelajaran lain', 'Dengan belajar dan menarikannya, budaya tetap hidup untuk generasi berikutnya.'],
            [3, 3, 'Mengapa *angklung* dimainkan banyak orang sekaligus?', 'Satu angklung hanya bernada satu, jadi lagu butuh banyak pemain', 'Karena angklung sangat berat', 'Karena angklung hanya bunyi saat hujan', 'Karena satu orang dilarang memainkannya', 'Tiap angklung menghasilkan satu nada, jadi pemain bergiliran membunyikannya.'],
            [3, 3, 'Mengapa alat musik *bambu* mudah ditemukan di Indonesia?', 'Bambu tumbuh subur di banyak daerah', 'Bambu hanya tumbuh di Bali', 'Bambu dibuat di pabrik', 'Bambu diimpor dari luar negeri', 'Bambu murah, ringan, dan tumbuh di banyak daerah, jadi cocok dibuat alat musik.'],
            [3, 4, 'Mengapa *rendang* tahan disimpan lama dan cocok dibawa merantau?', 'Dimasak lama sampai kuahnya mengering', 'Dimasak sebentar saja', 'Direndam air es', 'Dibekukan berbulan-bulan', 'Memasak lama dengan rempah mengeringkan kuah, sehingga rendang lebih awet.'],
            [3, 4, 'Mengapa banyak masakan nusantara memakai *rempah*?', 'Rempah tumbuh di negeri kita dan memberi rasa khas', 'Rempah dilarang dimakan', 'Rempah tidak punya rasa', 'Rempah hanya untuk hiasan', 'Rempah seperti kunyit, jahe, dan kencur membuat masakan nusantara kaya rasa.'],
        ];

        foreach ($daftar as $i => $b) {
            Soal::firstOrCreate(
                ["kelas" => 6, "level" => $b[0], "kategori" => $b[1], "pertanyaan" => $b[2]],
                Soal::susunOpsi($b[3], [$b[4], $b[5], $b[6]], $i) + ["penjelasan" => $b[7]]
            );
        }
    }
}
