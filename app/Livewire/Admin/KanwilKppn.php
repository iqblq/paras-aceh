<?php

namespace App\Livewire\Admin;

use App\Models\Kanwil;
use App\Models\Kppn;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Data Kanwil & KPPN')]
class KanwilKppn extends Component
{
    // ── Form Kanwil ───────────────────────────────────────────────
    public string $namaKanwil    = '';
    public string $provinsiKanwil = '';
    public ?int   $editKanwilId  = null;

    // ── Form KPPN ─────────────────────────────────────────────────
    public ?int   $kanwilIdForKppn = null;
    public string $namaKppn        = '';
    public string $tipeKppn        = 'A1';
    public ?int   $editKppnId      = null;

    // ── Modal state ───────────────────────────────────────────────
    public bool $showKanwilModal = false;
    public bool $showKppnModal   = false;

    public function mount(): void
    {
        $this->authorize('superadmin');
    }

    // ── Kanwil ────────────────────────────────────────────────────

    public function bukaFormKanwil(?int $id = null): void
    {
        $this->resetErrorBag();
        $this->editKanwilId = $id;

        if ($id) {
            $kanwil = Kanwil::findOrFail($id);
            $this->namaKanwil     = $kanwil->nama;
            $this->provinsiKanwil = $kanwil->provinsi;
        } else {
            $this->namaKanwil     = '';
            $this->provinsiKanwil = '';
        }

        $this->showKanwilModal = true;
    }

    public function simpanKanwil(): void
    {
        $this->authorize('superadmin');

        $data = $this->validate([
            'namaKanwil'     => 'required|string|max:100',
            'provinsiKanwil' => 'required|string|max:100',
        ], [
            'namaKanwil.required'     => 'Nama Kanwil wajib diisi.',
            'provinsiKanwil.required' => 'Provinsi wajib diisi.',
        ]);

        if ($this->editKanwilId) {
            Kanwil::findOrFail($this->editKanwilId)->update([
                'nama'     => $data['namaKanwil'],
                'provinsi' => $data['provinsiKanwil'],
            ]);
            $this->dispatch('notify', type: 'success', message: 'Data Kanwil berhasil diperbarui.');
        } else {
            Kanwil::create([
                'nama'     => $data['namaKanwil'],
                'provinsi' => $data['provinsiKanwil'],
            ]);
            $this->dispatch('notify', type: 'success', message: 'Kanwil baru berhasil ditambahkan.');
        }

        $this->showKanwilModal = false;
    }

    // ── KPPN ──────────────────────────────────────────────────────

    public function bukaFormKppn(int $kanwilId, ?int $kppnId = null): void
    {
        $this->resetErrorBag();
        $this->kanwilIdForKppn = $kanwilId;
        $this->editKppnId      = $kppnId;

        if ($kppnId) {
            $kppn           = Kppn::findOrFail($kppnId);
            $this->namaKppn = $kppn->nama;
            $this->tipeKppn = $kppn->tipe;
        } else {
            $this->namaKppn = '';
            $this->tipeKppn = 'A1';
        }

        $this->showKppnModal = true;
    }

    public function simpanKppn(): void
    {
        $this->authorize('superadmin');

        $data = $this->validate([
            'namaKppn' => 'required|string|max:100',
            'tipeKppn' => 'required|in:A1,A2',
        ], [
            'namaKppn.required' => 'Nama KPPN wajib diisi.',
            'tipeKppn.required' => 'Tipe KPPN wajib dipilih.',
        ]);

        if ($this->editKppnId) {
            Kppn::findOrFail($this->editKppnId)->update([
                'nama' => $data['namaKppn'],
                'tipe' => $data['tipeKppn'],
            ]);
            $this->dispatch('notify', type: 'success', message: 'Data KPPN berhasil diperbarui.');
        } else {
            Kppn::create([
                'kanwil_id' => $this->kanwilIdForKppn,
                'nama'      => $data['namaKppn'],
                'tipe'      => $data['tipeKppn'],
            ]);
            $this->dispatch('notify', type: 'success', message: 'KPPN baru berhasil ditambahkan.');
        }

        $this->showKppnModal = false;
    }

    public function render()
    {
        return view('livewire.admin.kanwil-kppn', [
            'kanwils' => Kanwil::withCount('kppns')->with('kppns')->orderBy('provinsi')->get(),
        ]);
    }
}
