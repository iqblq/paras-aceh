<?php

namespace App\Livewire\Admin;

use App\Models\Kanwil;
use App\Models\Kppn;
use App\Models\LogoPeta;
use App\Models\PengaturanApp;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Logo')]
class KelolaLogo extends Component
{
    use WithFileUploads;

    // ── Pengaturan global ─────────────────────────────────────────
    public string $modePeta    = 'manual';
    public string $animasiAktif = 'radar';

    // ── Tambah Provinsi ───────────────────────────────────────────
    public bool   $showFormProvinsi = false;
    public string $namaProvinsi     = '';
    public        $fileProvinsi;

    // ── Tambah KPPN ───────────────────────────────────────────────
    public ?int   $addKppnKanwilId = null;
    public string $kppnIdSelected  = '';
    public        $fileKppn;

    // ── Ubah file ─────────────────────────────────────────────────
    public ?int $editId         = null;
    public      $editFileUpload = null;

    // ── Hapus ─────────────────────────────────────────────────────
    public ?int $confirmDeleteId = null;

    // ── Daftar animasi (tambah di sini untuk animasi baru) ────────
    public const ANIMASI_LIST = [
        [
            'id'        => 'radar',
            'nama'      => 'Radar',
            'deskripsi' => 'Garis sweep berputar dengan cincin radar & blip deteksi — Pemantauan',
        ],
        [
            'id'        => 'denyut',
            'nama'      => 'Denyut',
            'deskripsi' => 'Gelombang denyutan memancar dari pusat — Pemantauan aktif berkelanjutan',
        ],
        [
            'id'        => 'jaringan',
            'nama'      => 'Jaringan',
            'deskripsi' => 'Simpul-simpul saling terhubung & bertukar sinyal — Sistem Terintegrasi',
        ],
        [
            'id'        => 'siaran',
            'nama'      => 'Siaran',
            'deskripsi' => 'Gelombang notifikasi memancar ke atas — Notifikasi & Supervisi',
        ],
    ];

