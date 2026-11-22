@extends('layouts.admin')

@section('title', 'Histori Stok')

@section('content')
    <div class="row" style="justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h1>Histori Stok</h1>
        <a class="btn" href="{{ route('admin.stock.create') }}">Barang Masuk</a>
    </div>

    <form method="GET" action="{{ route('admin.stock.index') }}" class="card" style="margin-bottom:16px; display:flex; gap:12px; align-items:end; flex-wrap:wrap;">
        <div>
            <label for="product_id">Produk</label><br>
            <select name="product_id" id="product_id">
                <option value="">Semua</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="type">Tipe</label><br>
            <select name="type" id="type">
                <option value="">Semua</option>
                <option value="IN" @selected(request('type') === 'IN')>IN</option>
                <option value="OUT" @selected(request('type') === 'OUT')>OUT</option>
            </select>
        </div>

        <button type="submit" class="btn">Filter</button>
    </form>

    <div class="card">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>WAKTU</th>
                        <th>PRODUK</th>
                        <th>TIPE</th>
                        <th>QTY</th>
                        <th>REFERENSI</th>
                        <th>USER</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $item)
                        <tr>
                            <td>{{ optional($item->movement_at)->format('d-m-Y H:i') ?? $item->created_at?->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->product->name ?? 'Produk' }}</td>
                            <td>{{ $item->type ?? '-' }}</td>
                            <td>{{ $item->quantity ?? 0 }}</td>
                            <td>{{ $item->reference ?? '-' }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Data riwayat stok tersimpan di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($movements, 'links'))
            <div style="margin-top:12px;">
                {{ $movements->links() }}
            </div>
        @endif
    </div>
@endsection