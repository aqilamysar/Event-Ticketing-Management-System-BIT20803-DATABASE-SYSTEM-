<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'BOOKING';
    protected $primaryKey = 'booking_id';
    public $timestamps = false;
    protected $guarded = [];
}