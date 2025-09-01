<?php
// use App\Http\Controllers\ResourceUserController;
use App\Http\Controllers\CommentController;
// use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
// Nested Routes
    
    // Route::resource('users.comments',CommentController::class);
     
       Route::resource('users.comments',CommentController::class)->shallow();

// Route for ResourceUserController file

// Route::resource('users',ResourceUserController::class);

//    Route::resource('users',ResourceUserController::class)->except([
//     'index','create','edit'
//    ]);

    //   Route::resource('users',ResourceUserController::class)->except([
    //     'index','create','edit'
    //    ]);

    // Route::resource('users',ResourceUserController::class)->names([
    //     'create' => 'users.build',
    //     'show' => 'users.view'
    // ]);


// Routes for UserController file

// Route::controller(UserController::class)->group(function(){
//     Route::get('/','showAllUser')->name('home');

//     Route::get('/singleUser/{id}','showSingleUser')->name('view.user');
    
//     Route::put('/update/{id}','updateUser')->name('update.user');

//     Route::get('/updatePage/{id}','updatePage')->name('update.page');
    
//     Route::get('/delete/{id}','deleteUser')->name('delete.user');
    
//     Route::post('/add','addUser')->name('addUser');
// });


// Route::view('/newuser','addUser');

    

