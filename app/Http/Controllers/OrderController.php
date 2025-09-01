<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Barcha buyurtmalar ro‘yxati
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    // Yangi buyurtma formasi
    public function create()
    {
        return view('orders.create');
    }

    // Buyurtmani saqlash
    public function store(Request $request)
    {
        $request->validate([
            'senderPhone' => 'required',
            'receiverPhone' => 'required',
            'price' => 'required|numeric',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')->with('success', 'Buyurtma muvaffaqiyatli yaratildi');
    }

    // Bitta buyurtma
    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    // Buyurtmani tahrirlash formasi
    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    // Buyurtmani yangilash
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'senderPhone' => 'required',
            'receiverPhone' => 'required',
            'price' => 'required|numeric',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')->with('success', 'Buyurtma yangilandi');
    }

    // Buyurtmani o‘chirish
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Buyurtma o‘chirildi');
    }
}
