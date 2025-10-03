<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\UserController;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// alll listings
Route::get('/',[ListingController::class, 'index']);
// Route::get('/', function () {
//     return view('listings', [
//         // 'heading' => 'Latest Listings',
//         'listings' => Listing::all()
//         // 'listings' => 
//         // [
//         //     [
//         //         'id' =>1,
//         //         'title' =>'Listing One',
//         //         'description' => 'Listing description'
//         //     ],
//         //     [
//         //         'id' =>1,
//         //         'title' =>'Listing Two',
//         //         'description' => 'Listing description'
//         //     ]
//         // ]

//     ]);
// });


//show create form
Route::get('/listings/create',[ListingController::class, 'create'])->middleware('auth');


// Store listing data
Route::post('/listings',[ListingController::class, 'store'])->middleware('auth');


//show edit form
Route::get('/listings/{listing}/edit',[ListingController::class, 'edit'])->middleware('auth');

//edit submit to update
Route::put('/listings/{listing}',[ListingController::class, 'update'])->middleware('auth');


// delete listing
Route::delete('/listings/{listing}',[ListingController::class, 'destroy'])->middleware('auth');


// manage listings
Route::get('/listings/manage',[ListingController::class, 'manage'])->middleware('auth');


// single listing
Route::get('/listings/{listing}',[ListingController::class, 'show']);


// show register create form
Route::get('/register',[UserController::class, 'create']);


// create users
Route::post('users',[UserController::class, 'store']);

Route::post('/logout',[UserController::class, 'logout'])->middleware('auth');

// show login create form
Route::get('login',[UserController::class, 'login'])->name('login');

Route::post('/users/authenticate',[UserController::class,'authenticate']);
 






// Route::get('/listings/{listing}', function (Listing $listing) {

//     // $listing = Listing::find($id);
//         return view('listing', ['listing' => $listing]);
// });

// Route::get('/hello', function () {
//     return response('hello world', 200)->header('Content-Type', 'text/plain');
// });

// Route::get('/posts/{id}', function ($id) {
//     // ddd($id); // die dump debug
//     return response('Post ' . $id);
// })->where('id', '[0-9]+');

// Route::get('/search', function (Request $request) {
//     return $request->name . ' ' . $request->city . ' ' . $request->phone;
// });

