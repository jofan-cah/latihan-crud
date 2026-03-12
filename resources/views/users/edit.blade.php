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
                        <img src="{{ Storage::url($user->foto) }}" alt="Foto {{ $user->name }}" class="foto-preview">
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
