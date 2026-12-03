<?php

namespace App\Livewire\Admin;

use App\Models\AppVersion;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Manajemen Versi')]
class KelolaVersi extends Component
{
    public string $jenisUpdate = 'bug';
    public string $keterangan  = '';

    public ?int $editingId        = null;
    public string $editKeterangan = '';

    public function mount(): void
    {
        $this->authorize('superadmin');
    }

    public function tambah(): void
    {
        $this->authorize('superadmin');
        $this->validate(['keterangan' => 'required|string|max:255']);

        $current = AppVersion::orderByDesc('id')->first();
        $major   = $current?->major ?? 1;
        $minor   = $current?->minor ?? 0;
        $patch   = $current?->patch ?? 0;

        if ($this->jenisUpdate === 'bug') {
            $patch++;
        } elseif ($this->jenisUpdate === 'modul') {
            $minor++;
            $patch = 0;
        } else {
            $major++;
            $minor = 0;
            $patch = 0;
        }

        AppVersion::create([
            'major'      => $major,
            'minor'      => $minor,
            'patch'      => $patch,
            'jenis'      => $this->jenisUpdate,
            'keterangan' => trim($this->keterangan),
        ]);

        $this->keterangan  = '';
        $this->jenisUpdate = 'bug';
        $this->dispatch('notify', type: 'success', message: 'Versi baru berhasil ditambahkan.');
        $this->dispatch('version-current-changed', major: $major, minor: $minor, patch: $patch);
    }

    public function hapus(int $id): void
    {
        $this->authorize('superadmin');

        $latest = AppVersion::orderByDesc('id')->first();
        if (! $latest || $latest->id !== $id) {
            $this->dispatch('notify', type: 'error', message: 'Hanya versi terbaru yang dapat dihapus.');
            return;
        }

        $initialId = AppVersion::min('id');
        if ($latest->id === $initialId) {
            $this->dispatch('notify', type: 'error', message: 'Versi awal v1.0.0 tidak dapat dihapus.');
            return;
        }

        $latest->delete();

        $newLatest = AppVersion::orderByDesc('id')->first();
        $this->dispatch('notify', type: 'success', message: 'Versi dihapus.');
        $this->dispatch('version-current-changed',
            major: $newLatest->major,
            minor: $newLatest->minor,
            patch: $newLatest->patch,
        );
    }

    public function startEdit(int $id): void
    {
        $version              = AppVersion::findOrFail($id);
        $this->editingId      = $id;
        $this->editKeterangan = $version->keterangan ?? '';
    }

    public function saveEdit(): void
    {
        $this->authorize('superadmin');
        $this->validate(['editKeterangan' => 'required|string|max:255']);

        AppVersion::findOrFail($this->editingId)->update(['keterangan' => trim($this->editKeterangan)]);

        $this->editingId      = null;
        $this->editKeterangan = '';
        $this->dispatch('notify', type: 'success', message: 'Keterangan versi diperbarui.');
    }

    public function cancelEdit(): void
    {
        $this->editingId      = null;
        $this->editKeterangan = '';
    }

    public function render()
    {
        $versions   = AppVersion::orderByDesc('id')->get();
        $latestId   = $versions->first()?->id;
        $initialId  = AppVersion::min('id');

        return view('livewire.admin.kelola-versi', compact('versions', 'latestId', 'initialId'));
    }
}
