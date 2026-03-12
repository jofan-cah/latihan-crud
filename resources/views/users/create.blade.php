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
