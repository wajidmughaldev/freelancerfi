<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incomes extends Model
{
    use HasFactory;
    protected $fillable = [
        'income_title',
        'income_amount',
        'income_date',
        'income_source',
        'income_notes',
        'user_id',
    ];

}
