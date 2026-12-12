<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function store(Request $request){
        if(!$request->user()->isLibrarian()){
            return response()->json([
                'message'=>'unAuthorization'
            ],403);
        }
        $validated=$request->validate([
            'title'=>'required|string|max:255',
            'category_id'=>'required|exists:categories,id',
            'author'=>'required|string|max:255',
            'quantity'=>'required|integer|min:0',
            'price'=>'required|numeric|min:0',
            'description'=>'nullable|string'
        ]);
        $book=Book::create($validated);
        return response()->json($book,201);
    }


    public function index(Request $request){
        $quary=Book::with('category');

        if($request->has('category_id')){
            $quary->where('category_id',$request->category_id);
        }
        if($request->has('search')){
            $quary->search($request->search);
        }
        return response()->json($quary->get());
    }


    public function show( $id){
        $book=Book::with('category')->findOrFail($id);
        return response()->json($book);
    }
}
