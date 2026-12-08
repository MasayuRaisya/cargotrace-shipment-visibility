<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    protected $fillable = ['name', 'code', 'contact_email', 'is_active'];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}