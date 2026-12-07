<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    protected $table = 'BOOKING_DETAIL';
    protected $primaryKey = 'booking_detail_id';
    public $timestamps = false;
    protected $guarded = [];
}