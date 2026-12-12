<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Administrador extends Authenticatable
{
    protected $table = 'administradors';

    protected $fillable = ['user', 'correu', 'pwd'];

    protected $hidden = ['pwd'];

    public function getAuthPassword(): string
    {
        return $this->pwd;
    }

    public function getAuthPasswordName(): string
    {
        return 'pwd';
    }

    public function getRememberTokenName(): string
    {
        return '';
    }
}
