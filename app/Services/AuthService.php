<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AuthService
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function authenticate(string $username, string $password): array
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user || !Hash::check($password, $user->password)) {
            return ['success' => false, 'message' => 'Username atau password salah!'];
        }

        if ($user->user_access !== 'admin') {
            return ['success' => false, 'message' => 'Akses ditolak! Hanya admin yang diizinkan masuk ke sistem.'];
        }

        return ['success' => true, 'user' => $user];
    }

    public function registerUser(array $data): void
    {
        $data['user_access'] = 'anggota';
        $user = $this->userRepository->create($data);

        try {
            Mail::to($user->email)->send(new \App\Mail\UserRegistered($user));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email pendaftaran: ' . $e->getMessage());
        }
    }
}
