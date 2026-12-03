<?php

namespace App\Livewire\Admin;

use App\Models\PengaturanApp;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Latar Halaman Login')]
class KelolaLatarLogin extends Component
{
    public string $latarAktif     = 'jaringan-partikel';
    public string $latarLoginMode = 'dark';

    // ── Cuaca (Epic) ──────────────────────────────────────────────────
    public string $latarCuacaMode = 'cerah';
    public string $latarJamMode   = 'auto';
    public string $latarTampilJam = '1';

    public const LATAR_LIST = [
        // ── Basic ──────────────────────────────────────────────────
        [
            'id'        => 'jaringan-partikel',
            'nama'      => 'Jaringan Partikel',
            'deskripsi' => 'Titik-titik mengambang saling terhubung dengan garis biru — efek jaringan data dinamis',
            'kategori'  => 'basic',
        ],
        [
            'id'        => 'gelombang',
            'nama'      => 'Gelombang',
            'deskripsi' => 'Lapisan gelombang sinus mengalir berlapis-lapis — ketenangan dan kontinuitas data',
            'kategori'  => 'basic',
        ],
        [
            'id'        => 'geometri',
            'nama'      => 'Geometri',
            'deskripsi' => 'Poligon-poligon melayang dan berputar perlahan — struktural dan analitis',
            'kategori'  => 'basic',
        ],
        // ── Epic ───────────────────────────────────────────────────
        [
            'id'        => 'cuaca',
            'nama'      => 'Cuaca',
            'deskripsi' => 'Langit dinamis mengikuti waktu nyata — terang-gelap sesuai jam, cerah atau hujan dari data cuaca lokasi',
            'kategori'  => 'epic',
        ],
    ];

    public function mount(): void
    {
        $this->authorize('superadmin');
        $this->latarAktif     = PengaturanApp::get('latar_login', 'jaringan-partikel');
        $this->latarLoginMode = PengaturanApp::get('latar_login_mode', 'dark');
        $this->latarCuacaMode = PengaturanApp::get('latar_cuaca_mode', 'cerah');
        $this->latarJamMode   = PengaturanApp::get('latar_jam_mode', 'auto');
        $this->latarTampilJam = PengaturanApp::get('latar_tampil_jam', '1');
    }

    // ── Basic latar ───────────────────────────────────────────────────

    #[Renderless]
    public function aktifkan(string $id): void
    {
        $this->authorize('superadmin');
        $valid = collect(self::LATAR_LIST)->pluck('id')->toArray();
        if (! in_array($id, $valid)) return;
        PengaturanApp::set('latar_login', $id);
        $this->latarAktif = $id;
        $this->dispatch('latar-aktif-change', latarId: $id);
        $this->dispatch('notify', type: 'success', message: 'Latar halaman login diperbarui.');
    }

    #[Renderless]
    public function setMode(string $mode): void
    {
        $this->authorize('superadmin');
        if (! in_array($mode, ['light', 'auto', 'dark'])) return;
        PengaturanApp::set('latar_login_mode', $mode);
        $this->latarLoginMode = $mode;
        $this->dispatch('notify', type: 'success', message: 'Mode latar diperbarui.');
    }

    // ── Epic: Cuaca ───────────────────────────────────────────────────

    #[Renderless]
    public function setCuacaMode(string $mode): void
    {
        $this->authorize('superadmin');
        if (! in_array($mode, ['cerah', 'hujan', 'auto'])) return;
        PengaturanApp::set('latar_cuaca_mode', $mode);
        $this->latarCuacaMode = $mode;
        $this->dispatch('notify', type: 'success', message: 'Mode cuaca diperbarui.');
    }

    #[Renderless]
    public function setJamMode(string $mode): void
    {
        $this->authorize('superadmin');
        $valid = array_merge(['auto'], array_map('strval', range(0, 23)));
        if (! in_array($mode, $valid)) return;
        PengaturanApp::set('latar_jam_mode', $mode);
        $this->latarJamMode = $mode;
    }

    #[Renderless]
    public function toggleTampilJam(): void
    {
        $this->authorize('superadmin');
        $new = $this->latarTampilJam === '1' ? '0' : '1';
        PengaturanApp::set('latar_tampil_jam', $new);
        $this->latarTampilJam = $new;
        $this->dispatch('notify', type: 'success', message: 'Pengaturan jam diperbarui.');
    }

    public function render()
    {
        return view('livewire.admin.kelola-latar-login');
    }
}
