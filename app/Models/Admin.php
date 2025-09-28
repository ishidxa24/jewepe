<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'tb_admin';              // tabelmu
    protected $fillable = ['name','email','phone','password_hash'];
    protected $hidden   = ['password_hash'];

    // kolom password di tabel bernama password_hash
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
