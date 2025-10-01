<?php
use App\Http\Controllers\OfferController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ReclamationController;
use Illuminate\Support\Facades\Route;
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

Route::middleware(['auth'])->group(function () {
    Route::get('/users', [ProfileController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [ProfileController::class, 'destroyy'])->name('users.destroyy');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->middleware(['auth'])->name('dashboard');
     Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
     Route::get('/offers/create', [OfferController::class, 'create'])->name('offers.create');
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::get('/offer/{id}', [OfferController::class, 'show'])->name('offers.show');
     Route::get('/offers/{id}/edit', [OfferController::class, 'edit'])->name('offers.edit');
Route::put('/offers/{id}', [OfferController::class, 'update'])->name('offers.update');
Route::delete('/offers/{id}', [OfferController::class, 'destroy'])->name('offers.destroy');
Route::get('/applications', [ApplicationController::class, 'indexx'])->name('applications.index');
 Route::post('/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
Route::get('reclamations', [App\Http\Controllers\ReclamationController::class, 'indexx'])->name('reclamationss.index');
    Route::post('reclamations/{id}/status', [App\Http\Controllers\ReclamationController::class, 'updateStatus'])->name('reclamations.updateStatus');
});


// Page d'accueil ou dashboard


// Routes pour les offres
Route::middleware(['auth'])->group(function () {
   
    Route::get('/offer', [OfferController::class, 'indexx'])->name('offers.indexx');
    
    
    Route::get('/offers/{id}', [OfferController::class, 'details'])->name('offers.details');
   
 Route::post('/offers/{id}/apply', [ApplicationController::class, 'store'])->name('offers.apply');
Route::get('/offer/{id}/apply', [ApplicationController::class, 'create'])->name('applications.create');

    Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
     Route::get('/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.my');
    Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
    Route::put('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

     Route::get('/my-reclamations', [ReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamation/create', [ReclamationController::class, 'create'])->name('reclamations.create');
    Route::post('/reclamation', [ReclamationController::class, 'store'])->name('reclamations.store');
    Route::delete('/reclamation/{reclamation}', [ReclamationController::class, 'destroy'])->name('reclamations.destroy');
    Route::get('/reclamation/{reclamation}/edit', [ReclamationController::class, 'edit'])->name('reclamations.edit');
Route::put('/reclamation/{reclamation}', [ReclamationController::class, 'update'])->name('reclamations.update');
    // tu peux ajouter edit, update, delete si nécessaire
});


    
   

   




require __DIR__.'/auth.php';
