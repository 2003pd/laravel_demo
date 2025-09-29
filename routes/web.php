<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AdminAuthController;
use App\Models\Contact;
use App\Http\Controllers\BlogVideoController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;



// home page route

Route::get('/', [HomepageController::class, 'index']);
// Route::get('/', function () {
//     $heroText = "This is data passed from route";
//     $subText = "This is the subtext passed from route";
//     return view('Homepage', compact('heroText', 'subText'));
// });

// about page route
Route::get('/about', [AboutController::class, 'index']);
Route::get('/mission', function () {
    return view('about/mission');
});
Route::get('/vision', function () {
    return view('about/vision');
});
Route::get('/team', function () {
    return view('about/team');
});

// authentication related route

Route::get('register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('register', [AuthController::class, 'register'])->name('register');

Route::get('login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
   Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('user/{id}/edit', [AuthController::class, 'edit'])->name('user.edit');
    Route::put('user/{id}', [AuthController::class, 'update'])->name('user.update');
    Route::delete('user/{id}', [AuthController::class, 'destroy'])->name('user.destroy');
});


// post related routes


Route::get('/files', [FileController::class, 'index']);
Route::get('/files/upload', [FileController::class, 'create']);
Route::post('/files/upload', [FileController::class, 'store']);


// Admin login routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin dashboard route (protected)

Route::get('/admin/dashboard', function () {
    $contacts = Contact::latest()->get(); // fetch all contacts
    return view('admin.dashboard', compact('contacts'));
})->middleware('auth:admin')->name('admin.dashboard');

// Public contact form submission
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact/contact', function () {
    return view('contact.contact');
});



// Admin contacts page (protected)
Route::get('/admin/contacts', [ContactController::class, 'index'])
    ->middleware('auth:admin')
    ->name('admin.contacts');
    

// blog video routes

Route::get('/blog-videos', [BlogVideoController::class, 'index'])->name('blog.videos');
Route::get('/blog-videos/create', [BlogVideoController::class, 'create'])->name('blog.videos.create');
Route::post('/blog-videos', [BlogVideoController::class, 'store'])->name('blog.videos.store');


// portfoilio routes

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/portfolio/create', [PortfolioController::class, 'create'])->name('portfolio.create');
Route::post('/portfolio', [PortfolioController::class, 'store'])->name('portfolio.store');
Route::get('/portfolio/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit');
Route::put('/portfolio/{portfolio}', [PortfolioController::class, 'update'])->name('portfolio.update');
Route::delete('/portfolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');

// Route::get('/teammember/leaddev', function () {
//     return view('teammember.leaddev');
// });
// Route::get('/teammember/promag', function () {
//     return view('teammember.promag');
// });
Route::get('/teammember/{any}', function ($any) {
    return view('teammember.'.$any);
})->where('any', '.*'); 
use App\Models\Product;

// Route::get('/products/{id}', function ($id) {
//     $product = Product::findOrFail($id);
//     return view('products.show', compact('product'));
// });



// product routes


Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
    ->name('reviews.store')
    ->middleware('auth');










    