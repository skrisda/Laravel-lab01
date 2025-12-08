<?php

namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable; 

class Admin extends Authenticatable
{
    protected $primaryKey = 'admin_id';
    public $incrementing = false;
    protected $keyType = 'string'; 

    // เพื่อให้ Laravel รู้ว่าตอนดึงข้อมูล User จะใช้ field ไหนเป็น password
    public function getAuthPassword()
    {
        return $this->admin_password;
    }
}
