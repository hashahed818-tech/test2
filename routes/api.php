<?php

use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\LibrarianOrderController;
use App\Http\Controllers\Api\LibrarianReportController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
Route::post('logout',[AuthController::class,'logout']);

Route::get('books',[BookController::class,'index']);
Route::get('books/{book_id}',[BookController::class,'show']);
Route::post('books',[BookController::class,'store']);

Route::post('orders', [OrderController::class, 'store']);
Route::get('orders', [OrderController::class, 'index']);
Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);

    
    Route::get('librarian/orders', [LibrarianOrderController::class, 'index']);
    Route::patch('librarian/orders/{order}', [LibrarianOrderController::class, 'updateStatus']);


    
    Route::get('favorites', [FavoriteController::class, 'index']);
    Route::post('favorites/{book}', [FavoriteController::class, 'toggle']);
    Route::get('categories',[\App\Http\Controllers\Api\CategoryController::class,'index']);
    

    Route::get('notifications',function(Request $request){
        return response()->json([
        'all'=>$request->user()->notifications,
        'unread'=>$request->user()->unreadNotifications,
        ]);
    }
    );

Route::prefix('librarian/reports')->group(function () {
    Route::get('borrowed-books', [LibrarianReportController::class, 'borrowedBooks']);
    Route::get('orders-summary', [LibrarianReportController::class, 'ordersSummary']);
});

});

