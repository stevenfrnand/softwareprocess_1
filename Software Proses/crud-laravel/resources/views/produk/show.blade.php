@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white"><h5 class="mb-0">👁️ Detail Produk</h5></div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th width="200">Kode Produk</th><td>: <span class="badge bg-secondary">{{ $produk->kode_produk }}</span></td></tr>
            <tr><th>Nama Produk</th><td>: {{ $produk->nama_produk }}</td></tr>
            <tr><th>Kategori</th><td>: {{ $produk->kategori }}</td></tr>
            <tr><th>Harga</th><td>: Rp {{ number_format($produk->harga, 0, ',', '.') }}</td></tr>
            <tr><th>Stok</th><td>: {{ $produk->stok }} unit</td></tr>
            <tr><th>Deskripsi</th><td>: {{ $produk->deskripsi ?? '-' }}</td></tr>
            <tr><th>Dibuat</th><td>: {{ $produk->created_at->format('d-m-Y H:i') }}</td></tr>
            <tr><th>Diperbarui</th><td>: {{ $produk->updated_at->format('d-m-Y H:i') }}</td></tr>
        </table>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">⬅ Kembali</a>
        <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning">✏️ Edit</a>
    </div>
</div>
@endsection
