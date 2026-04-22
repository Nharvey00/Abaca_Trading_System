<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $primaryKey = 'inventory_id';
    protected $table = 'inventory';

    protected $fillable = [
        'abaca_type',
        'current_stock_kg',
    ];

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'inventory_id', 'inventory_id');
    }
/*
    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'inventory_id', 'inventory_id');
    }
*/
}
