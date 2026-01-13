<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    public function events()
{
    return $this->hasMany(Event::class);
}

    /**
     * Guest records (when user is invited as a guest to events) - linked by email
     */
    public function guestRecords()
    {
        return $this->hasMany(Guest::class, 'email', 'email');
    }

    /**
     * Vendor records (when user is assigned as vendor to events)
     */
    public function vendorRecords()
    {
        return $this->hasMany(Vendor::class, 'user_id');
    }



    public function getAvatarUrlAttribute(): string
    {
        $disk = Storage::disk('public');

        if ($this->profile_photo_path && $disk->exists($this->profile_photo_path)) {
            return $disk->url($this->profile_photo_path);
        }

        $initials = collect(explode(' ', $this->name))
            ->filter()
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->join('');

        $fallbackText = $initials !== '' ? $initials : 'EP';

        return sprintf(
            'https://ui-avatars.com/api/?name=%s&background=0E1117&color=FFFFFF&size=128&length=2',
            urlencode($fallbackText)
        );
    }




}
