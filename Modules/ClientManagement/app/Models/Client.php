<?php

namespace Modules\ClientManagement\app\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Client Eloquent Model.
 */
class Client extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'clients';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'employee_count',
        'address',
        'project_budget',
        'service_charge',
        'discount_value',
        'final_project_value',
    ];

    /**
     * Attribute type casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'employee_count'      => 'integer',
        'project_budget'      => 'float',
        'service_charge'      => 'float',
        'discount_value'      => 'float',
        'final_project_value' => 'float',
    ];
}