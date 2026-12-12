<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Administrador extends Authenticatable
{
    use Notifiable;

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

    public function getEmailForPasswordReset(): string
    {
        return $this->correu;
    }

    public function routeNotificationForMail(): string
    {
        return $this->correu;
    }
}
