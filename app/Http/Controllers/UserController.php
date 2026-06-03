<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\UserRepositoryInterface;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $users = $this->userRepository->getAllOrderedByUsername();
        return view('users.index', compact('users'));
    }

    public function destroy(string $username)
    {
        if ($username === auth()->user()->username) {
            return back()->with('swal_error', 'Tidak dapat menghapus akun sendiri!');
        }

        $this->userRepository->delete($username);

        return redirect()->route('users.index')
            ->with('swal_success', 'User berhasil dihapus! Data transaksi historis tetap tersimpan.');
    }
}
