<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CheckInLog extends Model
{
    protected $table = 'CHECK_IN_LOG';
    protected $primaryKey = 'log_id';
    public $timestamps = false;
    protected $guarded = [];
}