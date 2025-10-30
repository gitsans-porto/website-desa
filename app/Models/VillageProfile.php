<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'village_name',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'email',
        'map_embed_code',
    ];
}
