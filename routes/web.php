<?php

use App\Http\Controllers\TranscriptionController;
use App\Http\Controllers\ProfileController;
use App\Models\TranscriptionJob; // <-- We added this!
use Illuminate\Support\Facades\Route;

// Public Marketing Pages
Route::get('/', function () {
    return view('welcome'); // The new landing page
})->name('home');

Route::get('/pricing', function () {
    return view('pricing'); // The new pricing page
})->name('pricing');

// The clean workspace
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// The new dedicated Library page
Route::get('/library', function () {
    $jobs = App\Models\TranscriptionJob::whereHas('mediaFile', function ($query) {
        $query->where('user_id', auth()->id());
    })->latest()->get();

    return view('library', ['jobs' => $jobs]);
})->middleware(['auth', 'verified'])->name('library');


Route::middleware('auth')->group(function () {
    // --- Your New AI Routes ---
    Route::post('/upload', [TranscriptionController::class, 'upload'])->name('upload');

    Route::get('/latest-job', function () {
        return TranscriptionJob::whereHas('mediaFile', function ($query) {
            $query->where('user_id', auth()->id());
        })->latest()->first();
    });

    // --- Billing Routes ---
    Route::get('/billing', function () {
        return view('billing');
    })->name('billing');

    Route::post('/billing/process', function (\Illuminate\Http\Request $request) {
        // In a real app, Stripe code goes here. For the demo, we just add the credits!
        $creditsToAdd = $request->input('credits', 0);
        auth()->user()->increment('credits', $creditsToAdd);

        return back()->with('status', "Success! {$creditsToAdd} credits have been added to your account.");
    })->name('billing.process');

    Route::get('/export/{job}/pdf', [\App\Http\Controllers\TranscriptionController::class, 'exportPdf'])->name('export.pdf');

    Route::post('/chat/{job}', [\App\Http\Controllers\TranscriptionController::class, 'chat'])->name('chat');
    // --------------------------

    // --- Your Existing Profile Routes ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';