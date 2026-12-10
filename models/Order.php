<?php
namespace App\Models;
use App\Models\CRUD;

class Order extends CRUD
{
    protected $table = 'order';
    protected $primaryKey = 'id';
    protected $fillable = ['order_number', 'status', 'created_at', 'users_id'];
}
