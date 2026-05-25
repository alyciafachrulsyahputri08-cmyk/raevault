<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Address;
use App\Models\Transaction;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone'
    ];

    // relasi
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}