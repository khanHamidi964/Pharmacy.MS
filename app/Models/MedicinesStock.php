<?php

namespace App\Models;

use App\Models\Medicine;
use Illuminate\Database\Eloquent\Model;

class MedicinesStock extends Model
{
    //

    public function medicineName(){
        return $this->belongsTo(Medicine::class , 'medicine_id');
    }
}
