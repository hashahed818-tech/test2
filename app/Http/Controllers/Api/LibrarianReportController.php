<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Order_item;
use Illuminate\Http\Request;

class LibrarianReportController extends Controller
{
    public function borrowedBooks(Request $request)
    {
        if (!$request->user()->isLibrarian()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $items = Order_item::with(['book', 'order.user'])
            ->whereHas('order', fn($q) => $q->whereIn('status', ['sent', 'received']))
            ->latest()
            ->get();

        return response()->json($items);
    }

    public function ordersSummary(Request $request)
    {
        if (!$request->user()->isLibrarian()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'total_orders' => Order::count(),
            'preparing_orders' => Order::where('status', 'preparing')->count(),
            'sent_orders' => Order::where('status', 'sent')->count(),
            'received_orders' => Order::where('status', 'received')->count(),
            'paid_orders' => Order::where('is_paid', true)->count(),
            'unpaid_orders' => Order::where('is_paid', false)->count(),
        ]);
    }
}