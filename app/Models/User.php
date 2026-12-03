<?php

namespace App\Models;

use App\Models\MtlPermission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;

    protected $fillable = [
        'tipe', 'nip', 'email_prefix', 'email_domain', 'nik', 'username',
        'nama', 'hp', 'kanwil_id', 'kppn_id', 'jabatan_id',
        'avatar_id', 'unit_id', 'password', 'is_first_login', 'status', 'created_by',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'       => 'hashed',
            'is_first_login' => 'boolean',
        ];
    }

    // Property cache untuk optimasi query permission MTL
    protected ?MtlPermission $cachedMtlPermission = null;
    protected bool $mtlPermissionLoaded = false;

    // ── Accessor ──────────────────────────────────────────────────

    public function getEmailAttribute(): ?string
    {
        return $this->email_prefix ? $this->email_prefix . ($this->email_domain ?? '@kemenkeu.go.id') : null;
    }

    /** Usia diekstrak dari NIP (digit 1-8) atau NIK (digit 7-12) */
    public function getUsiaAttribute(): ?int
    {
        if ($this->tipe === 'asn' && $this->nip && strlen($this->nip) >= 8) {
            $tahunLahir = (int) substr($this->nip, 0, 4);
            return now()->year - $tahunLahir;
        }

        if ($this->tipe === 'sekretaris' && $this->nik && strlen($this->nik) >= 12) {
            $tahun2digit = (int) substr($this->nik, 10, 2);
            $tahunLahir  = $tahun2digit > (now()->year % 100) ? 1900 + $tahun2digit : 2000 + $tahun2digit;
            return now()->year - $tahunLahir;
        }

        return null;
    }

    /** Gender diekstrak dari NIP (digit 15) atau NIK (digit 7) */
    public function getGenderAttribute(): ?string
    {
        if ($this->tipe === 'asn' && $this->nip && strlen($this->nip) >= 15) {
            return $this->nip[14] === '1' ? 'laki' : 'perempuan';
        }

        if ($this->tipe === 'sekretaris' && $this->nik && strlen($this->nik) >= 7) {
            $digit7 = (int) $this->nik[6];
            return $digit7 <= 40 ? 'laki' : 'perempuan';
        }

        return null;
    }

    // ── Relasi ────────────────────────────────────────────────────

    public function kanwil(): BelongsTo
    {
        return $this->belongsTo(Kanwil::class);
    }

    public function kppn(): BelongsTo
    {
        return $this->belongsTo(Kppn::class);
    }

    public function kantor(): Kanwil|Kppn|null
    {
        return $this->kanwil ?? $this->kppn;
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'unit_id');
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Avatar::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function jabatanTambahan(): HasMany
    {
        return $this->hasMany(UserJabatanTambahan::class);
    }

    public function adminRole(): HasOne
    {
        return $this->hasOne(AdminRole::class);
    }

    public function registrationRequest(): HasOne
    {
        return $this->hasOne(RegistrationRequest::class);
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function notifikasiBelumDibaca(): HasMany
    {
        return $this->hasMany(Notifikasi::class)->whereNull('dibaca_at');
    }

    // ── Helper Role & Permissions ─────────────────────────────────

    public function isSuperadmin(): bool
    {
        return $this->adminRole?->role === 'superadmin';
    }

    public function isAdminKanwil(): bool
    {
        return $this->adminRole?->role === 'admin_kanwil';
    }

    public function isAdminKppn(): bool
    {
        return $this->adminRole?->role === 'admin_kppn';
    }

    public function isAdmin(): bool
    {
        return $this->adminRole !== null;
    }

    public function isSekretaris(): bool
    {
        return $this->tipe === 'sekretaris';
    }

    public function semuaJabatanIds()
    {
        return collect([$this->jabatan_id])
            ->merge($this->jabatanTambahan()->pluck('jabatan_id'))
            ->filter()
            ->unique();
    }

    public function mtlPermission(): ?MtlPermission
    {
        if (!$this->mtlPermissionLoaded) {
            $this->cachedMtlPermission = MtlPermission::whereIn(
                'jabatan_id',
                $this->semuaJabatanIds()
            )->first();
            $this->mtlPermissionLoaded = true;
        }

        return $this->cachedMtlPermission;
    }

    /**
     * Otorisasi Hak Akses MTL (Dengan Superadmin Fallback)
     */
    public function canCreateMtl(): bool
    {
        if ($this->isSuperadmin()) return true;
        return $this->mtlPermission()?->can_create ?? false;
    }

    public function canManageMtl(): bool
    {
        if ($this->isSuperadmin()) return true;
        return $this->mtlPermission()?->can_manage ?? false;
    }

    public function canViewAllMtl(): bool
    {
        if ($this->isSuperadmin()) return true;
        return $this->mtlPermission()?->can_view_all ?? false;
    }

    public function canAssignMtl(): bool
    {
        if ($this->isSuperadmin()) return true;
        return $this->mtlPermission()?->can_assign ?? false;
    }

    // ── Scope & Manajemen User ──────────────────────────────────────

    public function canManageUser(User $target): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        if ($this->isAdminKanwil()) {
            if ($target->kanwil_id && $target->kanwil_id === $this->kanwil_id) {
                return true;
            }
            if ($target->kppn_id && $target->kppn?->kanwil_id === $this->kanwil_id) {
                return true;
            }
            return false;
        }

        if ($this->isAdminKppn()) {
            return $target->kppn_id !== null && $target->kppn_id === $this->kppn_id;
        }

        return false;
    }

    public function manageableKanwilIds(): array
    {
        if ($this->isSuperadmin()) {
            return Kanwil::pluck('id')->all();
        }
        if ($this->isAdminKanwil()) {
            return [$this->kanwil_id];
        }
        return [];
    }

    public function manageableKppnIds(): array
    {
        if ($this->isSuperadmin()) {
            return Kppn::pluck('id')->all();
        }
        if ($this->isAdminKanwil()) {
            return Kppn::where('kanwil_id', $this->kanwil_id)->pluck('id')->all();
        }
        if ($this->isAdminKppn()) {
            return [$this->kppn_id];
        }
        return [];
    }

    public function scopeManageableBy(Builder $query, User $manager): void
    {
        if ($manager->isSuperadmin()) {
            return;
        }

        if ($manager->isAdminKanwil()) {
            $kppnIds = Kppn::where('kanwil_id', $manager->kanwil_id)->pluck('id');
            $query->where(function (Builder $q) use ($manager, $kppnIds) {
                $q->where('kanwil_id', $manager->kanwil_id)
                    ->orWhereIn('kppn_id', $kppnIds);
            });
            return;
        }

        if ($manager->isAdminKppn()) {
            $query->where('kppn_id', $manager->kppn_id);
            return;
        }

        $query->whereRaw('0 = 1');
    }

    // ── Spatie Activitylog ────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama', 'tipe', 'nip', 'nik', 'username', 'email_prefix', 'hp', 'jabatan_id', 'status'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }
}