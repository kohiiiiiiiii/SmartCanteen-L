<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $primaryKey = 'store_id';
    public $timestamps = false;

    protected $fillable = [
        'owner_id',
        'store_name',
        'description',
        'picture',
    ];

    // Relationships
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Update this relationship to use the correct table name
    public function menuItems()
    {
        return $this->hasMany(Menu::class, 'store_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'store_id');
    }

    public function storeUsers()
    {
        return $this->hasMany(StoreUser::class, 'store_id');
    }
}