<h1>Tambah Buku</h1>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('book.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Judul Buku:</label><br>
        <input type="text" name="title" value="{{ old('title') }}" required>
    </div>

    <div>
        <label>Isi Buku:</label><br>
        <textarea name="content" rows="5" required>{{ old('content') }}</textarea>
    </div>

    <div>
        <label>Cover (opsional):</label><br>
        <input type="file" name="cover_image" accept="image/*">
    </div>

    <div>
        <button type="submit">Simpan</button>
    </div>
</form>
