@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Yangi buyurtma qo‘shish</h1>
    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="form-group">
            <label>Jo‘natuvchi telefon</label>
            <input type="text" name="senderPhone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Qabul qiluvchi telefon</label>
            <input type="text" name="receiverPhone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Narx</label>
            <input type="number" name="price" class="form-control" required>
        </div>
        <button class="btn btn-success">Saqlash</button>
    </form>
</div>
@endsection
