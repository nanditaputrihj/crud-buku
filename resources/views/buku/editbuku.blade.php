@extends('layout.main')

@section('title', 'Edit Buku')

@section('content')
<div class="container mt-4">
    <h1>Edit Buku</h1>
    <form id="editBukuForm" action="{{ route('buku.update', $buku->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori ID:</label>
            <input type="number" id="kategori_id" name="kategori_id" class="form-control" value="{{ $buku->kategori_id }}" required>
            @error('kategori_id')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ $buku->tanggal }}" required>
            @error('tanggal')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="judul" class="form-label">Judul:</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ $buku->judul }}" required>
            @error('judul')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi:</label>
            <textarea id="isi" name="isi" class="form-control" required>{{ $buku->isi }}</textarea>
            @error('isi')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status:</label>
            <input type="text" id="status" name="status" class="form-control" value="{{ $buku->status }}" required>
            @error('status')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<script>
    document.getElementById('editBukuForm').addEventListener('submit', function(event) {
        let form = event.target;
        let isValid = true;
        form.querySelectorAll('input, textarea').forEach(function(input) {
            if (!input.value) {
                isValid = false;
                alert('Data belum di isi: ' + input.previousElementSibling.innerText);
            }
        });
        if (!isValid) {
            event.preventDefault();
        } else {
            alert('Data berhasil disimpan');
        }
    });
</script>
@endsection