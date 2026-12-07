<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerProses(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->no_telepon,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function loginProses(Request $request)
    {
        $login = $request->only('email', 'password');

        if (Auth::attempt($login)) {
            $request->session()->regenerate();

            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('user.dashboard'));
        }

        return redirect()->route('login')
            ->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    
    //  PROFIL USER
    

    public function profil()
    {
        $totalBooking = \App\Models\Booking::where('user_id', auth()->id())->count();
        
        $bookingBulanIni = \App\Models\Booking::where('user_id', auth()->id())
            ->whereMonth('tanggal', \Carbon\Carbon::now()->month)
            ->whereYear('tanggal', \Carbon\Carbon::now()->year)
            ->count();

        return view('user.profil.index', compact('totalBooking', 'bookingBulanIni'));
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload foto
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('profile', 'public');
            $user->photo = $path;
        }

        // update data
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Profil berhasil diupdate');
    }
}