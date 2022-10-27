<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $table = 'budgets';
    protected $fillable = ['month', 'total'];

    public function operations()
    {
        return $this->hasMany(Operation::class);
    }
}
