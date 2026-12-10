<?php
namespace App\Models;
use App\Models\CRUD;

class OrderItem extends CRUD
{
    protected $table = 'orderitem';
    protected $primaryKey = 'id';
    protected $fillable = ['quantity', 'unit_price', 'orders_id', 'products_id'];
}
