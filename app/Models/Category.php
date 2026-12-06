<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Only these two may be filled from a form. Anything else is ignored.
    protected $fillable = ['name', 'description'];
}