<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    /** @use HasFactory<\Database\Factories\VisitFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ip',
        'city',
        'country',
        'device',
        'browser',
        'os',
        'page_url',
        'referrer',
        'language',
        'screen',
        'user_agent',
        'visitor_hash',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
