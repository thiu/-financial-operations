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
     * Get the rg`s and rne`s for credit analysis of the client.
     */
    public function credit_analysis_document(): HasMany
    {
        return $this->hasMany(CreditAnalysisDocument::class);
    }

    /**
     * S3 for RGs and RNEs Documents
     */
    public function getRgRneAttribute()
    {
        $arr = [];
        foreach($this->credit_analysis_document->where('category', 'rg_rne') as $file) {
            array_push($arr, [
                'id' => $file->id, 
                'url' => Storage::disk('s3')
                            ->temporaryUrl("{$this->id}/documents/credit-analysis/rg_rne/{$file->file}", now()->addMinutes(1440))
            ]);
        }
        return $arr;
    }

     /**
     * S3 for Residential Proof
     */
    public function getResidentialProofAttribute()
    {
        $arr = [];
        foreach($this->credit_analysis_document->where('category', 'residential_proof') as $file) {
            array_push($arr, [
                'id' => $file->id, 
                'url' => Storage::disk('s3')
                            ->temporaryUrl("{$this->id}/documents/credit-analysis/residential_proof/{$file->file}", now()->addMinutes(1440))
            ]);
        }
        return $arr;
    }

     /**
     * S3 for Residential Proof
     */
    public function getCivilStatusAttribute()
    {
        $arr = [];
        foreach($this->credit_analysis_document->where('category', 'civil_status') as $file) {
            array_push($arr, [
                'id' => $file->id, 
                'url' => Storage::disk('s3')
                            ->temporaryUrl("{$this->id}/documents/credit-analysis/civil_status/{$file->file}", now()->addMinutes(1440))
            ]);
        }
        return $arr;
    }
    
}
