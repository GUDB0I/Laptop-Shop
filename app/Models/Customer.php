<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;

    protected $table = 'customers'; // nếu bảng tên là customers
    protected $fillable = ['name', 'email', 'phone','password', 'address', 'status'];
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
