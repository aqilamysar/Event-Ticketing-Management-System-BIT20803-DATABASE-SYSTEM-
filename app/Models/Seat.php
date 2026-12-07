<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $table = 'SEAT';
    protected $primaryKey = 'seat_id';
    public $timestamps = false;
    protected $guarded = [];
}