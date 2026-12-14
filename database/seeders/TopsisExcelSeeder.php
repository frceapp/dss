<?php

namespace Database\Seeders;

use App\Models\DssAlternative;
use App\Models\DssCriterion;
use App\Models\DssEvaluation;
use App\Models\DssScoreRule;
use App\Models\DssStudy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopsisExcelSeeder extends Seeder
{
    public function run(): void
    {
        self::seedDefaultStudy(false);
    }

    /**
     * Seed data awal Cloud Server (sesuai Excel) dan data dummy studi kasus kedua.
     */
    public static function seedDefaultStudy(bool $forceReset = false): DssStudy
    {
        return DB::transaction(function () use ($forceReset): DssStudy {
            $existing = DssStudy::where('code', 'CLOUD-TOPSIS')->first();

            if ($existing && ! $forceReset) {
                if (! DssStudy::where('code', 'LAPTOP-DEV')->exists()) {
                    self::seedLaptopDummyStudy();
                }

                return $existing;
            }

            if ($forceReset) {
                DssStudy::whereIn('code', ['CLOUD-TOPSIS', 'LAPTOP-DEV'])->delete();
            }

            DssStudy::query()->update(['is_active' => false]);

            $study = DssStudy::create([
                'code' => 'CLOUD-TOPSIS',
                'title' => 'Pemilihan Penyedia Layanan Cloud Server Infrastructure',
                'subject_label' => 'Penyedia Layanan Cloud Server',
                'author_note' => 'Alim Pradana · NIM 241210009 · Kelas 22D26',
                'description' => 'Sistem Pendukung Keputusan metode TOPSIS untuk mengevaluasi penyedia layanan Cloud VPS berdasarkan biaya sewa, kapasitas vCPU/RAM, jaminan SLA uptime, latensi ping, penyimpanan NVMe, dan kecepatan respon tiket gangguan.',
                'is_active' => true,
            ]);

            $criteriaSpec = [
                [
                    'code' => 'C1',
                    'name' => 'Biaya Sewa Bulanan',
                    'attr_kind' => 'cost',
                    'weight' => 0.25,
                    'unit_label' => 'Rp / Bulan',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin murah semakin baik (Skor 1 = Sangat Murah / Terbaik, Skor 5 = Sangat Mahal)',
                    'sort_seq' => 1,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '< Rp 150.000', 'qual_label' => 'Sangat Murah', 'min_num' => null, 'max_num' => 150000, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => 'Rp 150.000 – 300.000', 'qual_label' => 'Murah', 'min_num' => 150000, 'max_num' => 300000, 'min_inclusive' => true, 'max_inclusive' => true],
                        ['score_val' => 3, 'range_label' => 'Rp 300.001 – 500.000', 'qual_label' => 'Cukup', 'min_num' => 300000, 'max_num' => 500000, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 4, 'range_label' => 'Rp 500.001 – 800.000', 'qual_label' => 'Mahal', 'min_num' => 500000, 'max_num' => 800000, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 5, 'range_label' => '> Rp 800.000', 'qual_label' => 'Sangat Mahal', 'min_num' => 800000, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                    ],
                ],
                [
                    'code' => 'C2',
                    'name' => 'Kapasitas RAM dan vCPU',
                    'attr_kind' => 'benefit',
                    'weight' => 0.20,
                    'unit_label' => 'GB RAM',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin besar RAM & vCPU semakin baik (Skor 5 = >= 8 vCPU / >= 16 GB, Skor 1 = < 2 GB)',
                    'sort_seq' => 2,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '1 vCPU / 1 GB (< 2 GB)', 'qual_label' => 'Sangat Rendah', 'min_num' => null, 'max_num' => 2, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => '1 vCPU / 2 GB', 'qual_label' => 'Rendah', 'min_num' => 2, 'max_num' => 4, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 3, 'range_label' => '2 vCPU / 4 GB', 'qual_label' => 'Cukup', 'min_num' => 4, 'max_num' => 8, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 4, 'range_label' => '4 vCPU / 8 GB', 'qual_label' => 'Tinggi', 'min_num' => 8, 'max_num' => 16, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 5, 'range_label' => '>= 8 vCPU / >= 16 GB', 'qual_label' => 'Sangat Tinggi', 'min_num' => 16, 'max_num' => null, 'min_inclusive' => true, 'max_inclusive' => true],
                    ],
                ],
                [
                    'code' => 'C3',
                    'name' => 'Jaminan SLA Uptime',
                    'attr_kind' => 'benefit',
                    'weight' => 0.20,
                    'unit_label' => '%',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin tinggi persentase SLA semakin baik (Skor 5 = >= 99,99%, Skor 1 = < 99,50%)',
                    'sort_seq' => 3,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '< 99,50%', 'qual_label' => 'Sangat Rendah', 'min_num' => null, 'max_num' => 99.50, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => '99,50% – 99,89%', 'qual_label' => 'Rendah', 'min_num' => 99.50, 'max_num' => 99.90, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 3, 'range_label' => '99,90% – 99,94%', 'qual_label' => 'Cukup', 'min_num' => 99.90, 'max_num' => 99.95, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 4, 'range_label' => '99,95% – 99,98%', 'qual_label' => 'Tinggi', 'min_num' => 99.95, 'max_num' => 99.99, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 5, 'range_label' => '>= 99,99%', 'qual_label' => 'Sangat Tinggi', 'min_num' => 99.99, 'max_num' => null, 'min_inclusive' => true, 'max_inclusive' => true],
                    ],
                ],
                [
                    'code' => 'C4',
                    'name' => 'Latensi Jaringan (Ping)',
                    'attr_kind' => 'cost',
                    'weight' => 0.15,
                    'unit_label' => 'ms',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin kecil ping (ms) semakin baik (Skor 1 = < 20 ms / Terbaik, Skor 5 = > 150 ms)',
                    'sort_seq' => 4,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '< 20 ms', 'qual_label' => 'Sangat Cepat', 'min_num' => null, 'max_num' => 20, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => '20 – 50 ms', 'qual_label' => 'Cepat', 'min_num' => 20, 'max_num' => 50, 'min_inclusive' => true, 'max_inclusive' => true],
                        ['score_val' => 3, 'range_label' => '51 – 100 ms', 'qual_label' => 'Cukup', 'min_num' => 50, 'max_num' => 100, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 4, 'range_label' => '101 – 150 ms', 'qual_label' => 'Lambat', 'min_num' => 100, 'max_num' => 150, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 5, 'range_label' => '> 150 ms', 'qual_label' => 'Sangat Lambat', 'min_num' => 150, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                    ],
                ],
                [
                    'code' => 'C5',
                    'name' => 'Kapasitas Penyimpanan NVMe',
                    'attr_kind' => 'benefit',
                    'weight' => 0.10,
                    'unit_label' => 'GB',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin besar penyimpanan NVMe semakin baik (Skor 5 = > 200 GB / Terbaik, Skor 1 = < 25 GB)',
                    'sort_seq' => 5,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '< 25 GB', 'qual_label' => 'Sangat Kecil', 'min_num' => null, 'max_num' => 25, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => '25 – 50 GB', 'qual_label' => 'Kecil', 'min_num' => 25, 'max_num' => 50, 'min_inclusive' => true, 'max_inclusive' => true],
                        ['score_val' => 3, 'range_label' => '51 – 100 GB', 'qual_label' => 'Cukup', 'min_num' => 50, 'max_num' => 100, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 4, 'range_label' => '101 – 200 GB', 'qual_label' => 'Besar', 'min_num' => 100, 'max_num' => 200, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 5, 'range_label' => '> 200 GB', 'qual_label' => 'Sangat Besar', 'min_num' => 200, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                    ],
                ],
                [
                    'code' => 'C6',
                    'name' => 'Respon Penanganan Tiket Gangguan',
                    'attr_kind' => 'cost',
                    'weight' => 0.10,
                    'unit_label' => 'Menit',
                    'input_mode' => 'numeric_rule',
                    'direction_note' => 'Semakin cepat respon (menit) semakin baik (Skor 1 = < 15 menit / Terbaik, Skor 5 = > 180 menit)',
                    'sort_seq' => 6,
                    'rules' => [
                        ['score_val' => 1, 'range_label' => '< 15 menit', 'qual_label' => 'Sangat Cepat', 'min_num' => null, 'max_num' => 15, 'min_inclusive' => true, 'max_inclusive' => false],
                        ['score_val' => 2, 'range_label' => '15 – 30 menit', 'qual_label' => 'Cepat', 'min_num' => 15, 'max_num' => 30, 'min_inclusive' => true, 'max_inclusive' => true],
                        ['score_val' => 3, 'range_label' => '31 – 60 menit', 'qual_label' => 'Cukup', 'min_num' => 30, 'max_num' => 60, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 4, 'range_label' => '61 – 180 menit', 'qual_label' => 'Lambat', 'min_num' => 60, 'max_num' => 180, 'min_inclusive' => false, 'max_inclusive' => true],
                        ['score_val' => 5, 'range_label' => '> 180 menit', 'qual_label' => 'Sangat Lambat', 'min_num' => 180, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                    ],
                ],
            ];

            $alternativesSpec = [
                [
                    'code' => 'A1',
                    'name' => 'DigitalOcean (Droplet SG)',
                    'spec_summary' => '2 vCPU / 4 GB RAM',
                    'sort_seq' => 1,
                    'values' => [
                        'C1' => ['raw_number' => 380000, 'raw_text' => 'Rp 380.000'],
                        'C2' => ['raw_number' => 4, 'raw_text' => '2 vCPU / 4 GB RAM'],
                        'C3' => ['raw_number' => 99.99, 'raw_text' => '99,99%'],
                        'C4' => ['raw_number' => 28, 'raw_text' => '28 ms'],
                        'C5' => ['raw_number' => 80, 'raw_text' => '80 GB'],
                        'C6' => ['raw_number' => 25, 'raw_text' => '25 menit'],
                    ],
                ],
                [
                    'code' => 'A2',
                    'name' => 'Vultr (High Frequency SG)',
                    'spec_summary' => '4 vCPU / 8 GB RAM',
                    'sort_seq' => 2,
                    'values' => [
                        'C1' => ['raw_number' => 290000, 'raw_text' => 'Rp 290.000'],
                        'C2' => ['raw_number' => 8, 'raw_text' => '4 vCPU / 8 GB RAM'],
                        'C3' => ['raw_number' => 99.95, 'raw_text' => '99,95%'],
                        'C4' => ['raw_number' => 24, 'raw_text' => '24 ms'],
                        'C5' => ['raw_number' => 128, 'raw_text' => '128 GB'],
                        'C6' => ['raw_number' => 20, 'raw_text' => '20 menit'],
                    ],
                ],
                [
                    'code' => 'A3',
                    'name' => 'Linode / Akamai (SG)',
                    'spec_summary' => '4 vCPU / 8 GB RAM',
                    'sort_seq' => 3,
                    'values' => [
                        'C1' => ['raw_number' => 480000, 'raw_text' => 'Rp 480.000'],
                        'C2' => ['raw_number' => 8, 'raw_text' => '4 vCPU / 8 GB RAM'],
                        'C3' => ['raw_number' => 99.99, 'raw_text' => '99,99%'],
                        'C4' => ['raw_number' => 32, 'raw_text' => '32 ms'],
                        'C5' => ['raw_number' => 160, 'raw_text' => '160 GB'],
                        'C6' => ['raw_number' => 12, 'raw_text' => '12 menit'],
                    ],
                ],
                [
                    'code' => 'A4',
                    'name' => 'Biznet Gio (NEO Lite ID)',
                    'spec_summary' => '2 vCPU / 4 GB RAM',
                    'sort_seq' => 4,
                    'values' => [
                        'C1' => ['raw_number' => 260000, 'raw_text' => 'Rp 260.000'],
                        'C2' => ['raw_number' => 4, 'raw_text' => '2 vCPU / 4 GB RAM'],
                        'C3' => ['raw_number' => 99.90, 'raw_text' => '99,90%'],
                        'C4' => ['raw_number' => 14, 'raw_text' => '14 ms'],
                        'C5' => ['raw_number' => 60, 'raw_text' => '60 GB'],
                        'C6' => ['raw_number' => 18, 'raw_text' => '18 menit'],
                    ],
                ],
                [
                    'code' => 'A5',
                    'name' => 'AWS Lightsail (SG)',
                    'spec_summary' => '8 vCPU / 16 GB RAM',
                    'sort_seq' => 5,
                    'values' => [
                        'C1' => ['raw_number' => 640000, 'raw_text' => 'Rp 640.000'],
                        'C2' => ['raw_number' => 16, 'raw_text' => '8 vCPU / 16 GB RAM'],
                        'C3' => ['raw_number' => 99.99, 'raw_text' => '99,99%'],
                        'C4' => ['raw_number' => 35, 'raw_text' => '35 ms'],
                        'C5' => ['raw_number' => 320, 'raw_text' => '320 GB'],
                        'C6' => ['raw_number' => 45, 'raw_text' => '45 menit'],
                    ],
                ],
                [
                    'code' => 'A6',
                    'name' => 'IDCloudHost (Cloud VPS ID)',
                    'spec_summary' => '1 vCPU / 2 GB RAM',
                    'sort_seq' => 6,
                    'values' => [
                        'C1' => ['raw_number' => 140000, 'raw_text' => 'Rp 140.000'],
                        'C2' => ['raw_number' => 2, 'raw_text' => '1 vCPU / 2 GB RAM'],
                        'C3' => ['raw_number' => 99.60, 'raw_text' => '99,60%'],
                        'C4' => ['raw_number' => 18, 'raw_text' => '18 ms'],
                        'C5' => ['raw_number' => 40, 'raw_text' => '40 GB'],
                        'C6' => ['raw_number' => 75, 'raw_text' => '75 menit'],
                    ],
                ],
            ];

            self::populateStudy($study, $criteriaSpec, $alternativesSpec);
            self::seedLaptopDummyStudy();

            return $study;
        });
    }

    /**
     * Studi kasus dummy kedua agar fitur pindah studi, CRUD, dan backup multi-studi siap didemonstrasikan.
     */
    private static function seedLaptopDummyStudy(): void
    {
        if (DssStudy::where('code', 'LAPTOP-DEV')->exists()) {
            return;
        }

        $laptopStudy = DssStudy::create([
            'code' => 'LAPTOP-DEV',
            'title' => 'Pemilihan Laptop Workstation Tim Engineering',
            'subject_label' => 'Unit Laptop Kerja',
            'author_note' => 'Dataset Dummy Tambahan · Siap Simulasi',
            'description' => 'Studi kasus dummy untuk simulasi pemilihan perangkat kerja developer berdasarkan harga beli, kapasitas RAM, kapasitas SSD, daya tahan baterai, dan bobot perangkat.',
            'is_active' => false,
        ]);

        $criteriaSpec = [
            [
                'code' => 'C1',
                'name' => 'Harga Pengadaan',
                'attr_kind' => 'cost',
                'weight' => 0.30,
                'unit_label' => 'Rp Juta',
                'input_mode' => 'numeric_rule',
                'direction_note' => 'Semakin hemat harga semakin baik (Skor 1 = < 12 Juta, Skor 5 = > 28 Juta)',
                'sort_seq' => 1,
                'rules' => [
                    ['score_val' => 1, 'range_label' => '< Rp 12 Juta', 'qual_label' => 'Sangat Hemat', 'min_num' => null, 'max_num' => 12, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 2, 'range_label' => 'Rp 12 – 17 Juta', 'qual_label' => 'Terjangkau', 'min_num' => 12, 'max_num' => 17, 'min_inclusive' => true, 'max_inclusive' => true],
                    ['score_val' => 3, 'range_label' => 'Rp 18 – 22 Juta', 'qual_label' => 'Menengah', 'min_num' => 17, 'max_num' => 22, 'min_inclusive' => false, 'max_inclusive' => true],
                    ['score_val' => 4, 'range_label' => 'Rp 23 – 28 Juta', 'qual_label' => 'Mahal', 'min_num' => 22, 'max_num' => 28, 'min_inclusive' => false, 'max_inclusive' => true],
                    ['score_val' => 5, 'range_label' => '> Rp 28 Juta', 'qual_label' => 'Sangat Mahal', 'min_num' => 28, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                ],
            ],
            [
                'code' => 'C2',
                'name' => 'Kapasitas RAM',
                'attr_kind' => 'benefit',
                'weight' => 0.25,
                'unit_label' => 'GB',
                'input_mode' => 'numeric_rule',
                'direction_note' => 'Semakin besar RAM semakin lancar menjalankan kontainer & IDE',
                'sort_seq' => 2,
                'rules' => [
                    ['score_val' => 1, 'range_label' => '< 8 GB', 'qual_label' => 'Sangat Kecil', 'min_num' => null, 'max_num' => 8, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 2, 'range_label' => '8 GB', 'qual_label' => 'Dasar', 'min_num' => 8, 'max_num' => 16, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 3, 'range_label' => '16 GB', 'qual_label' => 'Cukup', 'min_num' => 16, 'max_num' => 32, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 4, 'range_label' => '32 GB', 'qual_label' => 'Tinggi', 'min_num' => 32, 'max_num' => 64, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 5, 'range_label' => '>= 64 GB', 'qual_label' => 'Maksimal', 'min_num' => 64, 'max_num' => null, 'min_inclusive' => true, 'max_inclusive' => true],
                ],
            ],
            [
                'code' => 'C3',
                'name' => 'Kapasitas SSD NVMe',
                'attr_kind' => 'benefit',
                'weight' => 0.15,
                'unit_label' => 'GB',
                'input_mode' => 'numeric_rule',
                'direction_note' => 'Semakin luas penyimpanan proyek semakin baik',
                'sort_seq' => 3,
                'rules' => [
                    ['score_val' => 1, 'range_label' => '< 256 GB', 'qual_label' => 'Sangat Kecil', 'min_num' => null, 'max_num' => 256, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 2, 'range_label' => '256 GB', 'qual_label' => 'Kecil', 'min_num' => 256, 'max_num' => 512, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 3, 'range_label' => '512 GB', 'qual_label' => 'Standar', 'min_num' => 512, 'max_num' => 1000, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 4, 'range_label' => '1 TB (1000 GB)', 'qual_label' => 'Besar', 'min_num' => 1000, 'max_num' => 2000, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 5, 'range_label' => '>= 2 TB', 'qual_label' => 'Sangat Besar', 'min_num' => 2000, 'max_num' => null, 'min_inclusive' => true, 'max_inclusive' => true],
                ],
            ],
            [
                'code' => 'C4',
                'name' => 'Ketahanan Baterai',
                'attr_kind' => 'benefit',
                'weight' => 0.15,
                'unit_label' => 'Jam',
                'input_mode' => 'numeric_rule',
                'direction_note' => 'Semakin lama daya baterai semakin baik untuk kerja mobile',
                'sort_seq' => 4,
                'rules' => [
                    ['score_val' => 1, 'range_label' => '< 5 Jam', 'qual_label' => 'Singkat', 'min_num' => null, 'max_num' => 5, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 2, 'range_label' => '5 – 7 Jam', 'qual_label' => 'Sedang', 'min_num' => 5, 'max_num' => 8, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 3, 'range_label' => '8 – 10 Jam', 'qual_label' => 'Baik', 'min_num' => 8, 'max_num' => 11, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 4, 'range_label' => '11 – 14 Jam', 'qual_label' => 'Awet', 'min_num' => 11, 'max_num' => 15, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 5, 'range_label' => '>= 15 Jam', 'qual_label' => 'Sangat Awet', 'min_num' => 15, 'max_num' => null, 'min_inclusive' => true, 'max_inclusive' => true],
                ],
            ],
            [
                'code' => 'C5',
                'name' => 'Bobot Perangkat',
                'attr_kind' => 'cost',
                'weight' => 0.15,
                'unit_label' => 'Kg',
                'input_mode' => 'numeric_rule',
                'direction_note' => 'Semakin ringan bobot perangkat semakin nyaman dibawa',
                'sort_seq' => 5,
                'rules' => [
                    ['score_val' => 1, 'range_label' => '< 1.2 Kg', 'qual_label' => 'Sangat Ringan', 'min_num' => null, 'max_num' => 1.2, 'min_inclusive' => true, 'max_inclusive' => false],
                    ['score_val' => 2, 'range_label' => '1.2 – 1.4 Kg', 'qual_label' => 'Ringan', 'min_num' => 1.2, 'max_num' => 1.4, 'min_inclusive' => true, 'max_inclusive' => true],
                    ['score_val' => 3, 'range_label' => '1.41 – 1.7 Kg', 'qual_label' => 'Sedang', 'min_num' => 1.4, 'max_num' => 1.7, 'min_inclusive' => false, 'max_inclusive' => true],
                    ['score_val' => 4, 'range_label' => '1.71 – 2.1 Kg', 'qual_label' => 'Berat', 'min_num' => 1.7, 'max_num' => 2.1, 'min_inclusive' => false, 'max_inclusive' => true],
                    ['score_val' => 5, 'range_label' => '> 2.1 Kg', 'qual_label' => 'Sangat Berat', 'min_num' => 2.1, 'max_num' => null, 'min_inclusive' => false, 'max_inclusive' => true],
                ],
            ],
        ];

        $alternativesSpec = [
            [
                'code' => 'A1',
                'name' => 'ThinkPad T14 Gen 5',
                'spec_summary' => '32 GB RAM · 1 TB SSD · 1.38 Kg',
                'sort_seq' => 1,
                'values' => [
                    'C1' => ['raw_number' => 21, 'raw_text' => 'Rp 21 Juta'],
                    'C2' => ['raw_number' => 32, 'raw_text' => '32 GB'],
                    'C3' => ['raw_number' => 1024, 'raw_text' => '1 TB'],
                    'C4' => ['raw_number' => 11, 'raw_text' => '11 Jam'],
                    'C5' => ['raw_number' => 1.38, 'raw_text' => '1.38 Kg'],
                ],
            ],
            [
                'code' => 'A2',
                'name' => 'MacBook Pro 14 M4',
                'spec_summary' => '24 GB RAM · 1 TB SSD · 1.55 Kg',
                'sort_seq' => 2,
                'values' => [
                    'C1' => ['raw_number' => 27, 'raw_text' => 'Rp 27 Juta'],
                    'C2' => ['raw_number' => 24, 'raw_text' => '16–24 GB'],
                    'C3' => ['raw_number' => 1024, 'raw_text' => '1 TB'],
                    'C4' => ['raw_number' => 16, 'raw_text' => '16 Jam'],
                    'C5' => ['raw_number' => 1.55, 'raw_text' => '1.55 Kg'],
                ],
            ],
            [
                'code' => 'A3',
                'name' => 'ASUS Zenbook 14 OLED',
                'spec_summary' => '32 GB RAM · 1 TB SSD · 1.20 Kg',
                'sort_seq' => 3,
                'values' => [
                    'C1' => ['raw_number' => 18.5, 'raw_text' => 'Rp 18,5 Juta'],
                    'C2' => ['raw_number' => 32, 'raw_text' => '32 GB'],
                    'C3' => ['raw_number' => 1024, 'raw_text' => '1 TB'],
                    'C4' => ['raw_number' => 12, 'raw_text' => '12 Jam'],
                    'C5' => ['raw_number' => 1.20, 'raw_text' => '1.20 Kg'],
                ],
            ],
            [
                'code' => 'A4',
                'name' => 'Dell XPS 13 Ultra',
                'spec_summary' => '16 GB RAM · 512 GB SSD · 1.18 Kg',
                'sort_seq' => 4,
                'values' => [
                    'C1' => ['raw_number' => 23, 'raw_text' => 'Rp 23 Juta'],
                    'C2' => ['raw_number' => 16, 'raw_text' => '16 GB'],
                    'C3' => ['raw_number' => 512, 'raw_text' => '512 GB'],
                    'C4' => ['raw_number' => 13, 'raw_text' => '13 Jam'],
                    'C5' => ['raw_number' => 1.18, 'raw_text' => '1.18 Kg'],
                ],
            ],
            [
                'code' => 'A5',
                'name' => 'HP EliteBook 845 G11',
                'spec_summary' => '16 GB RAM · 512 GB SSD · 1.42 Kg',
                'sort_seq' => 5,
                'values' => [
                    'C1' => ['raw_number' => 16.5, 'raw_text' => 'Rp 16,5 Juta'],
                    'C2' => ['raw_number' => 16, 'raw_text' => '16 GB'],
                    'C3' => ['raw_number' => 512, 'raw_text' => '512 GB'],
                    'C4' => ['raw_number' => 10, 'raw_text' => '10 Jam'],
                    'C5' => ['raw_number' => 1.42, 'raw_text' => '1.42 Kg'],
                ],
            ],
        ];

        self::populateStudy($laptopStudy, $criteriaSpec, $alternativesSpec);
    }

    /**
     * @param  array<int, array<string, mixed>>  $criteriaSpec
     * @param  array<int, array<string, mixed>>  $alternativesSpec
     */
    private static function populateStudy(DssStudy $study, array $criteriaSpec, array $alternativesSpec): void
    {
        $criteriaMap = [];
        foreach ($criteriaSpec as $item) {
            $rules = $item['rules'];
            unset($item['rules']);
            $item['study_id'] = $study->id;

            $criterion = DssCriterion::create($item);
            foreach ($rules as $rule) {
                $rule['criterion_id'] = $criterion->id;
                DssScoreRule::create($rule);
            }
            $criterion->load('scoreRules');
            $criteriaMap[$criterion->code] = $criterion;
        }

        foreach ($alternativesSpec as $altData) {
            $values = $altData['values'];
            unset($altData['values']);
            $altData['study_id'] = $study->id;

            $alternative = DssAlternative::create($altData);

            foreach ($values as $cCode => $val) {
                $criterion = $criteriaMap[$cCode];
                $matched = $criterion->matchScoreRule((float) $val['raw_number']);
                DssEvaluation::create([
                    'alternative_id' => $alternative->id,
                    'criterion_id' => $criterion->id,
                    'raw_number' => $val['raw_number'],
                    'raw_text' => $val['raw_text'],
                    'score_val' => $matched ? $matched->score_val : 1,
                    'is_manual' => false,
                ]);
            }
        }
    }
}
