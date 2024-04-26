<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'cellphone',
        'password',
        'dark_mode',
        'photo'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'dark_mode' => 'boolean'
    ];

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = Hash::make($password);
    }

    /**
     * The appends that should be displayed.
     *
     * @var array<string, string>
     */
    protected $appends = [
        'first_name',
        'last_name',
        'avatar'
    ];

    /**
     * Get First Name
     */
    public function getFirstNameAttribute(): String
    {
        $var = explode(' ', $this->name);
        return reset($var);
    }

    /**
     * Get Last Name 
     */
    public function getLastNameAttribute(): String
    {
        $var = explode(' ', $this->name);
        return end($var);
    }

    /**
     * Avatar photo from S3. 
     */
    public function getAvatarAttribute(): String
    {
        return $this->photo
            ? Storage::disk('s3')->temporaryUrl("profile/{$this->id}/{$this->photo}", now()->addMinutes(1440))
            : '/favicon.png';
    }

    /**
     * Get the clients associated with the user.
     */
    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }
}
