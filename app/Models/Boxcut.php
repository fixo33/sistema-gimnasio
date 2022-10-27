<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Boxcut extends Model
{
    use HasFactory;
    protected $table = 'boxcuts';
    protected $fillable = ['registration_date'];
}
