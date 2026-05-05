@extends('layout.main')

@section('title', 'Index Buku')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Daftar Buku</h1>
    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-4">Tambah Buku</a>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Kategori ID</th>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->kategori_id }}</td>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->isi }}</td>
                <td>{{ $item->status }}</td>
                <td>
                    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirmDelete(this);">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
function confirmDelete(form) {
    if (confirm('Apakah Kamu Ingin Menghapus Data Ini?')) {
        form.submit();
        alert('Data berhasil dihapus');
        return true;
    }
    return false;
}
</script>
@endsection