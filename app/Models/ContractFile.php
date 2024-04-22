<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContractFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'contract_id',    
        'description',
        'file'
    ];

    protected function contract(): BelongsTo 
    {
        return $this->belonsgTo(Contract::class);
    }
}
