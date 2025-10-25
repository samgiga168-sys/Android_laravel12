<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //
    protected $table = "events";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'title',
    //     'location',
    //     'description',
    //     'tanggal',
    //     'user_id',
    //     'harga',
    //     'gambar',
    // ];

    protected $fillable = [
        'title',
        'location',
        'description',
        'tanggal',
        'user_id',
        'harga',
        'gambar'
    ];

}
