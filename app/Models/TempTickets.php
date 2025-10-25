<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempTickets extends Model
{
    //
    protected $table = "temp_tickets";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'status_payment',
        'harga',
    ];
}
