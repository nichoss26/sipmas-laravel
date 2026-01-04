<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengaduanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        $pengaduan = [
            // Pengaduan dari user biasa (role: user)
            [
                'user_id' => 2, // ID user biasa
                'judul' => 'Jalan Rusak di Jl. Merdeka',
                'deskripsi' => 'Terdapat lubang besar di Jl. Merdeka depan pasar, sangat membahayakan pengendara terutama pada malam hari.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Jl. Merdeka No. 123, Depan Pasar Tradisional',
                'gambar' => null,
                'status' => 'selesai',
                'tanggapan' => 'Jalan telah diperbaiki pada tanggal 15 Desember 2023. Terima kasih atas laporannya.',
                'ditanggapi_pada' => Carbon::now()->subDays(10),
                'institution_id' => 1,
                'admin_id' => 1, // ID admin
                'created_at' => Carbon::now()->subDays(20),
                'updated_at' => Carbon::now()->subDays(10)
            ],
            [
                'user_id' => 2,
                'judul' => 'Sampah Menumpuk di RT 05',
                'deskripsi' => 'Sampah rumah tangga menumpuk selama 3 hari tidak diangkut di area RT 05 RW 03.',
                'kategori' => 'lingkungan',
                'lokasi' => 'RT 05 RW 03, Kelurahan Sukajadi',
                'gambar' => null,
                'status' => 'diproses',
                'tanggapan' => 'Petugas kebersihan telah diinformasikan dan akan segera melakukan pengangkutan.',
                'ditanggapi_pada' => Carbon::now()->subDays(2),
                'admin_id' => 1,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(2)
            ],
            [
                'user_id' => 3, // User biasa lainnya
                'judul' => 'Lampu Jalan Mati di Perumahan Griya Asri',
                'deskripsi' => 'Lampu jalan di sepanjang Jl. Anggrek Perumahan Griya Asri mati total sejak seminggu yang lalu.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Jl. Anggrek, Perumahan Griya Asri Blok B',
                'gambar' => null,
                'status' => 'menunggu',
                'tanggapan' => null,
                'ditanggapi_pada' => null,
                'institution_id' => 1,
                'admin_id' => null,
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1)
            ],
            [
                'user_id' => 2,
                'judul' => 'Poskamling Rusak',
                'deskripsi' => 'Pos keamanan lingkungan di RT 02 mengalami kerusakan atap dan perlu perbaikan.',
                'kategori' => 'keamanan',
                'lokasi' => 'RT 02 RW 01, dekat Mushola Al-Ikhlas',
                'gambar' => null,
                'status' => 'ditolak',
                'tanggapan' => 'Poskamling tersebut sudah dalam rencana renovasi oleh pengurus RT. Tidak perlu dilaporkan melalui sistem ini.',
                'ditanggapi_pada' => Carbon::now()->subDays(15),
                'admin_id' => 1,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subDays(20),
                'updated_at' => Carbon::now()->subDays(15)
            ],
            [
                'user_id' => 3,
                'judul' => 'Banjir di Perumahan Taman Sari',
                'deskripsi' => 'Genangan air setinggi 30 cm terjadi setelah hujan deras di Perumahan Taman Sari Blok C.',
                'kategori' => 'lingkungan',
                'lokasi' => 'Perumahan Taman Sari, Blok C No. 15-20',
                'gambar' => null,
                'status' => 'diproses',
                'tanggapan' => 'Tim drainase telah dikirim untuk memeriksa saluran air yang tersumbat.',
                'ditanggapi_pada' => Carbon::now()->subDays(3),
                'admin_id' => 1,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(3)
            ],
            [
                'user_id' => 4,
                'judul' => 'Fasilitas Kesehatan Rusak',
                'deskripsi' => 'Tempat tidur dan peralatan medis di Puskesmas Kelurahan Menteng dalam kondisi rusak.',
                'kategori' => 'kesehatan',
                'lokasi' => 'Puskesmas Kelurahan Menteng, Jl. Kesehatan No. 45',
                'gambar' => null,
                'status' => 'menunggu',
                'tanggapan' => null,
                'institution_id' => 1,
                'ditanggapi_pada' => null,
                'admin_id' => null,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2)
            ],
            [
                'user_id' => 2,
                'judul' => 'Penerangan Jalan Umum Tidak Berfungsi',
                'deskripsi' => 'Lampu PJU di sepanjang Jl. Sudirman dari perempatan sampai bundaran tidak menyala.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Jl. Sudirman, dari Perempatan Bank sampai Bundaran Hotel',
                'gambar' => null,
                'status' => 'selesai',
                'tanggapan' => 'PJU telah diperbaiki dan berfungsi normal sejak 5 Januari 2024.',
                'ditanggapi_pada' => Carbon::now()->subDays(25),
                'admin_id' => 1,
                'created_at' => Carbon::now()->subDays(40),
                'institution_id' => 1,
                'updated_at' => Carbon::now()->subDays(25)
            ],
            [
                'user_id' => 3,
                'judul' => 'Aktivitas Mencurigakan di Malam Hari',
                'deskripsi' => 'Setiap malam ada kelompok pemuda yang berkumpul dan membuat keributan di lapangan basket.',
                'kategori' => 'keamanan',
                'lokasi' => 'Lapangan Basket RW 08, dekat SMP Negeri 2',
                'gambar' => null,
                'status' => 'diproses',
                'tanggapan' => 'Petugas keamanan akan meningkatkan patroli di area tersebut.',
                'ditanggapi_pada' => Carbon::now()->subDays(1),
                'admin_id' => 1,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subDays(4),
                'updated_at' => Carbon::now()->subDays(1)
            ],
            [
                'user_id' => 4,
                'judul' => 'Tempat Sampah Umum Penuh',
                'deskripsi' => 'Tempat sampah di taman kota sudah penuh dan mengeluarkan bau tidak sedap.',
                'kategori' => 'lingkungan',
                'lokasi' => 'Taman Kota, Jl. Pemuda No. 12',
                'gambar' => null,
                'status' => 'selesai',
                'institution_id' => 1,
                'tanggapan' => 'Tempat sampah telah dikosongkan dan dibersihkan. Jadwal pengangkutan akan diperbaiki.',
                'ditanggapi_pada' => Carbon::now()->subDays(5),
                'admin_id' => 1,
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(5)
            ],
            [
                'user_id' => 2,
                'judul' => 'Trotoar Rusak Parah',
                'deskripsi' => 'Trotoar di depan mall mengalami kerusakan dan membahayakan pejalan kaki.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Jl. Mall Raya, depan Mall Metropolitan',
                'gambar' => null,
                'status' => 'ditolak',
                'institution_id' => 1,
                'tanggapan' => 'Kerusakan trotoar menjadi tanggung jawab pengelola mall, bukan pemerintah daerah.',
                'ditanggapi_pada' => Carbon::now()->subDays(8),
                'admin_id' => 1,
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(8)
            ],
            [
                'user_id' => 3,
                'judul' => 'Kebisingan dari Tempat Karaoke',
                'deskripsi' => 'Tempat karaoke di samping rumah beroperasi hingga larut malam dengan suara sangat keras.',
                'kategori' => 'lainnya',
                'lokasi' => 'Jl. Hiburan No. 78, sebelah komplek perumahan',
                'gambar' => null,
                'status' => 'menunggu',
                'tanggapan' => null,
                'ditanggapi_pada' => null,
                'admin_id' => null,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subHours(6),
                'updated_at' => Carbon::now()->subHours(6)
            ],
            [
                'user_id' => 4,
                'judul' => 'Air Bersih Tidak Mengalir',
                'deskripsi' => 'Sejak 2 hari yang lalu, air bersih dari PDAM tidak mengalir ke rumah-rumah di RT 03.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'RT 03 RW 05, Kelurahan Cempaka Putih',
                'gambar' => null,
                'status' => 'diproses',
                'tanggapan' => 'Tim teknis PDAM sedang memperbaiki pipa utama yang mengalami kebocoran.',
                'ditanggapi_pada' => Carbon::now()->subDays(1),
                'admin_id' => 1,
                'institution_id' => 1,
                'created_at' => Carbon::now()->subDays(3),
                'updated_at' => Carbon::now()->subDays(1)
            ]
        ];

        // Insert data ke database
        DB::table('pengaduan')->insert($pengaduan);

        $this->command->info('Seeder pengaduan berhasil dibuat!');
        $this->command->info('Total: ' . count($pengaduan) . ' pengaduan');
        
        // Tampilkan statistik
        $stats = [
            'menunggu' => collect($pengaduan)->where('status', 'menunggu')->count(),
            'diproses' => collect($pengaduan)->where('status', 'diproses')->count(),
            'selesai' => collect($pengaduan)->where('status', 'selesai')->count(),
            'ditolak' => collect($pengaduan)->where('status', 'ditolak')->count(),
        ];
        
        $this->command->info('Statistik: ' . json_encode($stats));
    }
}