    // ── Daftar provinsi ───────────────────────────────────────────
    private const PROVINSI_LIST = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau',
        'Kepulauan Riau', 'Jambi', 'Bengkulu', 'Sumatera Selatan',
        'Kepulauan Bangka Belitung', 'Lampung',
        'DKI Jakarta', 'Jawa Barat', 'Banten', 'Jawa Tengah',
        'DI Yogyakarta', 'Jawa Timur',
        'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan',
        'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah',
        'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
        'Maluku', 'Maluku Utara',
        'Papua Barat', 'Papua Barat Daya', 'Papua',
        'Papua Tengah', 'Papua Pegunungan', 'Papua Selatan',
    ];

    public function mount(): void
    {
        $this->authorize('superadmin');
        $this->modePeta     = PengaturanApp::get('mode_peta', 'manual');
        $this->animasiAktif = PengaturanApp::get('animasi_logo', 'radar');
    }

    // ── Mode & Animasi ────────────────────────────────────────────

    public function setModePeta(string $mode): void
    {
        $this->authorize('superadmin');
        if (! in_array($mode, ['manual', 'otomatis'])) return;
        PengaturanApp::set('mode_peta', $mode);
        $this->modePeta = $mode;
        $this->dispatch('notify', type: 'success', message: 'Mode peta diperbarui.');
    }

    public function setAnimasi(string $id): void
    {
        $this->authorize('superadmin');
        $valid = collect(self::ANIMASI_LIST)->pluck('id')->toArray();
        if (! in_array($id, $valid)) return;
        PengaturanApp::set('animasi_logo', $id);
        $this->animasiAktif = $id;
        $this->dispatch('notify', type: 'success', message: 'Animasi logo diperbarui.');
    }

    // ── Computed ──────────────────────────────────────────────────

    #[Computed]
    public function provinsiTersedia(): array
    {
        $sudahAda = LogoPeta::where('jenis', 'provinsi')->pluck('nama')->toArray();
        return array_values(array_filter(self::PROVINSI_LIST, fn ($p) => ! in_array($p, $sudahAda)));
    }

    #[Computed]
    public function kppnTersedia(): array
    {
        if (! $this->addKppnKanwilId) return [];
        $sudahAda = LogoPeta::where('jenis', 'kppn')->pluck('kppn_id')->filter()->toArray();
        return Kppn::where('kanwil_id', $this->addKppnKanwilId)
            ->whereNotIn('id', $sudahAda)
            ->orderBy('nama')
            ->get(['id', 'nama'])
            ->toArray();
    }

    // ── Tambah Provinsi ───────────────────────────────────────────

    public function simpanProvinsi(): void
    {
        $this->authorize('superadmin');
        $this->validate([
            'namaProvinsi' => 'required|string|max:100',
            'fileProvinsi' => 'required|image|mimes:png|max:2048|dimensions:width=500,height=500',
        ], [
            'namaProvinsi.required'   => 'Provinsi wajib dipilih.',
            'fileProvinsi.required'   => 'File gambar wajib dipilih.',
            'fileProvinsi.mimes'      => 'Format harus PNG.',
            'fileProvinsi.max'        => 'Ukuran file maksimal 2 MB.',
            'fileProvinsi.dimensions' => 'Gambar harus berukuran tepat 500 × 500 piksel.',
        ]);

        $kanwil   = Kanwil::where('provinsi', $this->namaProvinsi)->first();
        $filename = Str::slug($this->namaProvinsi) . '.png';
        $this->fileProvinsi->storeAs('', $filename, 'maps');

        LogoPeta::create([
            'nama'       => $this->namaProvinsi,
            'jenis'      => 'provinsi',
            'kanwil_id'  => $kanwil?->id,
            'gambar'     => $filename,
            'is_default' => false,
        ]);

        $this->reset(['namaProvinsi', 'fileProvinsi']);
        $this->showFormProvinsi = false;
        $this->dispatch('notify', type: 'success', message: 'Peta provinsi berhasil ditambahkan.');
    }

    // ── Tambah KPPN ───────────────────────────────────────────────

    public function bukaFormKppn(int $kanwilId): void
    {
        $this->addKppnKanwilId = $kanwilId;
        $this->kppnIdSelected  = '';
        $this->fileKppn        = null;
        $this->resetErrorBag();
    }

    public function simpanKppn(): void
    {
        $this->authorize('superadmin');
        $this->validate([
            'kppnIdSelected' => 'required|exists:kppns,id',
            'fileKppn'       => 'required|image|mimes:png|max:2048|dimensions:width=500,height=500',
        ], [
            'kppnIdSelected.required' => 'KPPN wajib dipilih.',
            'fileKppn.required'       => 'File gambar wajib dipilih.',
            'fileKppn.mimes'          => 'Format harus PNG.',
            'fileKppn.max'            => 'Ukuran file maksimal 2 MB.',
            'fileKppn.dimensions'     => 'Gambar harus berukuran tepat 500 × 500 piksel.',
        ]);

        $kppn     = Kppn::findOrFail($this->kppnIdSelected);
        $filename = Str::slug($kppn->nama) . '-kppn.png';
        $this->fileKppn->storeAs('', $filename, 'maps');

        LogoPeta::create([
            'nama'       => $kppn->nama,
            'jenis'      => 'kppn',
            'kppn_id'    => $kppn->id,
            'gambar'     => $filename,
            'is_default' => false,
        ]);

        $this->addKppnKanwilId = null;
        $this->reset(['kppnIdSelected', 'fileKppn']);
        $this->dispatch('notify', type: 'success', message: 'Peta KPPN berhasil ditambahkan.');
    }

    // ── Ubah file ─────────────────────────────────────────────────

    public function bukaUbah(int $id): void
    {
        $this->editId         = $id;
        $this->editFileUpload = null;
        $this->resetErrorBag();
    }

    public function simpanUbah(): void
    {
        $this->authorize('superadmin');
        $this->validate([
            'editFileUpload' => 'required|image|mimes:png|max:2048|dimensions:width=500,height=500',
        ], [
            'editFileUpload.required'   => 'File gambar wajib dipilih.',
            'editFileUpload.mimes'      => 'Format harus PNG.',
            'editFileUpload.max'        => 'Ukuran file maksimal 2 MB.',
            'editFileUpload.dimensions' => 'Gambar harus berukuran tepat 500 × 500 piksel.',
        ]);

        $peta    = LogoPeta::findOrFail($this->editId);
        $builtIn = ['aceh-map.png', 'indonesia-map.png'];
        if (! in_array($peta->gambar, $builtIn) && Storage::disk('maps')->exists($peta->gambar)) {
            Storage::disk('maps')->delete($peta->gambar);
        }

        $newFilename = Str::slug($peta->nama) . ($peta->jenis === 'kppn' ? '-kppn' : '') . '.png';
        $this->editFileUpload->storeAs('', $newFilename, 'maps');
        $peta->update(['gambar' => $newFilename]);

        $this->editId         = null;
        $this->editFileUpload = null;
        $this->dispatch('notify', type: 'success', message: 'Gambar peta berhasil diperbarui.');
    }

    // ── Jadikan Default ───────────────────────────────────────────

    public function jadikanDefault(int $id): void
    {
        $this->authorize('superadmin');
        LogoPeta::query()->update(['is_default' => false]);
        LogoPeta::findOrFail($id)->update(['is_default' => true]);
        $this->dispatch('notify', type: 'success', message: 'Peta default diperbarui.');
    }

    // ── Hapus ─────────────────────────────────────────────────────

    public function hapus(int $id): void
    {
        $this->authorize('superadmin');
        $peta = LogoPeta::findOrFail($id);
        if ($peta->is_default) {
            $this->dispatch('notify', type: 'error', message: 'Peta default tidak bisa dihapus.');
            return;
        }
        $builtIn = ['aceh-map.png', 'indonesia-map.png'];
        if (! in_array($peta->gambar, $builtIn) && Storage::disk('maps')->exists($peta->gambar)) {
            Storage::disk('maps')->delete($peta->gambar);
        }
        $peta->delete();
        $this->confirmDeleteId = null;
        $this->dispatch('notify', type: 'success', message: 'Peta berhasil dihapus.');
    }

    // ── Render ────────────────────────────────────────────────────

    public function render()
    {
        $nasional     = LogoPeta::where('jenis', 'nasional')->first();
        $provinsiMaps = LogoPeta::where('jenis', 'provinsi')->with('kanwil')->orderBy('nama')->get();
        $kppnGroups   = LogoPeta::where('jenis', 'kppn')->with('kppn')->get()
            ->groupBy(fn ($m) => optional($m->kppn)->kanwil_id);
        $previewMap   = LogoPeta::untukLoginPage()?->gambar ?? 'aceh-map.png';

        return view('livewire.admin.kelola-logo', compact(
            'nasional', 'provinsiMaps', 'kppnGroups', 'previewMap'
        ));
    }
}
