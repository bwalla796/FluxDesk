<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutboundEmail extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'dedupe_key',
        'to_email',
        'subject',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
