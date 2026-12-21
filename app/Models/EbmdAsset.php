<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EbmdAsset extends Model
{
    protected $fillable = [
        'name',
        'asset_code',
        'category',
        'location',
        'tax_due_date',
        'room_id',
        'inventory_number',
        'account_code',
        'register_number',
        'brand',
        'size',
        'material',
        'purchase_year',
        'factory_number',
        'model',
        'vehicle_type',
        'plate_number',
        'asset_year',
        'chassis_number',
        'engine_number',
        'bpkb_number',
        'origin',
        'acquisition_value',
        'notes',
        'location_code',
        'pemda_id',
        'responsible_person',
        'condition_status',
        'balance_status',
        'asset_type_code',
        'unit_name',
        'sub_unit_name',
        'combined_id',
        'balance_value',
        'type_id',
        'room_code',
        'acquisition_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tax_due_date' => 'date',
            'acquisition_date' => 'date',
            'acquisition_value' => 'decimal:2',
            'balance_value' => 'decimal:2',
            'is_active' => 'boolean',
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

    public function room(): BelongsTo
    {
        return $this->belongsTo(EbmdRoom::class, 'room_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(EbmdLoan::class, 'asset_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(EbmdDocument::class, 'asset_id');
    }

    public function responsibility(): HasOne
    {
        return $this->hasOne(EbmdAssetResponsibility::class, 'asset_id');
    }

    public function kirInspectionItems(): HasMany
    {
        return $this->hasMany(EbmdKirInspectionItem::class, 'asset_id');
    }
}
