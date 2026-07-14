@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">📋 Daftar Produk</h3>
    <a href="{{ route('produk.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('produk.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="🔍 Cari nama / kode produk...">
                <button class="btn btn-outline-secondary" type="submit">Cari</button>
            </div>
        </form>

        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $p)
                    <tr>
                        <td>{{ $loop->iteration + ($produks->currentPage()-1) * $produks->perPage() }}</td>
                        <td><span class="badge bg-secondary">{{ $p->kode_produk }}</span></td>
                        <td>{{ $p->nama_produk }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                        <td>
                            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-sm btn-info text-white">Lihat</a>
                            <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $produks->links() }}
    </div>
</div>
@endsection
