<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['name'];

    public function getRouteKeyName()
    {
        return 'name';
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
