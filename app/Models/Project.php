<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['project_code', 'name', 'status', 'start_date', 'city_id'];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function getRouteKeyName()
    {
        return 'project_code';
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
