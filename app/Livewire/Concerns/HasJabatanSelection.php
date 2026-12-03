<?php

namespace App\Livewire\Concerns;

use App\Models\Jabatan;
use App\Models\Kppn;
use Livewire\Attributes\Computed;

/**
 * Trait untuk form yang membutuhkan pemilihan jabatan bertingkat:
 * Kanwil → (Bagian/Bidang) → Subbag/Seksi/Jafung → Peran → Info
 *
 * Komponen yang menggunakan trait ini wajib punya state:
 *   $kantorTipe, $kanwilId, $kppnId,
 *   $bagianBidangId, $subUnitId, $peranId
 */
trait HasJabatanSelection
{
    // ── Reset cascades ─────────────────────────────────────────────

    public function resetJabatan(): void
    {
        $this->bagianBidangId = '';
        $this->subUnitId      = '';
        $this->peranId        = '';
    }

    public function updatedBagianBidangId(): void
    {
        $this->subUnitId = '';
        $this->peranId   = '';
    }

    public function updatedSubUnitId(): void
    {
        $this->peranId = '';

        // Jika yang dipilih Jafung, auto-set peranId
        if ($this->subUnitId) {
            $jabatan = Jabatan::find($this->subUnitId);
            if ($jabatan && $jabatan->kategori === 'fungsional') {
                $this->peranId = (string) $jabatan->id;
            }
        }
    }

    // ── Computed: tipe KPPN ────────────────────────────────────────

    #[Computed]
    public function kppnTipeKantor(): ?string
    {
        if (! $this->kppnId) return null;
        $kppn = Kppn::find($this->kppnId);
        return $kppn ? ($kppn->tipe === 'A1' ? 'kppn_a1' : 'kppn_a2') : null;
    }

    // ── Computed: opsi Bagian/Bidang (Kanwil saja) ────────────────

    #[Computed]
    public function bagianBidangOptions()
    {
        if ($this->kantorTipe !== 'kanwil') return collect();
        return Jabatan::where('tipe_kantor', 'kanwil')
            ->where('level', 2)
            ->orderBy('nama')
            ->get();
    }

    // ── Computed: opsi Subbag/Seksi/Jafung ────────────────────────

    #[Computed]
    public function subUnitOptions()
    {
        if ($this->kantorTipe === 'kanwil') {
            if (! $this->bagianBidangId) return collect();

            // Subbag/Seksi struktural di bawah Bagian/Bidang terpilih
            $struktural = Jabatan::where('parent_id', $this->bagianBidangId)
                ->where('kategori', 'struktural')
                ->orderBy('nama')
                ->get();

            // Jabatan Fungsional Kanwil
            $jafung = Jabatan::where('tipe_kantor', 'kanwil')
                ->where('kategori', 'fungsional')
                ->orderBy('nama')
                ->get();

            return $struktural->merge($jafung);
        }

        if ($this->kantorTipe === 'kppn' && $this->kppnTipeKantor()) {
            // Subbag/Seksi level-2 struktural untuk tipe KPPN ini
            $struktural = Jabatan::where('tipe_kantor', $this->kppnTipeKantor())
                ->where('level', 2)
                ->where('kategori', 'struktural')
                ->orderBy('nama')
                ->get();

            // Jabatan Fungsional untuk tipe KPPN ini
            $jafung = Jabatan::where('tipe_kantor', $this->kppnTipeKantor())
                ->where('kategori', 'fungsional')
                ->orderBy('nama')
                ->get();

            return $struktural->merge($jafung);
        }

        return collect();
    }

    // ── Computed: apakah subUnit yang dipilih adalah Jafung ────────

    #[Computed]
    public function subUnitIsJafung(): bool
    {
        if (! $this->subUnitId) return false;
        $jabatan = Jabatan::find($this->subUnitId);
        return $jabatan && $jabatan->kategori === 'fungsional';
    }

    // ── Computed: opsi Peran ───────────────────────────────────────

