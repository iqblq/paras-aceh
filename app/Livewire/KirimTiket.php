<?php

namespace App\Livewire;

use App\Models\Notifikasi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Kirim Pengaduan / Usulan')]
class KirimTiket extends Component
{
    public string $kategori    = 'pertanyaan';
    public string $judul       = '';
    public string $isi         = '';
    public string $menuTerkait = '';
    public string $prioritas   = 'sedang';
    public bool   $terkirim    = false;

    public function kirim(): void
    {
        $this->validate([
            'kategori'  => 'required|in:kendala_menu,usulan,pertanyaan,lainnya',
            'judul'     => 'required|string|min:5|max:150',
            'isi'       => 'required|string|min:10|max:2000',
            'prioritas' => 'required|in:rendah,sedang,tinggi',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.min'      => 'Judul minimal 5 karakter.',
            'isi.required'   => 'Isi laporan wajib diisi.',
            'isi.min'        => 'Isi minimal 10 karakter.',
        ]);

        Tiket::create([
            'user_id'      => Auth::id(),
            'kategori'     => $this->kategori,
            'judul'        => $this->judul,
            'isi'          => $this->isi,
            'menu_terkait' => $this->menuTerkait ?: null,
            'prioritas'    => $this->prioritas,
            'status'       => 'baru',
        ]);

        // Notifikasi ke semua Superadmin
        $superadminIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'superadmin'))
            ->pluck('id')->toArray();

        if (! empty($superadminIds)) {
            Notifikasi::kirimKeBanyak(
                $superadminIds,
                'Tiket Baru: ' . $this->judul,
                Auth::user()->nama . ' mengirimkan ' . match($this->kategori) {
                    'kendala_menu' => 'laporan kendala menu',
                    'usulan'       => 'usulan pengembangan',
                    'pertanyaan'   => 'pertanyaan',
                    default        => 'laporan',
                } . '.',
                'peringatan',
                route('admin.tiket.index')
            );
        }

        $this->terkirim = true;
    }

    public function kirimLagi(): void
    {
        $this->reset(['judul', 'isi', 'menuTerkait']);
        $this->kategori  = 'pertanyaan';
        $this->prioritas = 'sedang';
        $this->terkirim  = false;
    }

    public function render()
    {
        return view('livewire.kirim-tiket');
    }
}
