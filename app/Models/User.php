<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Можно массово заполнять эти поля
    protected $fillable = [
        'name',
        'password',
        'role', // только для внутреннего использования, не через форму регистрации
    ];

    // Скрываем при сериализации
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Проверка роли пользователя
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
