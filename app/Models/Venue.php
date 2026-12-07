<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $table = 'VENUE';
    protected $primaryKey = 'venue_id';
    public $timestamps = false;
    protected $guarded = [];
}