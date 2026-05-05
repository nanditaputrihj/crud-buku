@extends('layout.main')

@section('title', 'Create Buku')

@section('content')
<div class="container mt-4">
    <h1>Create Buku</h1>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form id="createBukuForm" action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="kategori_id" class="form-label">Kategori ID:</label>
            <input type="number" id="kategori_id" name="kategori_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="judul" class="form-label">Judul:</label>
            <input type="text" id="judul" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label">Isi:</label>
            <textarea id="isi" name="isi" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status:</label>
            <input type="text" id="status" name="status" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<script>
    document.getElementById('createBukuForm').addEventListener('submit', function(event) {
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