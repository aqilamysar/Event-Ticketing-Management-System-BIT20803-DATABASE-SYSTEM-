<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'EVENT';
    protected $primaryKey = 'event_id';
    public $timestamps = false;
    protected $guarded = [];
}