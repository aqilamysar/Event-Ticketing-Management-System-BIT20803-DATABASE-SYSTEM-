<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    protected $table = 'TICKET_TYPE';
    protected $primaryKey = 'ticket_type_id';
    public $timestamps = false;
    protected $guarded = [];
}