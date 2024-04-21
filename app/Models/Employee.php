<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string, date>
     */
    protected $fillable = [
        'name',
        'birthday',
        'maritial_status',
        'admission_date',
        'rg',
        'cpf',
        'salary',
        'contract',
        'email',
        'telephone',
        'cellphone',
        'address',
        'city_id',
        'company_id',
        'manager_id',
        'department_id',
        'work_schedule_id',
        'is_manager',
        'surcharge',
        'trust_position',
        'additional',
        'emergency_contact',
        'emergency_telephone'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
    */
    protected $casts = [
        'is_manager' => 'boolean',
        'surcharge' => 'boolean',
        'trust_position' => 'boolean'
    ];

    protected function admissionDate(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('d/m/Y') : null,
            set: fn (string|null $value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : null
        );
    }

    protected function birthday(): Attribute
    {
        return Attribute::make(
            get: fn (string|null $value) => $value ? Carbon::parse($value)->format('d/m/Y') : null,
            set: fn (string|null $value) => $value ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d') : null
        );
    }

    protected function managerId(): Attribute
    {
        return Attribute::make(
            get: fn (int|null $value) => $value,
            set: fn (int|null $value) => !$this->is_manager ? $value : null
        );
    }

    public function scopeIsManager(Builder $query): void
    {
        $query->whereIsManager(1);
    }

    /**
     * Get the city associated with the employee.
    */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class)->withTrashed();
    }

    /**
     * Get the city associated with the employee.
    */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    /**
     * Get the manager associated with the employee.
    */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id', 'id')->withTrashed();
    }

    /**
     * Get the department associated with the employee.
    */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class)->withTrashed();
    }

     /**
     * Get the work schedule associated with the employee.
    */
    public function work_schedule(): BelongsTo
    {
        return $this->belongsTo(WorkSchedule::class)->withTrashed();
    }

    /**
     * Get the bank accounts associated with the employee.
    */
    public function bank_accounts(): HasMany
    {
        return $this->hasMany(BankAccount::class);
    }
}
