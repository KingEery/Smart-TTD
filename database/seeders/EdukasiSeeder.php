<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Edukasi;
use App\Models\User;

class EdukasiSeeder extends Seeder
{
    /**
     * Seed materi edukasi dari buku panduan SMART-TTD / Smart TTD.
     */
    public function run(): void
    {
        $admin = User::where('role', 'petugas')->first();
        $adminId = $admin ? $admin->id : null;

        $materis = [
            [
                'judul' => 'Mengenal Anemia & Fungsi Hemoglobin',
                'slug' => 'mengenal-anemia-dan-fungsi-hemoglobin',
                'kategori' => 'pengenalan',
                'icon' => 'droplet',
                'urutan' => 1,
                'ringkasan' => 'Pahami apa itu anemia, peran vital hemoglobin dalam membawa oksigen ke seluruh tubuh, serta mengapa anemia bukan sekadar penyakit tunggal.',
                'isi' => '### Apa itu Anemia?
**Anemia** adalah suatu keadaan ketika kadar hemoglobin (Hb) di dalam sel darah merah lebih rendah daripada batas normal yang ditentukan oleh standar kesehatan.

### Mengenal Hemoglobin
**Hemoglobin** adalah protein kaya zat besi di dalam sel darah merah yang memiliki fungsi vital:
* Mengikat oksigen dari paru-paru.
* Mengedarkan dan menyalurkan oksigen ke seluruh organ tubuh (otak, jantung, otot, dan jaringan).

### Apa yang Terjadi saat Hemoglobin Rendah?
Ketika kadar hemoglobin menurun drastis:
1. Suplai oksigen ke otak dan jaringan otot berkurang.
2. Tubuh cepat merasa **lelah, letih, lunglai, dan mengantuk**.
3. Konsentrasi belajar menurun dan daya tahan tubuh melemah.

> **Pesan Penting:**
> Anemia **bukan satu penyakit tunggal**. Penyebabnya beragam (kekurangan zat besi, kehilangan darah, infeksi, hingga kelainan genetik). Oleh karena itu, pemeriksaan kadar hemoglobin di fasilitas kesehatan sangat dianjurkan bila terdapat keluhan.

*Kenali gejalanya, cegah risikonya, dan periksa bila perlu.*',
                'is_published' => true,
                'created_by' => $adminId,
            ],
            [
                'judul' => 'Kenali Penyebab, Gejala (5L), & Risiko Remaja Putri',
                'slug' => 'penyebab-gejala-dan-risiko-remaja-putri',
                'kategori' => 'gejala_risiko',
                'icon' => 'alert-triangle',
                'urutan' => 2,
                'ringkasan' => 'Ketahui 6 penyebab utama anemia, kenali 8 tanda gejala klinis yang sering muncul, dan pahami mengapa remaja putri berisiko tinggi.',
                'isi' => '### 6 Penyebab Anemia yang Mungkin Terjadi
1. **Kekurangan Zat Besi:** Pola makan yang kurang asupan makanan tinggi zat besi (penyebab paling umum).
2. **Kehilangan Darah:** Kehilangan darah berulang setiap bulan saat menstruasi.
3. **Kekurangan Mikronutrien Lain:** Kurang asupan vitamin B12, asam folat, atau protein hewani.
4. **Gangguan Penyerapan:** Penyerapan usus terganggu akibat konsumsi zat penghambat (misal tanin pada teh/kopi).
5. **Infeksi atau Penyakit Kronis:** Penyakit infeksi berulang seperti malaria atau cacingan.
6. **Kelainan Darah Genetik:** Kondisi bawaan seperti Thalassemia yang memerlukan penanganan khusus dokter.

---

### 8 Tanda dan Gejala Anemia
* **Mudah Lelah atau Lemas (5L):** Lemah, Letih, Lesu, Lelah, dan Lalai dalam aktivitas sehari-hari.
* **Pucat:** Wajah, kelopak mata bagian dalam, bibir, telapak tangan, dan kuku tampak memucat.
* **Pusing atau Sakit Kepala:** Sering berkunang-kunang terutama saat tiba-tiba berdiri.
* **Sulit Berkonsentrasi:** Sulit menyerap pelajaran di sekolah dan mudah mengantuk di kelas.
* **Jantung Berdebar-debar:** Jantung memompa lebih keras untuk mengimbangi kekurangan oksigen.
* **Napas Pendek:** Cepat ngos-ngosan saat melakukan aktivitas fisik ringan.
* **Tangan & Kaki Dingin:** Sirkulasi darah tepi berkurang karena tubuh mengutamakan organ vital.
* **Daya Tahan & Kemampuan Fisik Menurun:** Prestasi belajar dan performa olahraga menurun.

---

### Mengapa Remaja Putri Sangat Berisiko?
* **Pertumbuhan Sangat Pesat (*Growth Spurt*):** Tubuh memerlukan zat besi dalam jumlah ganda untuk pembentukan jaringan dan sel darah baru.
* **Siklus Menstruasi Rutin:** Kehilangan darah sekitar 30–80 ml setiap siklus menstruasi bulanan.
* **Pola Makan Kurang Beragam:** Jarang mengonsumsi lauk hewani kaya zat besi.
* **Diet Ketat yang Salah:** Sering melewatkan sarapan atau membatasi makan berlebihan demi berat badan.
* **Minum Teh/Kopi Bersamaan dengan Makan:** Tanin dan kafein menghalangi penyerapan zat besi dari makanan.
* **Tidak Rutin Minum TTD:** Belum disiplin meminum 1 tablet TTD setiap minggunya.',
                'is_published' => true,
                'created_by' => $adminId,
            ],
            [
                'judul' => '5 Langkah Cegah Anemia Setiap Hari',
                'slug' => '5-langkah-cegah-anemia-setiap-hari',
                'kategori' => 'pencegahan',
                'icon' => 'shield-check',
                'urutan' => 3,
                'ringkasan' => 'Panduan praktis pencegahan anemia: pedoman Isi Piringku, sumber zat besi hewani & nabati, fungsi vitamin C, serta jeda teh/kopi.',
                'isi' => '### 1. Makan Beragam & Bergizi Seimbang
Penuhi kebutuhan gizi harian dengan prinsip **Isi Piringku**:
* 1/3 bagian piring untuk makanan pokok (nasi, jagung, ubi, kentang).
* 1/3 bagian piring untuk sayur-sayuran segar.
* 1/6 bagian piring untuk lauk-pauk sumber protein.
* 1/6 bagian piring untuk buah-buahan segar.

### 2. Pilih Makanan Sumber Zat Besi
* **Zat Besi Heme (Sumber Hewani):** Hati sapi/ayam, daging merah, ayam, ikan, dan telur. Zat besi hewani memiliki daya serap tinggi (**20–30%**) oleh tubuh manusia.
* **Zat Besi Non-Heme (Sumber Nabati):** Bayam, daun kelor, kacang-kacangan, tempe, dan tahu (daya serap **1–10%**).

### 3. Padukan dengan Makanan Kaya Vitamin C
Vitamin C berperan mereduksi zat besi nabati menjadi bentuk yang sangat mudah diserap usus:
* Jambu biji merah (kandungan vitamin C tertinggi).
* Jeruk, pepaya, mangga, stroberi, dan tomat segar.

### 4. Beri Jeda Minum Teh & Kopi
* Jangan minum teh, kopi, atau susu bersamaan dengan waktu makan besar atau saat minum TTD.
* Beri jeda waktu minimal **1 hingga 2 jam** setelah makan sebelum menikmati teh atau kopi, agar senyawa tanin tidak mengikat zat besi.

### 5. Jaga Pola Hidup Sehat
* Makan secara teratur 3 kali sehari (jangan lewatkan sarapan pagi).
* Istirahat dan tidur cukup 7–8 jam setiap malam.
* Lakukan aktivitas fisik ringan hingga sedang 30 menit per hari.
* Rutin minum Tablet Tambah Darah (TTD) sesuai anjuran tenaga kesehatan.',
                'is_published' => true,
                'created_by' => $adminId,
            ],
            [
                'judul' => 'Panduan Minum Tablet Tambah Darah (TTD) yang Tepat',
                'slug' => 'panduan-minum-ttd-yang-tepat',
                'kategori' => 'aturan_minum',
                'icon' => 'pill',
                'urutan' => 4,
                'ringkasan' => 'Aturan minum 1 tablet seminggu, mengatasi keluhan mual & tinja gelap, serta mengenali tanda bahaya yang memerlukan bantuan medis.',
                'isi' => '### Apa itu Tablet Tambah Darah (TTD)?
TTD adalah suplemen pencegahan anemia yang mengandung **60 mg besi elemental** dan **0,4 mg (400 mikrogram) asam folat**. TTD dirancang khusus untuk memenuhi kebutuhan zat besi remaja putri, **namun bukan sebagai pengganti makanan bergizi**.

---

### 8 Rutinitas Mingguan Minum TTD
1. **1 Tablet Setiap Minggu:** Diminum sepanjang tahun secara rutin sesuai jadwal sekolah atau puskesmas.
2. **Pilih Hari yang Sama:** Tentukan satu hari tetap dalam seminggu (misal: setiap hari Sabtu atau malam Minggu).
3. **Minum Bersama Air Putih:** Selalu gunakan air putih bersih (minimal 1 gelas penuh).
4. **Minum Setelah Makan:** Untuk mencegah rasa tidak nyaman pada lambung, minum TTD setelah makan malam atau camilan.
5. **Dampingi Vitamin C:** Jus jeruk atau buah segar membantu melipatgandakan penyerapan zat besi.
6. **Hindari Teh, Kopi, & Susu:** Jangan minum TTD bersama teh, kopi, atau susu karena menghambat penyerapan.
7. **Jika Terlewat, Jangan Gandakan Dosis:** Segera minum 1 tablet di hari berikutnya begitu Anda ingat.
8. **Simpan di Tempat yang Aman:** Simpan tablet di tempat kering, sejuk, dan terlindung dari sinar matahari langsung.

---

### Efek Samping Ringan yang Wajar & Solusinya
Setelah meminum TTD, beberapa remaja mungkin mengalami:
* Rasa mual ringan atau rasa tidak nyaman di perut.
* Sulit buang air besar (sembelit).
* **Warna tinja (feses) menjadi lebih gelap atau hitam.**

> **PENTING DIKETAHUI:**
> Tinja yang berwarna hitam adalah **hal yang sangat wajar dan tidak berbahaya**! Ini adalah sisa zat besi yang tidak diserap oleh tubuh dan dikeluarkan secara alami melalui saluran pencernaan.

**Tips agar tetap nyaman:**
* Minum air putih yang cukup sepanjang hari.
* Perbanyak konsumsi makanan berserat (sayur-mayur dan buah-buahan).
* Minum TTD malam hari sebelum tidur agar rasa mual tidak terasa saat tidur.

---

### ⚠️ Segera Cari Bantuan Medis Jika Mengalami:
Jika setelah minum TTD timbul gejala alergi atau reaksi berat berikut, segera periksakan diri ke puskesmas/klinik:
* Sesak napas atau mengi.
* Pembengkakan pada wajah, bibir, lidah, atau tenggorokan.
* Ruam kulit gatal yang hebat di seluruh tubuh.
* Muntah-muntah hebat terus-menerus.
* Nyeri perut hebat yang tidak kunjung reda.',
                'is_published' => true,
                'created_by' => $adminId,
            ],
            [
                'judul' => 'Mitos atau Fakta? 6 Hal Penting Seputar Anemia & TTD',
                'slug' => 'mitos-atau-fakta-seputar-anemia-dan-ttd',
                'kategori' => 'mitos_fakta',
                'icon' => 'help-circle',
                'urutan' => 5,
                'ringkasan' => 'Uji pemahaman Anda mengenai mitos dan fakta seputar konsumsi TTD, perubahan warna tinja, efek samping, dan faktor pemicu anemia.',
                'isi' => '### 1. "Anemia hanya terjadi pada orang yang terlihat pucat."
**STATUS: MITOS ❌**  
**Penjelasan:** Anemia tahap awal atau sedang sering kali tidak menunjukkan wajah yang pucat kasat mata. Seseorang bisa tampak bersemangat dari luar namun kadar hemoglobinnya di bawah batas normal. Pemeriksaan darah laboratorium adalah cara paling akurat untuk memastikannya.

---

### 2. "TTD hanya perlu diminum ketika badan terasa lemas."
**STATUS: MITOS ❌**  
**Penjelasan:** TTD adalah suplemen pencegahan rutin mingguan untuk membangun cadangan zat besi tubuh. Mengonsumsi TTD hanya saat lemas tidak akan efektif mencukupi kebutuhan sel darah merah jangka panjang.

---

### 3. "Minum teh bersamaan dengan TTD tidak memengaruhi penyerapan."
**STATUS: MITOS ❌**  
**Penjelasan:** Daun teh mengandung senyawa kimia alami bernama **tanin** dan senyawa fitat yang mengikat zat besi di dalam lambung, sehingga zat besi tidak dapat diserap dan terbuang sia-sia.

---

### 4. "Tinja dapat menjadi lebih gelap setelah minum TTD."
**STATUS: FAKTA ✅**  
**Penjelasan:** Zat besi yang tidak diserap oleh dinding usus akan bereaksi secara alami dan diekskresikan melalui feses, mengubah warnanya menjadi kehitaman. Reaksi ini normal dan menandakan tubuh membuang kelebihan zat besi dengan aman.

---

### 5. "Makan bergizi tetap diperlukan meskipun sudah minum TTD."
**STATUS: FAKTA ✅**  
**Penjelasan:** TTD hanya menyediakan zat besi dan asam folat. Tubuh remaja putri tetap memerlukan makronutrien (karbohidrat, protein, lemak sehat) serta vitamin lainnya dari makanan sehari-hari untuk pertumbuhan optimal.

---

### 6. "Semua anemia pasti disebabkan oleh kekurangan zat besi."
**STATUS: MITOS ❌**  
**Penjelasan:** Meskipun anemia defisiensi besi adalah kasus terbanyak, ada jenis anemia lain seperti Thalassemia (kelainan genetik produksi hemoglobin), anemia akibat perdarahan kronis, atau anemia defisiensi vitamin B12/asam folat.

---

### Sumber Rujukan Resmi:
* **WHO (2025):** Guidelines on Anemia Control & Prevention.
* **Kementerian Kesehatan RI (2016, 2020, 2023):** Pedoman Pencegahan dan Penanggulangan Anemia pada Remaja Putri dan WUS.
* **WHO (2016):** Guideline: Daily Iron and Folic Acid Supplementation in Menstruating Women.',
                'is_published' => true,
                'created_by' => $adminId,
            ]
        ];

        foreach ($materis as $materi) {
            Edukasi::updateOrCreate(
                ['slug' => $materi['slug']],
                $materi
            );
        }
    }
}
