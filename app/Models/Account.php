<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\RoutesNotifications;

class Account extends Authenticatable implements MustVerifyEmail
{
    use RoutesNotifications;

    protected $table = 'accounts';

    protected $primaryKey = 'account_id';

    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'email',
        'email_verified_at',
        'phone_number',
        'university',
        'nim',
        'ktm',
        'profile_photo',
        'linkedin_url',
        'password',
        'role',
        'verification_status',
        'rejection_reason',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPendingAdminVerification(): bool
    {
        return ($this->verification_status ?? 'approved') === 'pending';
    }

    public function isRejectedByAdmin(): bool
    {
        return ($this->verification_status ?? 'approved') === 'rejected';
    }

    public function isApprovedByAdmin(): bool
    {
        return ($this->verification_status ?? 'approved') === 'approved';
    }

    /**
     * Build 1-2 uppercase initials from the account holder's full name.
     */
    public function initials(): string
    {
        $initials = collect(explode(' ', trim((string) $this->full_name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'TM';
    }

    /**
     * Determine whether the profile photo file exists on local or shared database storage.
     */
    public function hasProfilePhoto(): bool
    {
        return StoredFile::exists($this->profile_photo, ['public', 'local']);
    }

    /**
     * Return the application route URL for serving the profile photo, or null when unavailable.
     */
    public function profilePhotoUrl(): ?string
    {
        if (! $this->hasProfilePhoto()) {
            return null;
        }

        return route('profiles.photo', [
            'account' => $this->account_id,
            'v' => substr(md5((string) $this->profile_photo), 0, 10),
        ]);
    }

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'account_id', 'account_id');
    }

    public function joinRequests(): HasMany
    {
        return $this->hasMany(JoinRequest::class, 'account_id', 'account_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'account_id', 'account_id');
    }
}
