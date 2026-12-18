<?php

namespace App\Models;

use App\Models\CRUD;

class City extends CRUD
{
    protected string $table = 'cities';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name', 'province_id'];
}
