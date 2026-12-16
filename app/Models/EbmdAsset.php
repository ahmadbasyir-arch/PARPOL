<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbmdAsset extends Model
{
    protected $fillable = [
        'name',
        'asset_code',
        'category',
        'location',
        'tax_due_date',
        'vehicle_type',
        'plate_number',
        'brand',
        'model',
        'asset_year',
        'chassis_number',
        'engine_number',
        'responsible_person',
        'condition_status',
    ];

    protected function casts(): array
    {
        return [
            'tax_due_date' => 'date',
        ];
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(EbmdMaintenance::class, 'asset_id');
    }

    public function fuelLogs(): HasMany
    {
        return $this->hasMany(EbmdFuelLog::class, 'asset_id');
    }

    public function vehicleTaxes(): HasMany
    {
        return $this->hasMany(EbmdVehicleTax::class, 'asset_id');
    }
}
