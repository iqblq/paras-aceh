<?php

namespace App\Livewire\Admin;

use App\Models\Avatar;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
#[Title('Manajemen Avatar')]
class ManajemenAvatar extends Component
{
    use WithFileUploads;

    public $file;
    public string $gender      = 'laki';
    public string $umurMin     = '';
    public string $umurMax     = '';
    public bool   $isSilhouette = false;
    public bool   $showForm    = false;

    public function mount(): void
    {
        $this->authorize('any-admin');
    }

    public function updatedIsSilhouette(): void
    {
        if ($this->isSilhouette) {
            $this->umurMin = '';
            $this->umurMax = '';
        }
    }

    public function simpan(): void
    {
        $this->authorize('any-admin');

        $rules = [
            'file'   => 'required|image|mimes:jpg,jpeg,png,svg|max:512',
            'gender' => 'required|in:laki,perempuan',
        ];

        if (! $this->isSilhouette) {
            $rules['umurMin'] = 'required|integer|min:1|max:99';
            $rules['umurMax'] = 'required|integer|min:1|max:99|gte:umurMin';
        }

        $this->validate($rules, [
            'file.required'   => 'File avatar wajib dipilih.',
            'file.image'      => 'File harus berupa gambar.',
            'file.mimes'      => 'Format yang didukung: JPG, PNG, SVG.',
            'file.max'        => 'Ukuran file maksimal 512 KB.',
            'gender.required' => 'Gender wajib dipilih.',
            'umurMin.required' => 'Usia minimum wajib diisi.',
            'umurMax.required' => 'Usia maksimum wajib diisi.',
            'umurMax.gte'     => 'Usia maksimum harus >= usia minimum.',
        ]);

        $filename = $this->file->store('', 'avatars');

        Avatar::create([
            'filename'     => $filename,
            'gender'       => $this->gender,
            'umur_min'     => $this->isSilhouette ? null : (int) $this->umurMin,
            'umur_max'     => $this->isSilhouette ? null : (int) $this->umurMax,
            'is_silhouette' => $this->isSilhouette,
        ]);

        $this->reset(['file', 'umurMin', 'umurMax', 'isSilhouette']);
        $this->gender   = 'laki';
        $this->showForm = false;
        $this->dispatch('notify', type: 'success', message: 'Avatar berhasil ditambahkan.');
    }

    public function hapus(int $id): void
    {
        $this->authorize('any-admin');

        $avatar = Avatar::findOrFail($id);

        // Jangan hapus jika masih dipakai user
        if ($avatar->users()->exists()) {
            $this->dispatch('notify', type: 'error', message: 'Avatar tidak bisa dihapus karena masih dipakai user.');
            return;
        }

        Storage::disk('avatars')->delete($avatar->filename);
        $avatar->delete();

        $this->dispatch('notify', type: 'success', message: 'Avatar berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.manajemen-avatar', [
            'avatarLaki'      => Avatar::where('gender', 'laki')->orderBy('is_silhouette')->orderBy('umur_min')->get(),
            'avatarPerempuan' => Avatar::where('gender', 'perempuan')->orderBy('is_silhouette')->orderBy('umur_min')->get(),
        ]);
    }
}
