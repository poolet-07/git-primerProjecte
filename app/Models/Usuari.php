<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuari extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuaris';

    protected $fillable = ['nom', 'correu', 'pwd', 'telefon', 'rol', 'actiu'];

    protected $hidden = ['pwd'];

    protected function casts(): array
    {
        return [
            'actiu' => 'boolean',
        ];
    }

    public function metge(): HasOne
    {
        return $this->hasOne(Metge::class, 'user_id');
    }

    public function familia(): HasOne
    {
        return $this->hasOne(Familia::class, 'user_id');
    }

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
