<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\TpuController;
use App\Models\Tpu;
use App\Models\User;

// ======================================
// HALAMAN PUBLIK COMPANY PROFILE
// ======================================
Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/tpu', [TpuController::class, 'index'])
    ->name('tpu.public');

Route::get('/tpu/{id}', [TpuController::class, 'show'])
    ->name('tpu.show');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

// ======================================
// AUTENTIKASI MANUAL ADMIN
// ======================================
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        session(['admin_name' => Auth::user()->name]);

        return redirect()->intended('/admin');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
})->name('login.submit');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

// ======================================
// AREA ADMIN (DILINDUNGI MIDDLEWARE AUTH)
// ======================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD ADMIN (RINGKASAN TPU & USERS)
    Route::get('/', function () {
        $totalTpu = Tpu::count();
        $totalKapasitas = Tpu::sum('kapasitas');
        $totalUsers = User::count();

        return view('admin.dashboard', compact('totalTpu', 'totalKapasitas', 'totalUsers'));
    })->name('dashboard');

    // DATA USERS ADMIN (CREATE, READ, UPDATE, DELETE)
    Route::get('/users', function () {
        $users = User::orderBy('id')->get();
        return view('admin.users.index', compact('users'));
    })->name('users.index');

    Route::post('/users', function (Request $request) {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data User Baru Berhasil Ditambahkan.');
    })->name('users.store');

    Route::put('/users/{id}', function (Request $request, $id) {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email,' . $id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data User Berhasil Diperbarui.');
    })->name('users.update');

    Route::delete('/users/{id}', function ($id) {
        if (Auth::id() == $id) {
            return redirect()->route('admin.users.index')
                ->withErrors(['user' => 'Akun yang sedang aktif login tidak dapat dihapus.']);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data User Berhasil Dihapus.');
    })->name('users.destroy');

    // CETAK REPORT PDF DATA TPU
    Route::get('/tpu/pdf', [TpuController::class, 'exportPdf'])
        ->name('tpu.pdf');

    // DATA TPU ADMIN (CREATE, READ, UPDATE, DELETE)
    Route::get('/tpu', [TpuController::class, 'index'])->name('tpu.index');
    Route::get('/tpu/create', [TpuController::class, 'create'])->name('tpu.create');
    Route::post('/tpu', [TpuController::class, 'store'])->name('tpu.store');
    Route::get('/tpu/{id}/edit', [TpuController::class, 'edit'])->name('tpu.edit');
    Route::put('/tpu/{id}', [TpuController::class, 'update'])->name('tpu.update');
    Route::delete('/tpu/{id}', [TpuController::class, 'destroy'])->name('tpu.destroy');

});