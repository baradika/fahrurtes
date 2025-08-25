<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FrAk01Consent;
use App\Models\FrAk02Record;
use App\Models\FrAk03Feedback;
use App\Models\FrAk04Appeal;
use App\Models\FrAk05Report;

class FrAkSimpleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Note: This seeder assumes that you have data in assesments, assesor, asesi tables
        // You need to create those data first before running this seeder
        
        echo "FR.AK Seeder: Please make sure you have data in assesments, assesor, asesi tables first.\n";
        echo "You can create test data manually or use the existing data.\n";
        
        // Check if required data exists
        $assesmentCount = \DB::table('assesments')->count();
        $asesorCount = \DB::table('assesor')->count();
        $asesiCount = \DB::table('asesi')->count();
        
        echo "Current data count:\n";
        echo "- Assesments: {$assesmentCount}\n";
        echo "- Assesor: {$asesorCount}\n";
        echo "- Asesi: {$asesiCount}\n";
        
        if ($assesmentCount == 0 || $asesorCount == 0 || $asesiCount == 0) {
            echo "ERROR: Required data not found. Please create test data first.\n";
            return;
        }
        
        // Get first available data
        $assesment = \DB::table('assesments')->first();
        $asesor = \DB::table('assesor')->first();
        $asesi = \DB::table('asesi')->first();
        $unit = \DB::table('units')->first();
        
        if (!$assesment || !$asesor || !$asesi) {
            echo "ERROR: Required data not found. Please create test data first.\n";
            return;
        }
        
        echo "Using data:\n";
        echo "- Assesment ID: {$assesment->id}\n";
        echo "- Assesor ID: {$asesor->id}\n";
        echo "- Asesi ID: {$asesi->id}\n";
        
        // Create sample FR.AK.01 data
        FrAk01Consent::firstOrCreate(
            ['assesment_id' => $assesment->id],
            [
                'assesor_id' => $asesor->id,
                'asesi_id' => $asesi->id,
                'skema_judul' => 'Skema Sertifikasi Teknisi Komputer',
                'skema_nomor' => 'SKM-001',
                'tuk' => 'TUK Komputer Jakarta',
                'nama_asesor' => $asesor->nama_lengkap,
                'nama_asesi' => $asesi->nama_lengkap,
                'bentuk_bukti_asesmen' => 'Observasi, Portofolio, Wawancara',
                'tanda_tangan_asesor' => 'signature_asesor_123',
                'tanda_tangan_asesi' => 'signature_asesi_123',
                'tanggal_persetujuan' => now(),
            ]
        );
        
        echo "✅ FR.AK.01 data created\n";
        
        // Create sample FR.AK.02 data (if unit exists)
        if ($unit) {
            FrAk02Record::firstOrCreate(
                ['assesment_id' => $assesment->id, 'unit_id' => $unit->id],
                [
                    'kode_unit' => $unit->kode_unit,
                    'judul_unit' => $unit->judul_unit,
                    'jenis_bukti' => 'observasi',
                    'rekomendasi' => 'kompeten',
                    'tindak_lanjut' => 'Lanjut ke unit berikutnya',
                    'komentar_asesor' => 'Asesi menunjukkan kompetensi yang baik',
                    'tanda_tangan_asesi' => 'signature_asesi_456',
                    'tanda_tangan_asesor' => 'signature_asesor_456',
                    'tanggal_asesmen' => now(),
                ]
            );
            echo "✅ FR.AK.02 data created\n";
        }
        
        // Create sample FR.AK.03 data
        FrAk03Feedback::firstOrCreate(
            ['assesment_id' => $assesment->id],
            [
                'asesi_id' => $asesi->id,
                'proses_asesmen_dijelaskan' => true,
                'dapat_menilai_diri' => true,
                'diskusi_dengan_asesor' => true,
                'kesempatan_demonstrasi' => true,
                'feedback_hasil' => true,
                'kerahasiaan' => true,
                'catatan_tambahan' => 'Proses asesmen berjalan dengan baik',
                'tanggal_feedback' => now(),
            ]
        );
        
        echo "✅ FR.AK.03 data created\n";
        
        // Create sample FR.AK.04 data
        FrAk04Appeal::firstOrCreate(
            ['assesment_id' => $assesment->id],
            [
                'asesi_id' => $asesi->id,
                'asesor_id' => $asesor->id,
                'nama_asesi' => $asesi->nama_lengkap,
                'nama_asesor' => $asesor->nama_lengkap,
                'tanggal_banding' => now(),
                'proses_banding_dijelaskan' => true,
                'diskusi_dengan_asesor' => true,
                'melibatkan_pihak_lain' => false,
                'alasan_banding' => 'Tidak setuju dengan hasil asesmen unit tertentu',
                'tanda_tangan_asesi' => 'signature_asesi_789',
            ]
        );
        
        echo "✅ FR.AK.04 data created\n";
        
        // Create sample FR.AK.05 data
        FrAk05Report::firstOrCreate(
            ['assesment_id' => $assesment->id],
            [
                'asesor_id' => $asesor->id,
                'daftar_asesi' => [$asesi->nama_lengkap],
                'rekomendasi' => 'Kompeten',
                'unit_kompetensi_bk' => [
                    ['kode' => 'UNIT-002', 'judul' => 'Unit Belum Kompeten']
                ],
                'aspek_positif' => 'Asesi memiliki pemahaman yang baik tentang konsep dasar',
                'aspek_negatif' => 'Perlu peningkatan dalam praktik langsung',
                'penolakan_hasil_asesmen' => false,
                'saran_perbaikan' => 'Latihan lebih banyak untuk unit yang belum kompeten',
                'tanda_tangan_asesor' => 'signature_asesor_999',
                'no_registrasi_asesor' => $asesor->no_registrasi,
                'tanggal_laporan' => now(),
            ]
        );
        
        echo "✅ FR.AK.05 data created\n";
        echo "🎉 All FR.AK test data created successfully!\n";
    }
}
