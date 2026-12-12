<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibrarianOrderController extends Controller
{

    public function index(Request $request)
    {
        if (!$request->user()->isLibrarian()) {
            return response()->json(['status' => 'error', 'message' => 'unAuthorization'], 403);
        }

        $orders = Order::with(['user', 'items.book'])->latest()->get();
        
        return response()->json([
            'status' => 'success',
            'message' => 'All orders were successfully fullfilled',
            'data' => $orders
        ], 200);
    }

    
    public function updateStatus(Request $request, Order $order)
    {
        
        if (!$request->user()->isLibrarian()) {
            return response()->json(['status' => 'error', 'message' => 'unAuthorization'], 403);
        }

        
        $validated = $request->validate([
            'status' => 'sometimes|in:preparing,sent,received',
            'is_paid' => 'sometimes|boolean',
        ]);

        try {
            
            DB::transaction(function () use ($order, $validated) {
                
                
                if (isset($validated['status']) 
                    && $validated['status'] === 'sent' 
                    && $order->status !== 'sent') {
                    
                    foreach ($order->items as $item) {
                        $book = $item->book;
                        
                        if ($book->quantity < 1) {
                            
                            throw new \Exception("The quantity is insufficient for the book {$book->title}");
                        }
                    
                        $book->decrement('quantity'); 
                    }
                }

                
                $order->update($validated);
            });

            
            return response()->json([
                'status' => 'success',
                'message' => 'The order status has been successfully updated, and the books have been removed from stock.',
                'data' => $order->fresh(['items.book']) 
            ], 200);

        } catch (\Exception $e) {
            
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}