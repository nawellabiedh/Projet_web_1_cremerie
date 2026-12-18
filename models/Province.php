<?php

namespace App\Models;

use App\Models\CRUD;

class Province extends CRUD
{
    protected string $table = 'provinces';
    protected string $primaryKey = 'id';
    protected array $fillable = ['name', 'code'];
}
