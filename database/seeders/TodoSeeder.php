<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Todo::query()->delete();

        $todos = [
            ['title' => 'Merapikan meja kerja', 'description' => 'Pisahkan dokumen penting dan buang kertas yang sudah tidak dipakai lagi.'],
            ['title' => 'Membalas email dosen', 'description' => 'Kirim jawaban terkait revisi tugas akhir sebelum pukul lima sore.'],
            ['title' => 'Menyusun jadwal belajar', 'description' => 'Buat pembagian waktu untuk pemrograman, basis data, dan komputasi awan.'],
            ['title' => 'Membeli kebutuhan bulanan', 'description' => 'Catat sabun, pasta gigi, deterjen, dan kebutuhan dapur yang mulai habis.'],
            ['title' => 'Memesan tiket perjalanan', 'description' => 'Bandingkan harga tiket dan pilih jadwal paling nyaman untuk akhir pekan.'],
            ['title' => 'Olahraga pagi', 'description' => 'Lakukan jalan cepat selama tiga puluh menit agar badan lebih segar.'],
            ['title' => 'Menyelesaikan laporan praktikum', 'description' => 'Lengkapi analisis hasil percobaan dan unggah file PDF ke portal kampus.'],
            ['title' => 'Membersihkan folder unduhan', 'description' => 'Pindahkan file penting ke folder arsip dan hapus file ganda.'],
            ['title' => 'Belajar query SQL lanjutan', 'description' => 'Fokus pada join, subquery, indexing, dan optimasi query sederhana.'],
            ['title' => 'Menyiapkan presentasi kelompok', 'description' => 'Perbarui slide, rapikan poin pembahasan, dan latihan pembagian materi.'],
            ['title' => 'Mencuci pakaian', 'description' => 'Pisahkan pakaian terang dan gelap sebelum dicuci.'],
            ['title' => 'Mengecek tagihan internet', 'description' => 'Pastikan pembayaran bulan ini tidak melewati tanggal jatuh tempo.'],
            ['title' => 'Menyiram tanaman', 'description' => 'Siram tanaman depan rumah pada pagi atau sore hari.'],
            ['title' => 'Merapikan catatan kuliah', 'description' => 'Satukan catatan yang tercecer dan tandai materi yang perlu diulang.'],
            ['title' => 'Mengunggah tugas ke LMS', 'description' => 'Periksa kembali format file dan nama dokumen sebelum dikumpulkan.'],
            ['title' => 'Belajar Laravel pagination', 'description' => 'Pelajari cara menampilkan data bertahap dengan navigasi halaman yang rapi.'],
            ['title' => 'Membuat desain kartu statistik', 'description' => 'Gunakan warna yang konsisten agar data ringkasan mudah dipahami.'],
            ['title' => 'Mencatat pengeluaran harian', 'description' => 'Masukkan biaya makan, transportasi, dan belanja kecil hari ini.'],
            ['title' => 'Mengatur backup file penting', 'description' => 'Simpan dokumen akademik ke cloud storage dan hard disk eksternal.'],
            ['title' => 'Membaca dokumentasi API', 'description' => 'Cari endpoint yang dibutuhkan untuk integrasi aplikasi tugas.'],
            ['title' => 'Merapikan kabel meja komputer', 'description' => 'Gunakan cable tie agar meja terlihat lebih bersih dan nyaman.'],
            ['title' => 'Menyiapkan bahan rapat', 'description' => 'Susun agenda, catatan progres, dan daftar pertanyaan untuk diskusi.'],
            ['title' => 'Mencadangkan foto dari ponsel', 'description' => 'Pindahkan foto penting ke laptop agar memori ponsel lebih lega.'],
            ['title' => 'Belajar membuat validasi form', 'description' => 'Coba validasi input wajib, panjang karakter, dan pesan kesalahan.'],
            ['title' => 'Mengisi ulang saldo e-wallet', 'description' => 'Pastikan saldo cukup untuk transportasi dan kebutuhan harian.'],
            ['title' => 'Membersihkan cache browser', 'description' => 'Hapus cache lama untuk memastikan perubahan tampilan tampil benar.'],
            ['title' => 'Melanjutkan revisi antarmuka', 'description' => 'Perbaiki jarak elemen, warna tombol, dan konsistensi ukuran teks.'],
            ['title' => 'Menyusun daftar belanja mingguan', 'description' => 'Catat bahan makanan untuk tujuh hari agar belanja lebih efisien.'],
            ['title' => 'Mengecek jadwal konsultasi', 'description' => 'Pastikan waktu bertemu pembimbing tidak bentrok dengan kelas lain.'],
            ['title' => 'Belajar penggunaan Git', 'description' => 'Ulangi dasar commit, branch, merge, dan cara membaca riwayat perubahan.'],
            ['title' => 'Membaca artikel keamanan web', 'description' => 'Pelajari dasar XSS, CSRF, dan sanitasi input pengguna.'],
            ['title' => 'Menonton ulang materi video', 'description' => 'Fokus pada bagian yang menjelaskan konsep routing dan controller.'],
            ['title' => 'Merapikan bookmark browser', 'description' => 'Kelompokkan tautan kuliah, kerja, dan referensi pengembangan aplikasi.'],
            ['title' => 'Menjadwalkan istirahat teratur', 'description' => 'Gunakan teknik pomodoro agar tetap fokus tanpa terlalu lelah.'],
            ['title' => 'Mengecek pembaruan dependensi', 'description' => 'Pastikan library yang digunakan masih aman dan kompatibel.'],
            ['title' => 'Membuat daftar target mingguan', 'description' => 'Tuliskan tiga target utama agar progres lebih terarah.'],
            ['title' => 'Menguji fitur ubah status', 'description' => 'Pastikan tombol perubahan status bekerja baik di desktop dan mobile.'],
            ['title' => 'Merapikan halaman formulir', 'description' => 'Perbaiki label, placeholder, dan pesan error agar lebih jelas.'],
            ['title' => 'Mengulas hasil pekerjaan hari ini', 'description' => 'Catat yang sudah selesai dan yang perlu dilanjutkan besok.'],
            ['title' => 'Menyiapkan agenda esok hari', 'description' => 'Susun prioritas agar pagi hari bisa langsung mulai bekerja.'],
        ];

        foreach ($todos as $index => $todo) {
            Todo::create([
                ...$todo,
                'status' => $index % 3 === 0 || $index % 5 === 0 ? 'completed' : 'pending',
            ]);
        }
    }
}
