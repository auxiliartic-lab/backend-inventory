<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'equipment_id',
        'date',
        'title',
        'description',
        'severity',
        'status',
        'technician',
        'resolution_details',
        'resolution_date',
        'delivery_status',
        'attachments',
    ];

    protected $casts = [
        'date' => 'date',
        'resolution_date' => 'date',
        'attachments' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}

