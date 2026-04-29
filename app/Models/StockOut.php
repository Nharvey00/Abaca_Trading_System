<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $primaryKey = 'stockout_id';
    protected $table = 'stock_outs';

    protected $fillable = [
        'inventory_id',
        'employee_id',
        'quantity_kg',
        'reason',
        'date',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id', 'inventory_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id');
    }
}