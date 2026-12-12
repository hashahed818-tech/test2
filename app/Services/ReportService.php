<?php


namespace App\Services;

use App\Models\Order;
use App\Models\Order_item;


class ReportService
{
    
    public function borrowedBooks(string $from, string $to)
    {
        return Order_item::whereHas('order', function ($q) use ($from, $to) {
                $q->whereBetween('created_at', [$from, $to])
                  ->whereIn('status', ['sent', 'received']);
            })
            ->with('book:id,title')
            ->get()
            ->groupBy('book_id')
            ->map(function ($items) {
                return [
                    'book_title'   => $items->first()->book->title,
                    'borrow_count' => $items->count(),
                ];
            })
            ->sortByDesc('borrow_count')
            ->values();
    }

    
    public function ordersSummary(string $from, string $to)
    {
        return Order::whereBetween('created_at', [$from, $to])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();
    }
}
