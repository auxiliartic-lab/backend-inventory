<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
        'logo',
    ];

    public function sites()
    {
        return $this->hasMany(Site::class);
    }

    public function collaborators()
    {
        return $this->hasMany(Collaborator::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }

    public function licenses()
    {
        return $this->hasMany(SoftwareLicense::class);
    }
}

