<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserProfile;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/
Route::get('/', action: function () {
    return view('login'); // landing page, tampilkan feedback disini
})->name('login');

/*
|--------------------------------------------------------------------------
| Proses Login (Admin statis / User email+password)
|--------------------------------------------------------------------------
*/
Route::post('/', function (Request $request) {
    $username = $request->username;
    $password = $request->password;

    // ===== Admin manual (statis) =====
    if ($username === 'admin' && $password === 'admin') {
        session([
            'role'     => 'admin',
            'is_admin' => true,
            'user_id'  => 0,
        ]);
        return redirect('/admin');
    }

    return back()->withErrors(['login' => 'Email atau Password salah!']);
})->name('login.proses');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::get('/logout', function () {
    session()->forget(['role', 'is_admin', 'is_user', 'user_id']);
    return redirect('/');
})->name('logout');



use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NasabahController;

// ================= ADMIN DASHBOARD =================
Route::get('/admin', function () {
    if (!session('is_admin')) return redirect('/');
    return app(AdminDashboardController::class)->index(request());
})->name('admin.index');

// ================= DATA NASABAH (CRUD + Kirim Peringatan) =================


// INDEX (list + modal create/edit/delete)
Route::get('/admin/nasabah', function () {
    if (!session('is_admin')) return redirect('/');
    return app(NasabahController::class)->index(request());
})->name('admin.nasabah.index');

// CREATE
Route::post('/admin/nasabah', function () {
    if (!session('is_admin')) return redirect('/');
    return app(NasabahController::class)->store(request());
})->name('admin.nasabah.store');

// UPDATE
Route::put('/admin/nasabah/{id}', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(NasabahController::class)->update(request(), $id);
})->name('admin.nasabah.update');

// DELETE
Route::delete('/admin/nasabah/{id}', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(NasabahController::class)->destroy($id);
})->name('admin.nasabah.destroy');

// Kirim peringatan manual
Route::post('/admin/nasabah/{id}/reminder', function ($id) {
    if (!session('is_admin')) return redirect('/');
    return app(NasabahController::class)->sendReminder($id);
})->name('admin.nasabah.reminder');
