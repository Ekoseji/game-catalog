<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'cost',
        'description',
        'image1',
        'image2',
        'image3',
        'image4',
    ];
}
