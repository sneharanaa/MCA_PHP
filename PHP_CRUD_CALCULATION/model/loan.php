<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class loan extends Model
{
    protected $fillable = [
        'cname' ,
        'loanamt',
        'interestrate',
        'tenure',
        'processingfee',
        'loanstartdate',
    ];
}
