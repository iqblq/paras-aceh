<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\MenuItem;
use App\Models\MenuJabatanAccess;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        // ── Definisi semua menu ───────────────────────────────────────
        $menus = [
            // Menu umum (tampil untuk semua)
            ['key' => 'dashboard', 'nama' => 'Dashboard',  'icon' => 'home',   'route_name' => 'dashboard', 'urutan' => 10, 'is_public' => true,  'status' => 'published'],
            ['key' => 'profil',    'nama' => 'Profil Saya','icon' => 'circle', 'route_name' => 'profil',    'urutan' => 20, 'is_public' => true,  'status' => 'published'],

            // ── Admin: Manajemen User ──────────────────────────────────
            ['key' => 'admin.users',         'nama' => 'Manajemen User',       'icon' => 'users',  'route_name' => null,                    'urutan' => 30, 'required_role' => 'any_admin', 'status' => 'published'],
            ['key' => 'admin.users.index',   'nama' => 'Daftar User',          'icon' => 'circle', 'route_name' => 'admin.users.index',     'urutan' => 31, 'required_role' => 'any_admin', 'parent_key' => 'admin.users', 'status' => 'published'],
            ['key' => 'admin.users.tambah',  'nama' => 'Tambah User',          'icon' => 'circle', 'route_name' => 'admin.users.tambah',    'urutan' => 32, 'required_role' => 'any_admin', 'parent_key' => 'admin.users', 'status' => 'published'],
            ['key' => 'admin.users.pending', 'nama' => 'Pendaftaran Menunggu', 'icon' => 'circle', 'route_name' => 'admin.users.pending',   'urutan' => 33, 'required_role' => 'any_admin', 'parent_key' => 'admin.users', 'status' => 'published'],
            ['key' => 'admin.avatar',        'nama' => 'Manajemen Avatar',     'icon' => 'circle', 'route_name' => 'admin.avatar',          'urutan' => 34, 'required_role' => 'any_admin', 'parent_key' => 'admin.users', 'status' => 'published'],

            // ── Admin: Log & Audit ────────────────────────────────────
            ['key' => 'admin.log', 'nama' => 'Log Aktivitas', 'icon' => 'circle', 'route_name' => 'admin.log', 'urutan' => 40, 'required_role' => 'any_admin', 'status' => 'published'],

            // ── Superadmin: Pengaturan ────────────────────────────────
            ['key' => 'admin.pengaturan',        'nama' => 'Pengaturan',        'icon' => 'cog',    'route_name' => null,                     'urutan' => 90, 'required_role' => 'any_admin',  'status' => 'published'],
            ['key' => 'admin.pengaturan.kanwil', 'nama' => 'Data Kanwil & KPPN','icon' => 'circle', 'route_name' => 'admin.pengaturan.kanwil','urutan' => 91, 'required_role' => 'superadmin', 'parent_key' => 'admin.pengaturan', 'status' => 'published'],
            ['key' => 'admin.menu',              'nama' => 'Pengaturan Menu',   'icon' => 'circle', 'route_name' => 'admin.menu',             'urutan' => 92, 'required_role' => 'any_admin',  'parent_key' => 'admin.pengaturan', 'status' => 'published'],

            // ── Operasional: placeholder (belum ada route, tetap progress) ──
            ['key' => 'laporan',             'nama' => 'Laporan',                   'icon' => 'circle', 'route_name' => null,              'urutan' => 50, 'deskripsi' => 'Fitur laporan (belum tersedia)'],
            ['key' => 'laporan.upload',      'nama' => 'Upload Laporan',            'icon' => 'circle', 'route_name' => null,              'urutan' => 51, 'parent_key' => 'laporan', 'deskripsi' => 'Upload laporan keuangan'],
            ['key' => 'laporan.daftar',      'nama' => 'Daftar Laporan',            'icon' => 'circle', 'route_name' => null,              'urutan' => 52, 'parent_key' => 'laporan'],
            ['key' => 'laporan.verifikasi',  'nama' => 'Verifikasi Laporan',        'icon' => 'circle', 'route_name' => null,              'urutan' => 53, 'parent_key' => 'laporan'],
            ['key' => 'monitoring',          'nama' => 'Monitoring',                'icon' => 'circle', 'route_name' => null,              'urutan' => 60, 'deskripsi' => 'Fitur monitoring (belum tersedia)'],
            ['key' => 'monitoring.dashboard','nama' => 'Dashboard Monitoring',      'icon' => 'circle', 'route_name' => null,              'urutan' => 61, 'parent_key' => 'monitoring'],
            ['key' => 'monitoring.rekap',    'nama' => 'Rekap Data',                'icon' => 'circle', 'route_name' => null,              'urutan' => 62, 'parent_key' => 'monitoring'],
        ];

        // Insert semua menu, track key → id
        $keyToId = [];
        foreach ($menus as $data) {
            $parentId = isset($data['parent_key']) ? ($keyToId[$data['parent_key']] ?? null) : null;
            $menu = MenuItem::create([
                'key'           => $data['key'],
                'nama'          => $data['nama'],
                'icon'          => $data['icon'],
                'route_name'    => $data['route_name'] ?? null,
                'parent_id'     => $parentId,
                'urutan'        => $data['urutan'],
                'required_role' => $data['required_role'] ?? null,
                'is_public'     => $data['is_public'] ?? false,
                'is_active'     => true,
                'status'        => $data['status'] ?? 'progress',
                'deskripsi'     => $data['deskripsi'] ?? null,
            ]);
            $keyToId[$data['key']] = $menu->id;
        }

        // ── Default jabatan access untuk menu publik (dashboard, profil) ──
        // Sudah is_public=true, tidak perlu entry jabatan.

        // ── Default jabatan access untuk menu admin ───────────────────
        // Admin menus: required_role sudah mem-gate. Tidak perlu jabatan_access.
        // (jabatan_access kosong + required_role = role yang gate, tampil untuk semua admin)

        // ── Default jabatan access untuk menu operasional ─────────────
        // Semua menu operasional dibiarkan KOSONG (admin konfigurasikan manual via PengaturanMenu).
        // Ini by-design: menu operasional disembunyikan sampai admin aktifkan per jabatan.
    }
}
