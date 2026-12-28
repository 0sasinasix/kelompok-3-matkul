<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(403, 'Akun tidak memiliki identitas pengguna yang valid.');
        }

        $destination = match ($user->role) {
            'registration' => 'dashboard.registration',
            'doctor' => 'dashboard.doctor',
            'pharmacy' => 'dashboard.pharmacy',
            'admin' => 'dashboard.admin',
            default => null,
        };

        if (! $destination) {
            abort(403, 'Role akun belum memiliki dashboard.');
        }

        return redirect()->route($destination);
    }
}
