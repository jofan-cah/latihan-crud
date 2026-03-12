# 🚀 Panduan Laravel 12 — Login & CRUD User
### Untuk yang Belum Pernah Coding Sama Sekali

> **Tenang!** Panduan ini ditulis selangkah demi selangkah. Kamu cukup **copy-paste** dan **ikuti urutannya**. Gak perlu paham dulu semuanya — yang penting jalan dulu! 😊

---

## 📋 Daftar Isi
1. [Persiapan — Install Dulu](#1-persiapan)
2. [Buat Project Baru](#2-buat-project-baru)
3. [Hubungkan ke Database](#3-hubungkan-ke-database)
4. [Jalankan Migration](#4-jalankan-migration)
5. [Buat File CSS](#5-buat-file-css)
6. [Auth Manual — Login & Logout](#6-auth-manual--login--logout)
7. [Buat Controller & Route CRUD](#7-buat-controller--route-crud)
8. [Tampilkan Daftar User](#8-tampilkan-daftar-user)
9. [Tambah User](#9-tambah-user)
10. [Edit User](#10-edit-user)
11. [Hapus User](#11-hapus-user)
12. [Jalankan & Test](#12-jalankan--test)

---

## 1. Persiapan

> Ini seperti "belanja bahan" sebelum masak. Harus ada dulu sebelum mulai.

| Aplikasi | Fungsi | Download |
|---|---|---|
| **PHP 8.2+** | Bahasa yang dipakai Laravel | php.net |
| **Composer** | Tukang angkut library Laravel | getcomposer.org |
| **Laragon** | PHP + MySQL + Apache sekaligus | laragon.org |
| **VS Code** | Tempat nulis kode | code.visualstudio.com |

Cek sudah siap belum — buka Terminal lalu ketik:
```
php -v
composer -v
```
Kalau keduanya muncul versi → ✅ Siap lanjut!

---

## 2. Buat Project Baru

Buka Terminal, masuk ke folder kerja (misal `C:\laragon\www`), lalu ketik:

```bash
composer create-project laravel/laravel crud-user
cd crud-user
code .
```

---

## 3. Hubungkan ke Database

**1.** Buka Laragon → klik **Start All** → klik **Database** (HeidiSQL terbuka)

**2.** Buat database baru di HeidiSQL:
- Klik kanan panel kiri → **Create New** → **Database**
- Nama: `db_user` → OK

**3.** Buka file `.env` di VS Code, ubah bagian ini:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_user
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## 4. Jalankan Migration

> Laravel sudah menyiapkan tabel `users` secara bawaan. Kita tinggal jalankan saja.

```bash
php artisan migrate
```

Kalau berhasil → muncul tulisan hijau di terminal 

---

## 5. Buat File CSS

Buat file baru: **`public/css/style.css`**

```css
/* ================================
   RESET & BASE
   ================================ */
*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
    color: #333;
    line-height: 1.6;
}

/* ================================
   CONTAINER
   ================================ */
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 20px;
}

.container-sm {
    max-width: 480px;
    margin: 40px auto;
    padding: 0 20px;
}

/* ================================
   CARD
   ================================ */
.card {
    background: #fff;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

/* ================================
   JUDUL
   ================================ */
h2 {
    font-size: 1.6rem;
    margin-bottom: 20px;
    color: #1a1a2e;
}

/* ================================
   ALERT
   ================================ */
.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 16px;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 16px;
}

/* ================================
   TOMBOL
   ================================ */
.btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: opacity 0.2s;
}

.btn:hover        { opacity: 0.85; }
.btn-primary      { background-color: #3b82f6; color: #fff; }
.btn-success      { background-color: #22c55e; color: #fff; }
.btn-warning      { background-color: #f59e0b; color: #fff; }
.btn-danger       { background-color: #ef4444; color: #fff; }
.btn-secondary    { background-color: #6b7280; color: #fff; }
.btn-sm           { padding: 5px 10px; font-size: 0.8rem; }
.mb-3             { margin-bottom: 12px; }

/* ================================
   TABEL
   ================================ */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 6px rgba(0,0,0,0.07);
}

thead                   { background-color: #1a1a2e; color: #fff; }
th, td                  { padding: 12px 14px; text-align: left; border-bottom: 1px solid #e5e7eb; }
tbody tr:hover          { background-color: #f9fafb; }
tbody tr:last-child td  { border-bottom: none; }
.text-center            { text-align: center; }
.text-muted             { color: #9ca3af; }

/* ================================
   FORM
   ================================ */
.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #374151;
    font-size: 0.9rem;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.95rem;
    outline: none;
    transition: border-color 0.2s;
}

input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
}

input.is-invalid        { border-color: #ef4444; }

.invalid-feedback {
    color: #ef4444;
    font-size: 0.82rem;
    margin-top: 4px;
}

/* ================================
   NAVBAR
   ================================ */
.navbar {
    background-color: #1a1a2e;
    padding: 14px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar .brand          { color: #fff; font-size: 1.1rem; font-weight: 700; }
.navbar a               { color: #fff; text-decoration: none; font-weight: 600; font-size: 0.9rem; margin-left: 16px; }
.navbar a:hover         { text-decoration: underline; }
```

---

## 6. Auth Manual — Login & Logout

> Kita buat sendiri halaman login dan logikanya — tanpa package tambahan apapun.

### 6a. Buat AuthController

```bash
php artisan make:controller AuthController
```

Buka `app/Http/Controllers/AuthController.php`, ganti seluruh isinya:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Coba cocokkan email & password dengan data di tabel users
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate(); // keamanan: perbarui session
            return redirect()->intended('/users');
        }

        // Kalau gagal, kembalikan ke login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
```

### 6b. Buat Halaman Login

Buat folder: `resources/views/auth/`

**File: `resources/views/auth/login.blade.php`**

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="container-sm" style="margin-top: 80px">
    <div class="card">
        <h2>Login</h2>

        {{-- Tampilkan error kalau login gagal --}}
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="Password kamu">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
        </form>
    </div>
</div>

</body>
</html>
```

### 6c. Daftarkan Route Auth

Buka `routes/web.php`, **ganti seluruh isinya** dengan ini:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// Halaman utama langsung redirect ke login
Route::get('/', fn() => redirect('/login'));

// Route login & logout
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Route CRUD — hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});
```

---

## 7. Buat Controller & Route CRUD

```bash
php artisan make:controller UserController --resource
```

Buka `app/Http/Controllers/UserController.php`, ganti seluruh isinya:

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // R - Tampilkan semua user
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // C - Form tambah user
    public function create()
    {
        return view('users.create');
    }

    // C - Simpan user baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    // U - Form edit
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // U - Simpan perubahan
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diupdate!');
    }

    // D - Hapus user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus!');
    }
}
```

---

## 8. Tampilkan Daftar User

Buat folder: `resources/views/users/`

**File: `resources/views/users/index.blade.php`**

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Manajemen User</span>
    <div>
        <span style="color:#aaa; font-size:0.85rem">{{ Auth::user()->name }}</span>
        <form action="/logout" method="POST" style="display:inline">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <h2>Daftar User</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Tambah User</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus user ini?')"
                                class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">Belum ada user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
```

---

## 9. Tambah User

**File: `resources/views/users/create.blade.php`**

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Tambah User</span>
    <a href="{{ route('users.index') }}">Kembali ke Daftar</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Tambah User Baru</h2>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Budi Santoso">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="Minimal 6 karakter">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
```

---

## 10. Edit User

**File: `resources/views/users/edit.blade.php`**

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Edit User</span>
    <a href="{{ route('users.index') }}">Kembali ke Daftar</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Edit User</h2>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name', $user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email', $user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

</body>
</html>
```

---

## 11. Hapus User

> Sudah selesai! Tombol hapus ada di halaman `index.blade.php`. Tidak perlu file view tambahan.

---

## 12. Jalankan & Test

### Buat user pertama lewat Tinker (karena belum ada halaman register):

```bash
php artisan tinker
```

Setelah masuk Tinker, ketik ini lalu Enter:

```php
\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('123456')]);
```

Ketik `exit` untuk keluar dari Tinker.

### Jalankan server:
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

### Alur testing:
1. Buka `http://localhost:8000/login`
2. Login dengan `admin@test.com` / `123456`
3. Otomatis masuk ke halaman **Daftar User**
4. Coba **Tambah**, **Edit**, dan **Hapus** user
5. Klik tombol **Logout** → kembali ke halaman login

---

## 🗺️ Cheat Sheet URL

```
GET    /login              Halaman login
POST   /login              Proses login
POST   /logout             Proses logout

GET    /users              Daftar semua user
GET    /users/create       Form tambah user
POST   /users              Simpan user baru
GET    /users/{id}/edit    Form edit user
PUT    /users/{id}         Simpan perubahan
DELETE /users/{id}         Hapus user
```

---

## ❓ FAQ

**Q: Setelah login langsung error 404?**
> Pastikan route `/users` sudah ada dan `UserController` sudah dibuat.

**Q: Login tidak bisa, selalu salah?**
> Pastikan user sudah dibuat lewat Tinker dengan password pakai `bcrypt()`.

**Q: Error "419 Page Expired"?**
> Pastikan setiap `<form>` ada `@csrf` di dalamnya.

**Q: Halaman putih kosong?**
> Cek `.env`, pastikan `APP_DEBUG=true`.

**Q: Bisa dibuka tanpa login?**
> Tidak. Sudah ada `middleware('auth')` — kalau belum login otomatis diarahkan ke `/login`.

---

## 🎯 Langkah Selanjutnya

- [ ] Tambah halaman **Register** sendiri
- [ ] Tambah kolom **Role** (admin / user biasa)
- [ ] Tambah fitur **ubah password**
- [ ] Tambah **pagination** kalau data sudah banyak

---

> 💪 **Selamat!** Kamu sudah bikin sistem Login + CRUD User di Laravel 12 tanpa package tambahan apapun.

---

# Sesi 2 — Upload Foto Profile User

> **Tujuan:** Menambahkan kolom `foto` ke tabel users lewat migration baru, lalu user bisa upload foto saat tambah/edit, dan foto tampil di tabel.

## Daftar Langkah Sesi 2
1. [Buat Migration Baru — Tambah Kolom foto](#s2-1-buat-migration-baru)
2. [Update Model User](#s2-2-update-model-user)
3. [Buat Storage Link](#s2-3-buat-storage-link)
4. [Update UserController](#s2-4-update-usercontroller)
5. [Update CSS](#s2-5-update-css)
6. [Update View Index — Tampilkan Foto](#s2-6-update-view-index)
7. [Update View Create — Input Upload Foto](#s2-7-update-view-create)
8. [Update View Edit — Ganti Foto](#s2-8-update-view-edit)
9. [Test](#s2-9-test)

---

## S2-1. Buat Migration Baru

> Tabel `users` sudah ada, jadi kita buat migration baru khusus untuk menambah kolom `foto` — jangan ubah migration lama!

```bash
php artisan make:migration add_foto_to_users_table --table=users
```

Buka file migration yang baru dibuat di `database/migrations/`, ganti isinya:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
```

Jalankan migration:

```bash
php artisan migrate
```

---

## S2-2. Update Model User

Buka `app/Models/User.php`, tambahkan `'foto'` ke `$fillable`:

```php
protected $fillable = [
    'name',
    'email',
    'password',
    'foto',       // <-- tambahkan ini
];
```

---

## S2-3. Buat Storage Link

> File upload disimpan di `storage/app/public/`. Agar bisa diakses lewat browser, perlu dibuat symlink ke `public/storage`.

Jalankan sekali saja:

```bash
php artisan storage:link
```

---

## S2-4. Update UserController

Buka `app/Http/Controllers/UserController.php`, ganti seluruh isinya:

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'foto'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $namaFoto = null;
        if ($request->hasFile('foto')) {
            $namaFoto = $request->file('foto')->store('foto-user', 'public');
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'foto'     => $namaFoto,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('foto')) {
            // Hapus foto lama dulu kalau ada
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-user', 'public');
        }

        $user->update($data);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diupdate!');
    }

    public function destroy(User $user)
    {
        // Hapus foto dari storage sebelum hapus data
        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();
        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus!');
    }
}
```

---

## S2-5. Update CSS

Buka `public/css/style.css`, tambahkan di bagian paling bawah:

```css
/* ================================
   FOTO USER
   ================================ */
.foto-thumb {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e7eb;
    display: block;
}

.foto-initial {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background-color: #3b82f6;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
}

.foto-preview {
    width: 100px;
    height: 100px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #d1d5db;
    display: block;
}

input[type="file"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.9rem;
    background: #f9fafb;
    cursor: pointer;
}
```

---

## S2-6. Update View Index — Tampilkan Foto

Buka `resources/views/users/index.blade.php`, ganti seluruh isinya:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Manajemen User</span>
    <div>
        <span style="color:#aaa; font-size:0.85rem">{{ Auth::user()->name }}</span>
        <form action="/logout" method="POST" style="display:inline">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <h2>Daftar User</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Tambah User</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($user->foto)
                        <img src="{{ Storage::url($user->foto) }}" alt="{{ $user->name }}" class="foto-thumb">
                    @else
                        <div class="foto-initial">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                    @endif
                </td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus user ini?')"
                                class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted">Belum ada user.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
```

---

## S2-7. Update View Create — Input Upload Foto

Buka `resources/views/users/create.blade.php`, ganti seluruh isinya:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Tambah User</span>
    <a href="{{ route('users.index') }}">Kembali ke Daftar</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Tambah User Baru</h2>

        {{-- enctype wajib ada jika form punya input file --}}
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Budi Santoso">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                       placeholder="Minimal 6 karakter">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Foto Profile <span style="color:#9ca3af;font-weight:400">(opsional, maks 2MB)</span></label>
                <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png"
                       onchange="previewFoto(this)">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="previewWrap" style="display:none;margin-top:10px">
                    <img id="previewImg" src="" alt="Preview" class="foto-preview">
                </div>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </form>

        <script>
        function previewFoto(input) {
            const wrap = document.getElementById('previewWrap');
            const img  = document.getElementById('previewImg');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.style.display = 'none';
            }
        }
        </script>
    </div>
</div>

</body>
</html>
```

---

## S2-8. Update View Edit — Ganti Foto

Buka `resources/views/users/edit.blade.php`, ganti seluruh isinya:

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">Edit User</span>
    <a href="{{ route('users.index') }}">Kembali ke Daftar</a>
</nav>

<div class="container-sm">
    <div class="card">
        <h2>Edit User</h2>

        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                       class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                       value="{{ old('name', $user->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                       value="{{ old('email', $user->email) }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Ganti Foto <span style="color:#9ca3af;font-weight:400">(kosongkan jika tidak ingin ganti)</span></label>
                @if($user->foto)
                    <div style="margin-bottom:8px">
                        <img src="{{ Storage::url($user->foto) }}" alt="{{ $user->name }}" class="foto-preview">
                        <p style="font-size:0.8rem;color:#6b7280;margin-top:4px">Foto saat ini</p>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/jpg,image/jpeg,image/png"
                       onchange="previewFoto(this)">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="previewWrap" style="display:none;margin-top:10px">
                    <img id="previewImg" src="" alt="Preview Baru" class="foto-preview">
                    <p style="font-size:0.8rem;color:#3b82f6;margin-top:4px">Foto baru (belum disimpan)</p>
                </div>
            </div>

            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
        </form>

        <script>
        function previewFoto(input) {
            const wrap = document.getElementById('previewWrap');
            const img  = document.getElementById('previewImg');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { img.src = e.target.result; wrap.style.display = 'block'; };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.style.display = 'none';
            }
        }
        </script>
    </div>
</div>

</body>
</html>
```

---

## S2-9. Test

```bash
php artisan serve
```

Buka `http://localhost:8000/users` lalu coba:
1. **Tambah user** → pilih foto → Simpan → foto muncul di tabel sebagai lingkaran kecil
2. User tanpa foto → muncul **inisial nama** (2 huruf) sebagai placeholder
3. **Edit user** → foto lama tampil → pilih foto baru → Update → foto lama otomatis terhapus dari storage
4. **Hapus user** → foto ikut terhapus dari storage

---

## Ringkasan Perubahan Sesi 2

| File | Perubahan |
|---|---|
| `database/migrations/..._add_foto_to_users_table.php` | Migration baru, tambah kolom `foto nullable` |
| `app/Models/User.php` | Tambah `'foto'` ke `$fillable` |
| `app/Http/Controllers/UserController.php` | Handle upload, hapus foto lama saat update/destroy |
| `public/css/style.css` | Style foto bulat, inisial, preview |
| `resources/views/users/index.blade.php` | Kolom foto di tabel + fallback inisial |
| `resources/views/users/create.blade.php` | `enctype`, input file, preview JS |
| `resources/views/users/edit.blade.php` | Tampil foto lama, ganti foto, preview JS |

---

## Poin Penting

| Konsep | Penjelasan |
|---|---|
| `enctype="multipart/form-data"` | Wajib di form yang ada input file — tanpa ini file tidak terkirim |
| `nullable()` di migration | Kolom boleh kosong — user lama tidak error |
| `Storage::disk('public')->delete()` | Hapus file fisik dari storage saat update/hapus |
| `php artisan storage:link` | Jalankan sekali — buat symlink agar file bisa diakses browser |
| `store('foto-user', 'public')` | Simpan ke `storage/app/public/foto-user/` dengan nama unik otomatis |
| `Storage::url($user->foto)` | Generate URL lengkap untuk ditampilkan di view |

---

> Sesi 2 selesai! Fitur upload foto aktif — foto tampil di tabel, foto lama otomatis terhapus saat diganti atau user dihapus.
