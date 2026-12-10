<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'price', 'category', 'image', 'description' ];

    public function doctors()
{
    return $this->belongsToMany(Doctor::class);
}
}
