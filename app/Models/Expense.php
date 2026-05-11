<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    //
    protected $table = 'expenses';
    protected $fillable = [
        'user_id',
        'name',
        'amount',
        'category',
        'description',
    ];

}
