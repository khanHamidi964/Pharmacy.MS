<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    //
    protected $fillable = [
        'customer_id',
        'net_total',
        'invoice_date',
        'total_amount',
        
    ];
    public function customerName(){
        return $this->belongsTo(Customer::class , 'customer_id');
    }
}
