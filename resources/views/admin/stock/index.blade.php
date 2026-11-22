@extends('layouts.admin')

@section('title', 'Riwayat Stok')

@section('content')
    <div class="row" style="justify-content:space-between">
        <h1>Riwayat Stok Masuk</h1>
        <a class="btn" href="{{ route('admin.stock.create') }}">Barang Masuk</a>
    </div>

    @if(isset($movements) && count($movements) > 0)
        <ul>
            @foreach($movements as $item)
                <li>{{ $item->product->name ?? 'Produk' }} — {{ $item->type ?? '' }} ({{ $item->quantity ?? 0 }})</li>
            @endforeach
        </ul>
    @else
        <p>Data riwayat stok tersimpan di database.</p>
    @endif
@endsection