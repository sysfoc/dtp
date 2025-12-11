<?php

use App\Http\Controllers\ProfileController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TestController;



Route::get('/privacy-and-policy', function () {
    return view('privacy');
});
Route::get('/terms-and-conditions', function () {
    return view('terms');
});

Route::get('/create-symbolic-link', function () {
    try {
        // Ensure the 'livepointstable/storage/app/public' directory exists
        $target = realpath(__DIR__.'/../../server/storage/app/public');
        // The link should be created in the 'public_html/storage' directory
        $link = realpath(__DIR__.'/../..').'/public_html/storage';
        
        if (!$target) {
            throw new \Exception("Target directory does not exist: " . __DIR__.'/../../server/storage/app/public');
        }

        if (file_exists($link)) {
            unlink($link);
        }

        symlink($target, $link);
        return 'Symbolic link created successfully. Target: ' . $target . ', Link: ' . $link;
    } catch (\Exception $e) {
        return 'Failed to create symbolic link. ' . $e->getMessage();
    }
});

use App\Http\Controllers\YourControllerName;









Route::post('/book-ride', [BookingController::class, 'store'])
    ->name('book.ride');


Route::get('/', function () {
    return view('homepage');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/test', [TestController::class, 'index'])->name('upload.index');
Route::post('/store-data', [TestController::class, 'store'])->name('store.data');
Route::get('/download-file/{filepath}', [TestController::class, 'download'])->name('download.file');
  
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
