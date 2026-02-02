<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoftwareLicense extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'key',
        'vendor',
        'start_date',
        'expiration_date',
        'type',
        'total_slots',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expiration_date' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function collaborators()
    {
        return $this->belongsToMany(Collaborator::class, 'license_collaborator');
    }

    public function equipment()
    {
        return $this->belongsToMany(Equipment::class, 'equipment_software_license');
    }
}

