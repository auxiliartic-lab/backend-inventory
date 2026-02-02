<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'address',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function collaborators()
    {
        return $this->hasMany(Collaborator::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}

