<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'site_id',
        'assigned_to',
        'type',
        'brand',
        'model',
        'serial_number',
        'status',
        'location',
        'purchase_date',
        'processor',
        'ram',
        'storage',
        'os',
        'peripheral_type',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function assignee()
    {
        return $this->belongsTo(Collaborator::class, 'assigned_to');
    }

    public function licenses()
    {
        return $this->belongsToMany(SoftwareLicense::class, 'equipment_software_license');
    }

    public function history()
    {
        return $this->hasMany(EquipmentHistory::class);
    }

    public function maintenance()
    {
        return $this->hasMany(MaintenanceRecord::class);
    }
}

