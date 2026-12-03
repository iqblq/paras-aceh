<?php

namespace Database\Seeders;

use App\Models\Kanwil;
use Illuminate\Database\Seeder;

class KanwilSeeder extends Seeder
{
    public function run(): void
    {
        // Kanwil dengan KPPN lengkap
        $withKppn = [
            [
                'kanwil' => ['kode' => 'W01', 'nama' => 'Kanwil DJPb Provinsi Aceh', 'provinsi' => 'Aceh'],
                'kppns'  => [
                    ['kode_omspan' => '001', 'nama' => 'KPPN Banda Aceh',      'tipe' => 'A1'],
                    ['kode_omspan' => '002', 'nama' => 'KPPN Langsa',           'tipe' => 'A1'],
                    ['kode_omspan' => '003', 'nama' => 'KPPN Meulaboh',         'tipe' => 'A1'],
                    ['kode_omspan' => '089', 'nama' => 'KPPN Lhokseumawe',      'tipe' => 'A1'],
                    ['kode_omspan' => '074', 'nama' => 'KPPN Tapaktuan',        'tipe' => 'A2'],
                    ['kode_omspan' => '105', 'nama' => 'KPPN Kutacane',         'tipe' => 'A2'],
                    ['kode_omspan' => '122', 'nama' => 'KPPN Takengon',         'tipe' => 'A2'],
                ],
            ],
            [
                'kanwil' => ['kode' => 'W02', 'nama' => 'Kanwil DJPb Provinsi Sumatera Utara', 'provinsi' => 'Sumatera Utara'],
                'kppns'  => [
                    ['kode_omspan' => '004', 'nama' => 'KPPN Medan I',              'tipe' => 'A1'],
                    ['kode_omspan' => '123', 'nama' => 'KPPN Medan II',             'tipe' => 'A1'],
                    ['kode_omspan' => '124', 'nama' => 'KPPN Tebingtinggi',         'tipe' => 'A1'],
                    ['kode_omspan' => '005', 'nama' => 'KPPN Pematang Siantar',     'tipe' => 'A1'],
                    ['kode_omspan' => '006', 'nama' => 'KPPN Padang Sidempuan',     'tipe' => 'A1'],
                    ['kode_omspan' => '076', 'nama' => 'KPPN Tanjung Balai',        'tipe' => 'A1'],
                    ['kode_omspan' => '007', 'nama' => 'KPPN Gunung Sitoli',        'tipe' => 'A2'],
                    ['kode_omspan' => '075', 'nama' => 'KPPN Rantau Prapat',        'tipe' => 'A2'],
                    ['kode_omspan' => '106', 'nama' => 'KPPN Sibolga',              'tipe' => 'A2'],
                    ['kode_omspan' => '119', 'nama' => 'KPPN Sidikalang',           'tipe' => 'A2'],
                    ['kode_omspan' => '125', 'nama' => 'KPPN Balige',               'tipe' => 'A2'],
                ],
            ],
        ];

        foreach ($withKppn as $item) {
            $kanwil = Kanwil::updateOrCreate(
                ['provinsi' => $item['kanwil']['provinsi']],
                ['kode' => $item['kanwil']['kode'], 'nama' => $item['kanwil']['nama']]
            );
            foreach ($item['kppns'] as $kppn) {
                $kanwil->kppns()->updateOrCreate(
                    ['kode_omspan' => $kppn['kode_omspan']],
                    ['nama' => $kppn['nama'], 'tipe' => $kppn['tipe']]
                );
            }
        }

        // Seluruh Kanwil DJPb (referensi provinsi, KPPN menyusul)
        // Nilai provinsi harus cocok persis dengan properti 'state' di GeoJSON indonesia-provinsi.geojson
        $provinsiOnly = [
            ['kode' => 'W03', 'nama' => 'Kanwil DJPb Provinsi Sumatera Barat',       'provinsi' => 'Sumatera Barat'],
            ['kode' => 'W04', 'nama' => 'Kanwil DJPb Provinsi Riau',                 'provinsi' => 'Riau'],
            ['kode' => 'W05', 'nama' => 'Kanwil DJPb Provinsi Jambi',                'provinsi' => 'Jambi'],
            ['kode' => 'W06', 'nama' => 'Kanwil DJPb Provinsi Sumatera Selatan',     'provinsi' => 'Sumatera Selatan'],
            ['kode' => 'W07', 'nama' => 'Kanwil DJPb Provinsi Bengkulu',             'provinsi' => 'Bengkulu'],
            ['kode' => 'W08', 'nama' => 'Kanwil DJPb Provinsi Lampung',              'provinsi' => 'Lampung'],
            ['kode' => 'W09', 'nama' => 'Kanwil DJPb Provinsi Bangka Belitung',      'provinsi' => 'Bangka-Belitung'],
            ['kode' => 'W10', 'nama' => 'Kanwil DJPb Provinsi Kepulauan Riau',       'provinsi' => 'Kepulauan Riau'],
            ['kode' => 'W11', 'nama' => 'Kanwil DJPb Provinsi DKI Jakarta',          'provinsi' => 'Jakarta Raya'],
            ['kode' => 'W12', 'nama' => 'Kanwil DJPb Provinsi Jawa Barat',           'provinsi' => 'Jawa Barat'],
            ['kode' => 'W13', 'nama' => 'Kanwil DJPb Provinsi Banten',               'provinsi' => 'Banten'],
            ['kode' => 'W14', 'nama' => 'Kanwil DJPb Provinsi Jawa Tengah',          'provinsi' => 'Jawa Tengah'],
            ['kode' => 'W15', 'nama' => 'Kanwil DJPb Provinsi DI Yogyakarta',        'provinsi' => 'Yogyakarta'],
            ['kode' => 'W16', 'nama' => 'Kanwil DJPb Provinsi Jawa Timur',           'provinsi' => 'Jawa Timur'],
            ['kode' => 'W17', 'nama' => 'Kanwil DJPb Provinsi Bali',                 'provinsi' => 'Bali'],
            ['kode' => 'W18', 'nama' => 'Kanwil DJPb Provinsi Nusa Tenggara Barat',  'provinsi' => 'Nusa Tenggara Barat'],
            ['kode' => 'W19', 'nama' => 'Kanwil DJPb Provinsi Nusa Tenggara Timur',  'provinsi' => 'Nusa Tenggara Timur'],
            ['kode' => 'W20', 'nama' => 'Kanwil DJPb Provinsi Kalimantan Barat',     'provinsi' => 'Kalimantan Barat'],
            ['kode' => 'W21', 'nama' => 'Kanwil DJPb Provinsi Kalimantan Tengah',    'provinsi' => 'Kalimantan Tengah'],
            ['kode' => 'W22', 'nama' => 'Kanwil DJPb Provinsi Kalimantan Selatan',   'provinsi' => 'Kalimantan Selatan'],
            ['kode' => 'W23', 'nama' => 'Kanwil DJPb Provinsi Kalimantan Timur',     'provinsi' => 'Kalimantan Timur'],
            ['kode' => 'W24', 'nama' => 'Kanwil DJPb Provinsi Kalimantan Utara',     'provinsi' => 'Kalimantan Utara'],
            ['kode' => 'W25', 'nama' => 'Kanwil DJPb Provinsi Sulawesi Utara',       'provinsi' => 'Sulawesi Utara'],
            ['kode' => 'W26', 'nama' => 'Kanwil DJPb Provinsi Gorontalo',            'provinsi' => 'Gorontalo'],
            ['kode' => 'W27', 'nama' => 'Kanwil DJPb Provinsi Sulawesi Tengah',      'provinsi' => 'Sulawesi Tengah'],
            ['kode' => 'W28', 'nama' => 'Kanwil DJPb Provinsi Sulawesi Selatan',     'provinsi' => 'Sulawesi Selatan'],
            ['kode' => 'W29', 'nama' => 'Kanwil DJPb Provinsi Sulawesi Barat',       'provinsi' => 'Sulawesi Barat'],
            ['kode' => 'W30', 'nama' => 'Kanwil DJPb Provinsi Sulawesi Tenggara',    'provinsi' => 'Sulawesi Tenggara'],
            ['kode' => 'W31', 'nama' => 'Kanwil DJPb Provinsi Maluku',               'provinsi' => 'Maluku'],
            ['kode' => 'W32', 'nama' => 'Kanwil DJPb Provinsi Maluku Utara',         'provinsi' => 'Maluku Utara'],
            ['kode' => 'W33', 'nama' => 'Kanwil DJPb Provinsi Papua',                'provinsi' => 'Papua'],
            ['kode' => 'W34', 'nama' => 'Kanwil DJPb Provinsi Papua Barat',          'provinsi' => 'Papua Barat'],
        ];

        foreach ($provinsiOnly as $row) {
            Kanwil::updateOrCreate(['provinsi' => $row['provinsi']], $row);
        }
    }
}
