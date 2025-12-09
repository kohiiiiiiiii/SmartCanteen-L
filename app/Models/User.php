<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Remove this line completely:
    // public $timestamps = false;
    
    // Add this instead:
    // public $timestamps = true; // This is default, so you can remove it too
    
    protected $fillable = [
        'first_name',
        'middle_name', 
        'last_name',
        'suffix',
        'email',
        'password',
        'role',
        'profile_pic',
        'phone',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Remove these completely:
    // const CREATED_AT = 'created_at';
    // const UPDATED_AT = null;
    
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    // Role checking methods
    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isStoreOwner()
    {
        return $this->role === 'StoreOwner';
    }

    public function isStoreManager()
    {
        return $this->role === 'StoreManager';
    }

    public function isCustomer()
    {
        return $this->role === 'Customer';
    }

    public function getFullName()
    {
        $name = $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . $this->middle_name;
        }
        $name .= ' ' . $this->last_name;
        if ($this->suffix) {
            $name .= ' ' . $this->suffix;
        }
        return $name;
    }

    public function ownedStores()
    {
        return $this->hasMany(Store::class, 'owner_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function storeUsers()
    {
        return $this->hasMany(StoreUser::class, 'user_id');
    }

    public function createdMenuItems()
    {
        return $this->hasMany(Menu::class, 'created_by');
    }
}