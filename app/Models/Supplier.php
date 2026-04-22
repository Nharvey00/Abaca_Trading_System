<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $primaryKey = 'supplier_id';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'address'
    ];

     public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'supplier_id', 'supplier_id');
    }
        
}
