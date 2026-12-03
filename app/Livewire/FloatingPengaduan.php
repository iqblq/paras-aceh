<?php

namespace App\Livewire;

use App\Models\Notifikasi;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FloatingPengaduan extends Component
{
    public bool   $showPanel       = false;
    public string $view            = 'list'; // list | form | detail
    public string $infoMenu        = '';
    public string $kategori        = 'kendala_menu';
    public string $judul           = '';
    public string $penjelasan      = '';
    public string $prioritas       = 'rendah';
    public bool   $terkirim        = false;
    public ?int   $detailId        = null;
    public bool   $showRevisiForm  = false;
    public string $catatanRevisi   = '';

    public function bukaFormWithMenu(string $menuCtx): void
    {
        $this->reset(['judul', 'penjelasan', 'terkirim']);
        $this->infoMenu  = $menuCtx ?: 'Umum';
        $this->kategori  = 'kendala_menu';
        $this->prioritas = 'rendah';
        $this->view      = 'form';
    }

    public function bukaDetail(int $id): void
    {
        $tiket = Tiket::where('user_id', Auth::id())->findOrFail($id);
        $this->detailId       = $tiket->id;
        $this->view           = 'detail';
        $this->showRevisiForm = false;
        $this->catatanRevisi  = '';
    }

    public function kembali(): void
    {
        $this->view           = 'list';
        $this->detailId       = null;
        $this->terkirim       = false;
        $this->showRevisiForm = false;
        $this->catatanRevisi  = '';
    }

    public function tutup(): void
    {
        $this->showPanel      = false;
        $this->view           = 'list';
        $this->detailId       = null;
        $this->terkirim       = false;
        $this->showRevisiForm = false;
        $this->catatanRevisi  = '';
    }

    public function kirim(): void
    {
        $this->validate([
            'kategori'   => 'required|in:kendala_menu,usulan,pertanyaan,lainnya',
            'judul'      => 'required|string|min:5|max:150',
            'penjelasan' => 'required|string|min:10|max:2000',
            'prioritas'  => 'required|in:rendah,sedang,tinggi',
        ], [
            'judul.required'      => 'Judul wajib diisi.',
            'judul.min'           => 'Judul minimal 5 karakter.',
            'penjelasan.required' => 'Penjelasan wajib diisi.',
            'penjelasan.min'      => 'Penjelasan minimal 10 karakter.',
        ]);

        Tiket::create([
            'user_id'      => Auth::id(),
            'kategori'     => $this->kategori,
            'judul'        => $this->judul,
            'isi'          => $this->penjelasan,
            'menu_terkait' => $this->infoMenu ?: null,
            'prioritas'    => $this->prioritas,
            'status'       => 'baru',
        ]);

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

    // ── Feedback: Terima ─────────────────────────────────────────────
    public function terimaFeedback(int $id): void
    {
        $tiket = Tiket::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->findOrFail($id);

        $tiket->update([
            'status'             => 'ditutup',
            'persentase_progres' => 100,
            'feedback_action'    => 'diterima',
            'feedback_at'        => now(),
            'selesai_at'         => null,
            'auto_tutup_at'      => null,
        ]);

        $superadminIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'superadmin'))
            ->pluck('id')->toArray();

        if (! empty($superadminIds)) {
            Notifikasi::kirimKeBanyak(
                $superadminIds,
                'Feedback Diterima: ' . $tiket->judul,
                Auth::user()->nama . ' menerima tindak lanjut dan tiket "' . $tiket->judul . '" ditutup.',
                'sukses',
                route('admin.tiket.index')
            );
        }

        $this->view     = 'list';
        $this->detailId = null;
    }

    // ── Feedback: Minta Revisi ───────────────────────────────────────
    public function mintaRevisi(int $id): void
    {
        $this->validate([
            'catatanRevisi' => 'required|string|min:5|max:1000',
        ], [
            'catatanRevisi.required' => 'Catatan revisi wajib diisi.',
            'catatanRevisi.min'      => 'Catatan minimal 5 karakter.',
        ]);

        $tiket = Tiket::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->findOrFail($id);

        $tiket->update([
            'status'          => 'diproses',
            'feedback_user'   => $this->catatanRevisi,
            'feedback_action' => 'revisi',
            'feedback_at'     => now(),
            'selesai_at'      => null,
            'auto_tutup_at'   => null,
        ]);

        $superadminIds = User::whereHas('adminRole', fn ($q) => $q->where('role', 'superadmin'))
            ->pluck('id')->toArray();

        if (! empty($superadminIds)) {
            Notifikasi::kirimKeBanyak(
                $superadminIds,
                'Revisi Diminta: ' . $tiket->judul,
                Auth::user()->nama . ' meminta revisi untuk tiket "' . $tiket->judul . '": ' . $this->catatanRevisi,
                'peringatan',
                route('admin.tiket.index')
            );
        }

        $this->showRevisiForm = false;
        $this->catatanRevisi  = '';
        $this->view           = 'list';
        $this->detailId       = null;
    }

    public function render()
    {
        // Lazy auto-tutup untuk tiket milik user ini yang kadaluarsa
        Tiket::autoTutup();

        $tikets = Tiket::where('user_id', Auth::id())
            ->latest()
            ->get();

        $detail = $this->detailId
            ? Tiket::where('user_id', Auth::id())->find($this->detailId)
            : null;

        $aktifCount = Tiket::where('user_id', Auth::id())
            ->whereIn('status', ['baru', 'diproses', 'selesai'])
            ->count();

        $menungguFeedback = Tiket::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->whereNull('feedback_action')
            ->count();

        return view('livewire.floating-pengaduan', compact('tikets', 'detail', 'aktifCount', 'menungguFeedback'));
    }
}
