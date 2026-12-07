<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'PAYMENT';
    protected $primaryKey = 'payment_id';
    public $timestamps = false;
    protected $guarded = [];
}