<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    protected $userRepo;
    /**
     * Create a new class instance.
     */
    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function getUser(int $userId)
    {
        return $this->userRepo->getOne($userId);
    }

    public function getAllUsers()
    {
        return $this->userRepo->getAll();
    }
}
