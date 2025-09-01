@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buyurtmalar</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3">+ Yangi buyurtma</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Jo‘natuvchi telefon</th>
            <th>Qabul qiluvchi telefon</th>
            <th>Narx</th>
            <th>Amallar</th>
        </tr>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->senderPhone }}</td>
            <td>{{ $order->receiverPhone }}</td>
            <td>{{ $order->price }}</td>
            <td>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-info btn-sm">Ko‘rish</a>
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning btn-sm">Tahrirlash</a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('O‘chirishni tasdiqlaysizmi?')">O‘chirish</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    {{ $orders->links() }}
</div>
@endsection
