<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cases extends Model
{
    protected $fillable =['title', 'description', 'is_solved'];
}
