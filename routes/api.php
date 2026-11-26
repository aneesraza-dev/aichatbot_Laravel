<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Route::get("/chat",function(){
//     return response()->json(
//         [
//             "status"=>200,
//             "message"=>"hello aptech korangi"
//         ]
//     );
// });
Route::post("/chat",[ChatbotController::class,"chat"])->name("chat");