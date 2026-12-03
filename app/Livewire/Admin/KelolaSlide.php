<?php

namespace App\Livewire\Admin;

use App\Models\AuthSlide;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Slide Halaman Login')]
class KelolaSlide extends Component
{
    use WithFileUploads;

    public bool    $showForm       = false;
    public string  $judul          = '';
    public         $file;
    public ?int    $confirmDeleteId = null;

    public function mount(): void
    {
        $this->authorize('superadmin');
    }

    public function simpan(): void
    {
        $this->authorize('superadmin');

        $this->validate([
            'file'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'judul' => 'nullable|string|max:100',
        ], [
            'file.required' => 'Gambar wajib dipilih.',
            'file.image'    => 'File harus berupa gambar.',
            'file.mimes'    => 'Format yang didukung: JPG, PNG.',
            'file.max'      => 'Ukuran file maksimal 2 MB.',
            'judul.max'     => 'Judul maksimal 100 karakter.',
        ]);

        $filename = $this->file->store('', 'slides');
        $urutan   = (AuthSlide::max('urutan') ?? 0) + 1;

        AuthSlide::create([
            'judul'     => $this->judul !== '' ? $this->judul : null,
            'gambar'    => $filename,
            'urutan'    => $urutan,
            'is_active' => true,
        ]);

        $this->reset(['file', 'judul']);
        $this->showForm = false;
        $this->dispatch('notify', type: 'success', message: 'Slide berhasil ditambahkan.');
    }

    public function hapus(int $id): void
    {
        $this->authorize('superadmin');

        $slide = AuthSlide::findOrFail($id);
        Storage::disk('slides')->delete($slide->gambar);
        $slide->delete();

        $this->confirmDeleteId = null;
        $this->dispatch('notify', type: 'success', message: 'Slide berhasil dihapus.');
    }

    public function toggleActive(int $id): void
    {
        $this->authorize('superadmin');

        $slide = AuthSlide::findOrFail($id);
        $slide->update(['is_active' => ! $slide->is_active]);
    }

    public function naikUrutan(int $id): void
    {
        $this->authorize('superadmin');

        $slide = AuthSlide::findOrFail($id);
        $prev  = AuthSlide::where('urutan', '<', $slide->urutan)->orderByDesc('urutan')->first();

        if ($prev) {
            [$slide->urutan, $prev->urutan] = [$prev->urutan, $slide->urutan];
            $slide->save();
            $prev->save();
        }
    }

    public function turunUrutan(int $id): void
    {
        $this->authorize('superadmin');

        $slide = AuthSlide::findOrFail($id);
        $next  = AuthSlide::where('urutan', '>', $slide->urutan)->orderBy('urutan')->first();

        if ($next) {
            [$slide->urutan, $next->urutan] = [$next->urutan, $slide->urutan];
            $slide->save();
            $next->save();
        }
    }

    public function render()
    {
        return view('livewire.admin.kelola-slide', [
            'slides' => AuthSlide::orderBy('urutan')->get(),
        ]);
    }
}
