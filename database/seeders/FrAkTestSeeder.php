<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FrAk01Consent;
use App\Models\FrAk02Record;
use App\Models\FrAk03Feedback;
use App\Models\FrAk04Appeal;
use App\Models\FrAk05Report;

class FrAkTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "Creating FR.AK test data...\n";
        
        try {
            // Create sample FR.AK.01 data
            $consent = FrAk01Consent::create([
                'assesment_id' => 1,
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
            echo "✅ FR.AK.01 data created (ID: {$consent->id})\n";
            
            // Create sample FR.AK.02 data
            $record = FrAk02Record::create([
                'assesment_id' => 1,
                'unit_id' => 1,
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
            echo "✅ FR.AK.02 data created (ID: {$record->id})\n";
            
            // Create sample FR.AK.03 data
            $feedback = FrAk03Feedback::create([
                'assesment_id' => 1,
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
            echo "✅ FR.AK.03 data created (ID: {$feedback->id})\n";
            
            // Create sample FR.AK.04 data
            $appeal = FrAk04Appeal::create([
                'assesment_id' => 1,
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
            echo "✅ FR.AK.04 data created (ID: {$appeal->id})\n";
            
            // Create sample FR.AK.05 data
            $report = FrAk05Report::create([
                'assesment_id' => 1,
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
            echo "✅ FR.AK.05 data created (ID: {$report->id})\n";
            
            echo "🎉 All FR.AK test data created successfully!\n";
            
        } catch (\Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
}
