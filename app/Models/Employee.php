<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'employee_id';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'role',
    ];
/*
    public function orders()
    {
        return $this->hasMany(Order::class, 'employee_id', 'employee_id');
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'employee_id', 'employee_id');
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'employee_id', 'employee_id');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'employee_id', 'employee_id');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'employee_id', 'employee_id');
    }
*/
}