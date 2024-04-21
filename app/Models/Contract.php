<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'client_id',
        'company_id',
        'department_id',
        'number',
        'scope',  
        'start_at',
        'expire_at',
        'signed_at',
        'contact',
        'telephone',
        'email',
        'observation',
        'file',
        'type'
    ];

    protected function startAt(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('d/m/Y') : '',
            set: fn (string|null $value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : null
        );
    }

    protected function expireAt(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('d/m/Y') : '',
            set: fn (string|null $value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : null
        );
    }

    protected function signedAt(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('d/m/Y') : '',
            set: fn (string|null $value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : null
        );
    }

    /**
     * Get the user associated with the contract.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Get the client associated with the contract.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    /**
     * Get the company associated with the contract.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    /**
     * Get the department associated with the contract.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class)->withTrashed();
    }

     /**
     * Get the files associated with the contract.
     */
    public function files(): HasMany
    {
        return $this->belongsTo(ContractFile::class);
    }
}

