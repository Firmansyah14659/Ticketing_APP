<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Order;
use App\Models\DetailOrder;
use App\Models\Tiket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function show($id)
    {
        $event = Event::with('tikets')->findOrFail($id);
        return view('order.show', compact('event'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tiket_id' => 'required|exists:tikets,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $tiket = Tiket::findOrFail($request->tiket_id);

        if ($tiket->stok < $request->jumlah) {
            return back()->with('error', 'Stok tiket tidak mencukupi.');
        }

        DB::transaction(function () use ($request, $tiket) {
            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'event_id' => $request->event_id,
                'order_date' => now(),
                'total_harga' => $tiket->harga * $request->jumlah,
            ]);

            // Create Detail Order
            DetailOrder::create([
                'order_id' => $order->id,
                'tiket_id' => $tiket->id,
                'jumlah' => $request->jumlah,
                'subtotal_harga' => $tiket->harga * $request->jumlah,
            ]);

            // Reduce stock
            $tiket->decrement('stok', $request->jumlah);
        });

        return redirect()->route('admin.histories.index')->with('success', 'Tiket berhasil dibeli!');
    }
}
