<?php

namespace App\Models;

use App\Models\Scopes\ClientsScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cnpj',
        'name',
        'contact',
        'email',
        'telephone',
        'cellphone',
        'city_id'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new ClientsScope);
    }

    /**
     * Get the city associated with the client.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class)->withTrashed();
    }

    /**
     * Get the user associated with the client.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get the credit analysis documents of the client.
     */
    public function credit_analysis_documents(): HasMany
    {
        return $this->hasMany(CreditAnalysisDocument::class);
    }
}
