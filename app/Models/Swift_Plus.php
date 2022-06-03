<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Swift_Plus extends Model
{
    use HasFactory;

    protected $table = 'tblswift';
    protected $primaryKey = 'id';
}
