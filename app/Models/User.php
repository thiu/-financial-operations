<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Config;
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
        'password',
        'dark_mode',
        'photo',
        'avatar'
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
        $this->attributes['password'] = bcrypt($password);
    }

    /**
     * The appends that should be displayed.
     *
     * @var array<string, string>
     */
    protected $appends = [
        'first_name',
        'last_name',
        's3_signed_photo'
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
     * Signed Photo on AWS S3. 
     */
    public function getS3SignedPhotoAttribute(): String
    {
        if($this->photo) {
            $s3 = Storage::disk('s3');
            $client = $s3->getClient();
            $expiry = "86400 seconds";

            $command = $client->getCommand('GetObject', [
                'Bucket' => Config::get('app.aws_bucket'),
                'Key'    => "profile/{$this->id}/{$this->photo}"
            ]);
            $request = $client->createPresignedRequest($command, $expiry);
            return (string) $request->getUri();
        } else {
            return '/favicon.png';
        }
    }
}
