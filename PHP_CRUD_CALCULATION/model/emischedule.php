<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class emischedule extends Model
{
    protected $fillable = [
        'month' ,
        'interest_component',
        'principal_component',
        'remaining_principal',
    ];
}
