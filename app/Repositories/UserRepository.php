<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getOne(int $userId)
    {
        return User::find($userId);
    }

    public function getAll()
    {
        return User::all();
    }
}
