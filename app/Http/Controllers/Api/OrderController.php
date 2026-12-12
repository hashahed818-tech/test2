<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.return_date' => 'required|date|after:today',
            'delivery_address' => 'required|string',
            'payment_method'=>'required|string|in:cash,card',
        ]);

        
        foreach ($validated['items'] as $item) {
            $book = Book::find($item['book_id']);
            if ($book->quantity < 1) {
                return response()->json([
                    'status' => 'error',
                    'message' => "book {$book->title} currently unvailable"
                ], 400);
            }
        }

        $order = DB::transaction(function () use ($request, $validated) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'status' => 'preparing',
                'delivery_address' => $validated['delivery_address'],
                'payment_method'=>$validated['payment_method']
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create([
                    'book_id' => $item['book_id'],
                    'return_date' => $item['return_date'],
                ]);
            }
                
            return $order;
        });
        $librarians = \App\Models\User::where('role', 'librarian')->get();
                   foreach ($librarians as $librarian) {
                    $librarian->notify(new \App\Notifications\NewOrderNotification($order));
}


        return response()->json([
            'status' => 'success',
            'message' => 'The Request has been created successfully',
            'data' => $order->load('items.book')
        ], 201);
    }

    
    public function index(Request $request)
    {
        $orders = Order::with('items.book')
                       ->where('user_id', $request->user()->id)
                       ->latest()
                       ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'your request have been successfully brought',
            'data' => $orders
        ], 200);
    }

    
    public function updateStatus(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json(['status' => 'error', 'message' => 'you are not authoried to amend this request'], 403);
        }

        $request->validate([
            'status' => 'required|in:received',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json([
            'status' => 'success',
            'message' => 'The Order has been confirmed successfully',
            'data' => $order
        ], 200);
    }
}