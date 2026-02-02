<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collaborator extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'site_id',
        'first_name',
        'last_name',
        'email',
        'area',
        'cargo',
        'sex',
        'is_active',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class, 'assigned_to');
    }

    public function licenses()
    {
        return $this->belongsToMany(SoftwareLicense::class, 'license_collaborator');
    }
}

