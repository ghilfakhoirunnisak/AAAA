<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles {
        HasRoles::checkPermissionTo as protected traitCheckPermissionTo;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::updating(function ($user) {
            if ($user->getOriginal('email') === 'superadmin@gmail.com') {
                throw new \Exception('Data Superadmin tidak dapat diubah!');
            }
        });

        static::deleting(function ($user) {
            if ($user->email === 'superadmin@gmail.com') {
                throw new \Exception('Akun Superadmin tidak dapat dihapus!');
            }
        });
    }

    public function dosen()
    {
        return $this->hasOne(Dosen::class, 'user_id');
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class, 'user_id');
    }

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'user_id');
    }

    /**
     * Scope permission checks to only the user's currently active role (set via the
     * role switcher in the header) when they hold more than one role, instead of the
     * union of every role they have. Super-Admin and single-role users are unaffected.
     *
     * This overrides Spatie's HasPermissions::checkPermissionTo(), the exact method its
     * own Gate::before callback calls, so the behavior is guaranteed regardless of
     * service-provider boot order.
     */
    public function checkPermissionTo($permission, ?string $guardName = null): bool
    {
        if ($this->hasRole('Super-Admin')) {
            return $this->traitCheckPermissionTo($permission, $guardName);
        }

        $roleNames = $this->getRoleNames();
        if ($roleNames->count() <= 1) {
            return $this->traitCheckPermissionTo($permission, $guardName);
        }

        $activeRoleName = session('active_role');
        if (!$activeRoleName || !$roleNames->contains($activeRoleName)) {
            $activeRoleName = $roleNames->first();
        }

        $activeRole = \Spatie\Permission\Models\Role::where('name', $activeRoleName)->first();
        if (!$activeRole) {
            return false;
        }

        try {
            return $activeRole->hasPermissionTo($permission, $guardName);
        } catch (\Spatie\Permission\Exceptions\PermissionDoesNotExist $e) {
            return false;
        }
    }
}
