<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $table = 'PROMO_CODE';
    protected $primaryKey = 'promo_id';
    public $timestamps = false;
    protected $guarded = [];
}