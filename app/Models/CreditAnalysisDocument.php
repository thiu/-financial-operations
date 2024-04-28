<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class CreditAnalysisDocument extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'file',
        'category',
    ];

     /**
     * The appends that should be displayed.
     *
     * @var array<string, string>
     */
    protected $appends = [
        's3_path'
    ];

    /**
     * Get the client associated with the contract.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    /**
     * Get the S3 Path to the document.
     */
    protected function getS3PathAttribute(): String
    {
        return Storage::disk('s3')
                ->temporaryUrl(
                    "{$this->client_id}/documents/credit-analysis/{$this->category}/{$this->file}"
                    , now()->addMinutes(240)
                );
    }

}