    #[Computed]
    public function peranOptions()
    {
        // Jika subUnit adalah Jafung, tidak perlu Peran dropdown
        if ($this->subUnitIsJafung) return collect();

        // Tidak ada subUnit dipilih → peran otomatis (tidak perlu dropdown)
        if (! $this->subUnitId) return collect();

        $tipeKantor = $this->kantorTipe === 'kanwil' ? 'kanwil' : $this->kppnTipeKantor();
        if (! $tipeKantor) return collect();

        // Kepala Subbag/Seksi (jabatan subUnit terpilih itu sendiri)
        $kepala = Jabatan::where('id', $this->subUnitId)->get();

        // Pelaksana untuk kantor ini
        $pelaksana = Jabatan::where('tipe_kantor', $tipeKantor)
            ->where('nama', 'Pelaksana')
            ->get();

        // Jafung untuk kantor ini
        $jafung = Jabatan::where('tipe_kantor', $tipeKantor)
            ->where('kategori', 'fungsional')
            ->orderBy('nama')
            ->get();

        return $kepala->merge($pelaksana)->merge($jafung);
    }

    // ── Computed: jabatan_id dan unit_id final ─────────────────────

    #[Computed]
    public function finalJabatanId(): ?int
    {
        if ($this->peranId) return (int) $this->peranId;

        // Auto-determine when no peran dropdown shown
        if ($this->kantorTipe === 'kanwil') {
            if (! $this->bagianBidangId) {
                return Jabatan::where('tipe_kantor', 'kanwil')->where('level', 1)->value('id');
            }
            if (! $this->subUnitId) {
                return (int) $this->bagianBidangId;
            }
        }

        if ($this->kantorTipe === 'kppn' && $this->kppnTipeKantor()) {
            if (! $this->subUnitId) {
                return Jabatan::where('tipe_kantor', $this->kppnTipeKantor())->where('level', 1)->value('id');
            }
        }

        return null;
    }

    #[Computed]
    public function finalUnitId(): ?int
    {
        $peran = $this->peranId ? Jabatan::find($this->peranId) : null;
        if (! $peran) return null;

        // Pelaksana → unit_id = Ka.Subbag/Seksi yang dipilih
        if ($peran->nama === 'Pelaksana' && $this->subUnitId) {
            return (int) $this->subUnitId;
        }

        // Jafung → unit_id = induk struktural tempat mereka bekerja
        if ($peran->kategori === 'fungsional') {
            // Path B: Jafung dipilih sebagai peran di bawah Ka.Seksi tertentu
            // (subUnitId = Ka.Seksi, berbeda dengan peranId = Jafung jabatan)
            if ($this->subUnitId && $this->subUnitId != $this->peranId) {
                return (int) $this->subUnitId; // Ka.Seksi sebagai induk
            }

            // Path A Kanwil: Jafung dipilih langsung sebagai subUnit di bawah Bagian/Bidang
            // (subUnitId == peranId, bagianBidangId = Ka.Bid)
            if ($this->bagianBidangId && $this->kantorTipe === 'kanwil') {
                return (int) $this->bagianBidangId; // Ka.Bid sebagai induk
            }
        }

        return null;
    }

    // ── Computed: info box jabatan lengkap ─────────────────────────

    #[Computed]
    public function infoJabatan(): ?string
    {
        $jabatanId = $this->finalJabatanId;
        if (! $jabatanId) return null;

        $jabatan = Jabatan::with('parent')->find($jabatanId);
        if (! $jabatan) return null;

        $parts = [];

        // Peran/jabatan
        if ($jabatan->nama === 'Pelaksana' && $this->subUnitId) {
            $unit = Jabatan::find($this->subUnitId);
            $parts[] = 'Pelaksana ' . ($unit?->unit_nama ?? '');
        } else {
            $parts[] = $jabatan->nama;
        }

        // Konteks Bagian/Bidang (untuk jabatan level 3 Kanwil)
        if ($jabatan->parent) {
            $parts[] = $jabatan->parent->unit_nama;
        } elseif ($this->bagianBidangId && $this->kantorTipe === 'kanwil') {
            $bidang = Jabatan::find($this->bagianBidangId);
            if ($bidang) $parts[] = $bidang->unit_nama;
        }

        // Nama kantor
        if ($this->kantorTipe === 'kanwil' && $this->kanwilId) {
            $kanwil = \App\Models\Kanwil::find($this->kanwilId);
            if ($kanwil) $parts[] = $kanwil->nama;
        } elseif ($this->kantorTipe === 'kppn' && $this->kppnId) {
            $kppn = Kppn::find($this->kppnId);
            if ($kppn) $parts[] = 'Kantor Pelayanan Perbendaharaan Negara ' . str_replace('KPPN ', '', $kppn->nama);
        }

        return implode(', ', array_filter($parts));
    }
}
