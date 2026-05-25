<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'province_id',
        'city_id',
        'district_id',
        'village_id',
        'detail'
    ];

    // relasi
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}