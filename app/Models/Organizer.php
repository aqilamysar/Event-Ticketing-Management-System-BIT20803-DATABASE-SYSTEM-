<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    protected $table = 'ORGANIZER';
    protected $primaryKey = 'organizer_id';
    public $timestamps = false;
    protected $guarded = [];
}