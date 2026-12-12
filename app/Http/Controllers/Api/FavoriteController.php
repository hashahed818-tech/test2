<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        return response()->json($request->user()->favorites);
    }

    public function toggle(Request $request, Book $book)
{
    $user = $request->user();

    
    $exists = DB::table('favorites')
        ->where('user_id', $user->id)
        ->where('book_id', $book->id)
        ->exists();

    if ($exists) {
        DB::table('favorites')
            ->where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->delete();
        $message = 'Removed from Favorites';
    } else {
        DB::table('favorites')->insert([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $message = 'Added to Favorites';
    }

    return response()->json(['message' => $message]);
}
}
