<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentRecord extends Model
{
    use HasFactory;

    protected $fillable = ['day', 'amount', 'sucursal_id', 'payment_list_id', 'payment_type', 'payment_name', 'sucursal_name'];
}
