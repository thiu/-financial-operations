<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use HasFactory, SoftDeletes;

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'state_id'
    ];

    /**
     * Get the clients associated with the city.
     */
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class)->withTrashed();
    }

    /**
     * Get the state associated with the city.
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class)->withTrashed();
    }

}
