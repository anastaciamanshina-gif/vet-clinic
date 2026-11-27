<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['fio', 'specialization'];

    public function services()
{
    return $this->belongsToMany(Service::class);
}
}
