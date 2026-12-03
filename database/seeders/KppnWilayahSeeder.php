<?php

namespace Database\Seeders;

use App\Models\Kppn;
use App\Models\KppnWilayah;
use Illuminate\Database\Seeder;

class KppnWilayahSeeder extends Seeder
{
    public function run(): void
    {
        // Format: 'KODE_OMSPAN_KPPN' => [
        //   ['kode' => KODE_OMSPAN_PEMDA, 'bps' => KODE_BPS_GADM, 'nama' => NAMA_BERSIH],
        // ]
        $data = [

            // ── ACEH (Kanwil W01) ──────────────────────────────────────────
            '001' => [ // KPPN Banda Aceh
                ['kode' => '0601', 'bps' => '1108', 'nama' => 'Kab. Aceh Besar'],
                ['kode' => '0602', 'bps' => '1109', 'nama' => 'Kab. Pidie'],
                ['kode' => '0618', 'bps' => '1117', 'nama' => 'Kab. Pidie Jaya'],
                ['kode' => '0651', 'bps' => '1171', 'nama' => 'Kota Banda Aceh'],
                ['kode' => '0652', 'bps' => '1172', 'nama' => 'Kota Sabang'],
            ],
            '002' => [ // KPPN Langsa
                ['kode' => '0604', 'bps' => '1105', 'nama' => 'Kab. Aceh Timur'],
                ['kode' => '0616', 'bps' => '1116', 'nama' => 'Kab. Aceh Tamiang'],
                ['kode' => '0653', 'bps' => '1173', 'nama' => 'Kota Langsa'],
            ],
            '003' => [ // KPPN Meulaboh
                ['kode' => '0606', 'bps' => '1107', 'nama' => 'Kab. Aceh Barat'],
                ['kode' => '0609', 'bps' => '1101', 'nama' => 'Kab. Simeulue'],
                ['kode' => '0614', 'bps' => '1114', 'nama' => 'Kab. Aceh Jaya'],
                ['kode' => '0615', 'bps' => '1115', 'nama' => 'Kab. Nagan Raya'],
            ],
            '089' => [ // KPPN Lhokseumawe
                ['kode' => '0603', 'bps' => '1111', 'nama' => 'Kab. Aceh Utara'],
                ['kode' => '0611', 'bps' => '1110', 'nama' => 'Kab. Bireuen'],
                ['kode' => '0654', 'bps' => '1174', 'nama' => 'Kota Lhokseumawe'],
            ],
            '074' => [ // KPPN Tapaktuan
                ['kode' => '0605', 'bps' => '1103', 'nama' => 'Kab. Aceh Selatan'],
                ['kode' => '0610', 'bps' => '1102', 'nama' => 'Kab. Aceh Singkil'],
                ['kode' => '0612', 'bps' => '1112', 'nama' => 'Kab. Aceh Barat Daya'],
                ['kode' => '0656', 'bps' => '1175', 'nama' => 'Kota Subulussalam'],
            ],
            '105' => [ // KPPN Kutacane
                ['kode' => '0608', 'bps' => '1104', 'nama' => 'Kab. Aceh Tenggara'],
                ['kode' => '0613', 'bps' => '1113', 'nama' => 'Kab. Gayo Lues'],
            ],
            '122' => [ // KPPN Takengon
                ['kode' => '0607', 'bps' => '1106', 'nama' => 'Kab. Aceh Tengah'],
                ['kode' => '0617', 'bps' => '1118', 'nama' => 'Kab. Bener Meriah'],
            ],

            // ── SUMATERA UTARA (Kanwil W02) ────────────────────────────────
            '004' => [ // KPPN Medan I
                ['kode' => '0751', 'bps' => '1271', 'nama' => 'Kota Medan'],
            ],
            '123' => [ // KPPN Medan II
                ['kode' => '0703', 'bps' => '1213', 'nama' => 'Kab. Langkat'],
                ['kode' => '0753', 'bps' => '1272', 'nama' => 'Kota Binjai'],
            ],
            '124' => [ // KPPN Tebingtinggi
                ['kode' => '0701', 'bps' => '1212', 'nama' => 'Kab. Deli Serdang'],
                ['kode' => '0720', 'bps' => '1218', 'nama' => 'Kab. Serdang Bedagai'],
                ['kode' => '0752', 'bps' => '1273', 'nama' => 'Kota Tebing Tinggi'],
            ],
            '005' => [ // KPPN Pematang Siantar
                ['kode' => '0705', 'bps' => '1209', 'nama' => 'Kab. Simalungun'],
                ['kode' => '0754', 'bps' => '1274', 'nama' => 'Kota Pematang Siantar'],
            ],
            '006' => [ // KPPN Padang Sidempuan
                ['kode' => '0709', 'bps' => '1203', 'nama' => 'Kab. Tapanuli Selatan'],
                ['kode' => '0713', 'bps' => '1202', 'nama' => 'Kab. Mandailing Natal'],
                ['kode' => '0722', 'bps' => '1221', 'nama' => 'Kab. Padang Lawas'],
                ['kode' => '0723', 'bps' => '1220', 'nama' => 'Kab. Padang Lawas Utara'],
                ['kode' => '0757', 'bps' => '1277', 'nama' => 'Kota Padang Sidempuan'],
            ],
            '076' => [ // KPPN Tanjung Balai
                ['kode' => '0710', 'bps' => '1208', 'nama' => 'Kab. Asahan'],
                ['kode' => '0721', 'bps' => '1219', 'nama' => 'Kab. Batu Bara'],
                ['kode' => '0755', 'bps' => '1275', 'nama' => 'Kota Tanjung Balai'],
            ],
            '007' => [ // KPPN Gunung Sitoli
                ['kode' => '0711', 'bps' => '1201', 'nama' => 'Kab. Nias'],
                ['kode' => '0714', 'bps' => '1214', 'nama' => 'Kab. Nias Selatan'],
                ['kode' => '0726', 'bps' => '1224', 'nama' => 'Kab. Nias Utara'],
                ['kode' => '0727', 'bps' => '1225', 'nama' => 'Kab. Nias Barat'],
                ['kode' => '0761', 'bps' => '1278', 'nama' => 'Kota Gunungsitoli'],
            ],
            '075' => [ // KPPN Rantau Prapat
                ['kode' => '0706', 'bps' => '1207', 'nama' => 'Kab. Labuhanbatu'],
                ['kode' => '0724', 'bps' => '1222', 'nama' => 'Kab. Labuhanbatu Selatan'],
                ['kode' => '0725', 'bps' => '1223', 'nama' => 'Kab. Labuhanbatu Utara'],
            ],
            '106' => [ // KPPN Sibolga
                ['kode' => '0704', 'bps' => '1204', 'nama' => 'Kab. Tapanuli Tengah'],
                ['kode' => '0756', 'bps' => '1276', 'nama' => 'Kota Sibolga'],
            ],
            '119' => [ // KPPN Sidikalang
                ['kode' => '0702', 'bps' => '1211', 'nama' => 'Kab. Karo'],
                ['kode' => '0707', 'bps' => '1210', 'nama' => 'Kab. Dairi'],
                ['kode' => '0715', 'bps' => '1216', 'nama' => 'Kab. Pakpak Bharat'],
            ],
            '125' => [ // KPPN Balige
                ['kode' => '0708', 'bps' => '1205', 'nama' => 'Kab. Tapanuli Utara'],
                ['kode' => '0712', 'bps' => '1217', 'nama' => 'Kab. Samosir'],
                ['kode' => '0716', 'bps' => '1215', 'nama' => 'Kab. Humbang Hasundutan'],
                ['kode' => '0717', 'bps' => '1206', 'nama' => 'Kab. Toba Samosir'],
            ],
        ];

        foreach ($data as $kodeOmspanKppn => $wilayahList) {
            $kppn = Kppn::where('kode_omspan', $kodeOmspanKppn)->first();

            if (! $kppn) {
                continue;
            }

            foreach ($wilayahList as $w) {
                KppnWilayah::firstOrCreate(
                    ['kppn_id' => $kppn->id, 'kode_omspan' => $w['kode']],
                    ['kode_bps' => $w['bps'], 'nama' => $w['nama']]
                );
            }
        }
    }
}
