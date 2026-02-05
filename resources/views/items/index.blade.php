@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Inventaris Barang</h4>

    <table class="table table-striped">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Seri</th>
            <th>Stok</th>
        </tr>

        @foreach($items as $i)
        <tr>
            <td>{{ $i->kode_barang }}</td>
            <td>{{ $i->nama_barang }}</td>
            <td>{{ $i->nomor_seri }}</td>
            <td>{{ $i->stok }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
