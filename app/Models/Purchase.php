<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    protected function supplierName(){
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
