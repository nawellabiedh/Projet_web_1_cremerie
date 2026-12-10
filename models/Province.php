<?php
namespace App\Models;
use App\Models\CRUD;

class Province extends CRUD
{
    protected $table = 'province';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'code'];
}
