<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    use HasFactory;

    protected $table = 'operations';
    protected $fillable = ['sucursal_id', 'payment_id', 'budget_id', 'amount', 'sucursal_name', 'payment_type', 'payment_name'];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
