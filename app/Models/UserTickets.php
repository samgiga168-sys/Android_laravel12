<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTickets extends Model
{
    //
    protected $table = "user_tickets";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'qr_code',
    ];
}
