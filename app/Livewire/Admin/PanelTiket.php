<?php

namespace App\Livewire\Admin;

use App\Models\Notifikasi;
use App\Models\Tiket;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Panel Pengaduan & Usulan')]
class PanelTiket extends Component
{
    use WithPagination;

    #[Url] public string $filterStatus   = '';
    #[Url] public string $filterKategori = '';

    // Modal detail (readonly)
    public ?int $viewId = null;

    // Modal tindak lanjut
    public ?int    $editId            = null;
    public string  $editKeterangan    = '';
    public string  $editStatus        = 'diproses';
    public int     $editProgres       = 0;
    public string  $editDeadline      = '';
    public string  $editPrioritasAdmin = '';

    public function mount(): void
    {
        /** @var \App\Models\User $a */
        $a = Auth::user();
        if (! $a->isSuperadmin()) abort(403);
    }

    // ── Detail ──────────────────────────────────────────────────────
    public function bukaDetail(int $id): void
    {
        $this->viewId = $id;
    }

    public function tutupDetail(): void
    {
        $this->viewId = null;
    }

    // ── Tindak Lanjut ───────────────────────────────────────────────
    public function bukaEdit(int $id): void
    {
        $tiket = Tiket::findOrFail($id);
        if ($tiket->status === 'ditutup') return;

        $validStatus = ['diproses', 'selesai', 'ditutup'];

        $this->editId             = $id;
        $this->editKeterangan     = $tiket->balasan ?? '';
        $this->editStatus         = in_array($tiket->status, $validStatus) ? $tiket->status : 'diproses';
        $this->editProgres        = $tiket->persentase_progres;
        $this->editDeadline       = $tiket->deadline?->format('Y-m-d') ?? '';
        $this->editPrioritasAdmin = $tiket->prioritas_admin ?? '';
        $this->viewId             = null;
    }

    public function tutupEdit(): void
    {
        $this->editId = null;
    }

    public function simpanEdit(): void
    {
        $this->validate([
            'editKeterangan'    => 'nullable|string|max:3000',
            'editStatus'        => 'required|in:diproses,selesai,ditutup',
            'editProgres'       => 'required|integer|min:0|max:100',
            'editDeadline'      => 'nullable|date',
            'editPrioritasAdmin' => 'nullable|in:rendah,sedang,tinggi',
        ], [
            'editKeterangan.max' => 'Keterangan maksimal 3000 karakter.',
            'editProgres.min'    => 'Progres minimal 0.',
            'editProgres.max'    => 'Progres maksimal 100.',
        ]);

        $tiket     = Tiket::findOrFail($this->editId);
        $isSelesai = $this->editStatus === 'selesai';
        $isDitutup = $this->editStatus === 'ditutup';
        $progres   = ($isSelesai || $isDitutup) ? 100 : $this->editProgres;

        $data = [
            'prioritas_admin'    => $this->editPrioritasAdmin ?: null,
            'status'             => $this->editStatus,
            'persentase_progres' => $progres,
            'balasan'            => $this->editKeterangan ?: null,
            'ditangani_oleh'     => Auth::id(),
            'dibalas_at'         => $this->editKeterangan ? now() : $tiket->dibalas_at,
        ];

        if ($this->editStatus === 'diproses') {
            $data['deadline'] = $this->editDeadline ?: null;
        }

        if ($isSelesai) {
            $data['selesai_at']      = now();
            $data['auto_tutup_at']   = now()->addHours(72);
            $data['feedback_user']   = null;
            $data['feedback_action'] = null;
            $data['feedback_at']     = null;
        }

        if ($isDitutup) {
            $data['selesai_at']    = null;
            $data['auto_tutup_at'] = null;
        }

        $tiket->update($data);

        // Kirim notifikasi ke user pelapor
        $this->kirimNotifikasiUpdate($tiket, $isSelesai, $isDitutup, $progres);

        $this->editId = null;
        $this->dispatch('notify', type: 'success', message: 'Tindak lanjut berhasil disimpan.');
    }

    private function kirimNotifikasiUpdate(Tiket $tiket, bool $isSelesai, bool $isDitutup, int $progres): void
    {
        if ($isDitutup) {
            $judul = 'Tiket Ditutup: ' . $tiket->judul;
            $pesan = 'Tiket pengaduanmu telah ditutup oleh Superadmin.' .
                ($this->editKeterangan ? ' Keterangan: ' . $this->editKeterangan : '');
            $tipe  = 'info';
        } elseif ($isSelesai) {
            $auto = now()->addHours(72)->format('d M Y, H:i');
            $judul = 'Tindak Lanjut Selesai: ' . $tiket->judul;
            $pesan = 'Superadmin menyatakan tindak lanjut tiketmu selesai. Silakan berikan feedback sebelum ' . $auto . '. ' .
                ($this->editKeterangan ? 'Keterangan: ' . $this->editKeterangan : '');
            $tipe  = 'sukses';
        } else {
            $judul = 'Pembaruan Tiket: ' . $tiket->judul;
            $pesan = 'Tiket sedang ditindaklanjuti. Progres: ' . $progres . '%.';
            if ($this->editDeadline) {
                $pesan .= ' Target penyelesaian: ' . \Carbon\Carbon::parse($this->editDeadline)->format('d M Y') . '.';
            }
            if ($this->editKeterangan) {
                $pesan .= ' Keterangan: ' . $this->editKeterangan;
            }
            $tipe = 'info';
        }

        Notifikasi::kirim($tiket->user_id, $judul, $pesan, $tipe, route('dashboard'));
    }

    // ── Finalisasi (force close) ─────────────────────────────────────
    public function finalisasi(int $id): void
    {
        $tiket = Tiket::findOrFail($id);
        $tiket->update([
            'status'             => 'ditutup',
            'persentase_progres' => 100,
            'selesai_at'         => null,
            'auto_tutup_at'      => null,
            'ditangani_oleh'     => Auth::id(),
        ]);

        Notifikasi::kirim(
            $tiket->user_id,
            'Tiket Difinalisasi: ' . $tiket->judul,
            'Tiket pengaduanmu telah difinalisasi dan ditutup oleh Superadmin.',
            'info',
            route('dashboard')
        );

        $this->dispatch('notify', type: 'success', message: 'Tiket berhasil difinalisasi.');
    }

    public function render()
    {
        // Lazy auto-tutup tiket yang feedback-nya sudah kadaluarsa
        Tiket::autoTutup();

        $tikets = Tiket::with(['user.jabatan', 'user.kanwil', 'user.kppn', 'ditanganiOleh'])
            ->when($this->filterStatus,   fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterKategori, fn ($q) => $q->where('kategori', $this->filterKategori))
            ->orderByRaw("FIELD(status, 'baru', 'diproses', 'selesai', 'ditutup')")
            ->orderByRaw("FIELD(prioritas_admin, 'tinggi', 'sedang', 'rendah') DESC")
            ->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
            ->latest()
            ->paginate(20);

        $counts = [
            'baru'    => Tiket::where('status', 'baru')->count(),
            'diproses' => Tiket::where('status', 'diproses')->count(),
            'selesai'  => Tiket::where('status', 'selesai')->count(),
            'revisi'   => Tiket::where('status', 'diproses')->where('feedback_action', 'revisi')->count(),
        ];

        $viewTiket = $this->viewId
            ? Tiket::with(['user.jabatan', 'user.kanwil', 'user.kppn', 'ditanganiOleh'])->find($this->viewId)
            : null;

        return view('livewire.admin.panel-tiket', compact('tikets', 'counts', 'viewTiket'));
    }
}
