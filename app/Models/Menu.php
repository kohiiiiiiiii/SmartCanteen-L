<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Tell Laravel to use 'menu' table instead of default 'menus'
    protected $table = 'menu';
    
    protected $primaryKey = 'item_id';
    public $timestamps = false;

    protected $fillable = [
        'store_id',
        'image',
        'name',
        'description',
        'price',
        'category',
        'stock',
        'availability_start',
        'availability_end',
        'created_by',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function addons()
    {
        return $this->hasMany(MenuAddon::class, 'item_id');
    }
}