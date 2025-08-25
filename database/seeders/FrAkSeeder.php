<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;
use App\Models\Schema;
use App\Models\Unit;
use App\Models\Assesment;
use App\Models\FrAk01Consent;
use App\Models\FrAk02Record;
use App\Models\FrAk03Feedback;
use App\Models\FrAk04Appeal;
use App\Models\FrAk05Report;

class FrAkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample data for testing FR.AK modules
        
        // Create jurusan
        $jurusan = Jurusan::firstOrCreate(
            ['kode_jurusan' => 'TKJ'],
            [
                'nama_jurusan' => 'Teknik Komputer dan Jaringan',
                'jenjang' => 'SMK',
                'deskripsi' => 'Jurusan Teknik Komputer dan Jaringan'
            ]
        );

        // Create schema
        $schema = Schema::firstOrCreate(
            ['nomor_skema' => 'SKM-001'],
            [
                'jurusan_id' => $jurusan->id,
                'judul_skema' => 'Skema Sertifikasi Teknisi Komputer',
                'tanggal_mulai' => now(),
                'tanggal_selesai' => now()->addMonths(6),
            ]
        );

        // Create unit
        $unit = Unit::firstOrCreate(
            ['schema_id' => $schema->id, 'unit_ke' => 1],
            [
                'kode_unit' => 'UNIT-001',
                'judul_unit' => 'Instalasi dan Konfigurasi Sistem Operasi',
            ]
        );

        // Create assesment (assuming you have admin and assesor data)
        // Note: You need to have admin and assesor data first
        $assesment = Assesment::create([
            'skema_id' => $schema->id,
            'admin_id' => 1, // Make sure this admin exists
            'assesor_id' => 1, // Make sure this assesor exists
            'asesi_id' => 1, // Make sure this asesi exists
            'tanggal_assessment' => now(),
            'status' => 'active',
            'tuk' => 'TUK Komputer Jakarta',
        ]);

        // Create sample FR.AK.01 data
        FrAk01Consent::create([
            'assesment_id' => $assesment->id,
            'assesor_id' => 1,
            'asesi_id' => 1,
            'skema_judul' => 'Skema Sertifikasi Teknisi Komputer',
            'skema_nomor' => 'SKM-001',
            'tuk' => 'TUK Komputer Jakarta',
            'nama_asesor' => 'John Doe',
            'nama_asesi' => 'Jane Smith',
            'bentuk_bukti_asesmen' => 'Observasi, Portofolio, Wawancara',
            'tanda_tangan_asesor' => 'signature_asesor_123',
            'tanda_tangan_asesi' => 'signature_asesi_123',
            'tanggal_persetujuan' => now(),
        ]);

        // Create sample FR.AK.02 data
        FrAk02Record::create([
            'assesment_id' => $assesment->id,
            'unit_id' => $unit->id,
            'kode_unit' => 'UNIT-001',
            'judul_unit' => 'Instalasi dan Konfigurasi Sistem Operasi',
            'jenis_bukti' => 'observasi',
            'rekomendasi' => 'kompeten',
            'tindak_lanjut' => 'Lanjut ke unit berikutnya',
            'komentar_asesor' => 'Asesi menunjukkan kompetensi yang baik',
            'tanda_tangan_asesi' => 'signature_asesi_456',
            'tanda_tangan_asesor' => 'signature_asesor_456',
            'tanggal_asesmen' => now(),
        ]);

        // Create sample FR.AK.03 data
        FrAk03Feedback::create([
            'assesment_id' => $assesment->id,
            'asesi_id' => 1,
            'proses_asesmen_dijelaskan' => true,
            'dapat_menilai_diri' => true,
            'diskusi_dengan_asesor' => true,
            'kesempatan_demonstrasi' => true,
            'feedback_hasil' => true,
            'kerahasiaan' => true,
            'catatan_tambahan' => 'Proses asesmen berjalan dengan baik',
            'tanggal_feedback' => now(),
        ]);

        // Create sample FR.AK.04 data
        FrAk04Appeal::create([
            'assesment_id' => $assesment->id,
            'asesi_id' => 1,
            'asesor_id' => 1,
            'nama_asesi' => 'Jane Smith',
            'nama_asesor' => 'John Doe',
            'tanggal_banding' => now(),
            'proses_banding_dijelaskan' => true,
            'diskusi_dengan_asesor' => true,
            'melibatkan_pihak_lain' => false,
            'alasan_banding' => 'Tidak setuju dengan hasil asesmen unit tertentu',
            'tanda_tangan_asesi' => 'signature_asesi_789',
        ]);

        // Create sample FR.AK.05 data
        FrAk05Report::create([
            'assesment_id' => $assesment->id,
            'asesor_id' => 1,
            'daftar_asesi' => ['Jane Smith'],
            'rekomendasi' => 'Kompeten',
            'unit_kompetensi_bk' => [
                ['kode' => 'UNIT-002', 'judul' => 'Unit Belum Kompeten']
            ],
            'aspek_positif' => 'Asesi memiliki pemahaman yang baik tentang konsep dasar',
            'aspek_negatif' => 'Perlu peningkatan dalam praktik langsung',
            'penolakan_hasil_asesmen' => false,
            'saran_perbaikan' => 'Latihan lebih banyak untuk unit yang belum kompeten',
            'tanda_tangan_asesor' => 'signature_asesor_999',
            'no_registrasi_asesor' => 'REG-001',
            'tanggal_laporan' => now(),
        ]);
    }
}
