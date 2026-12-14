<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerabotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', [PerabotController::class, 'beranda'])->name('beranda');
Route::get('/koleksi', [PerabotController::class, 'katalog'])->name('koleksi.index');

Route::get('/media/{path}', function (string $path) {
    $normalizedPath = ltrim($path, '/');

    if ($normalizedPath === '' || str_contains($normalizedPath, '..')) {
        abort(404);
    }

    if (Storage::disk('public')->exists($normalizedPath)) {
        return Storage::disk('public')->response($normalizedPath);
    }

    $imagesBase = realpath(public_path('images'));
    $candidatePath = realpath(public_path('images/' . $normalizedPath));

    if (
        $imagesBase !== false &&
        $candidatePath !== false &&
        str_starts_with($candidatePath, $imagesBase . DIRECTORY_SEPARATOR) &&
        is_file($candidatePath)
    ) {
        $mimeType = mime_content_type($candidatePath) ?: 'application/octet-stream';

        return response()->file($candidatePath, [
            'Content-Type' => $mimeType,
        ]);
    }

    abort(404);
})->where('path', '.*')->name('media.show');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::post('/kontak', function (Request $request) {
    $validated = $request->validate([
        'nama'   => ['required', 'string', 'max:120'],
        'email'  => ['required', 'email', 'max:150'],
        'subjek' => ['required', 'string', 'max:150'],
        'pesan'  => ['required', 'string', 'max:2000'],
    ], [
        'nama.required'   => 'Nama lengkap wajib diisi.',
        'email.required'  => 'Alamat email wajib diisi.',
        'email.email'     => 'Format alamat email tidak valid.',
        'subjek.required' => 'Subjek pesan wajib diisi.',
        'pesan.required'  => 'Isi pesan wajib diisi.',
    ]);

    return back()->with(
        'success',
        'Terima kasih, ' . $validated['nama'] . '. Pesan Anda terkait "' . $validated['subjek'] . '" telah diterima.'
    );
})->name('kontak.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/perabot/export-pdf', [PerabotController::class, 'exportPdf'])->name('perabot.export.pdf');
    Route::get('/perabot/{perabot}/export-pdf', [PerabotController::class, 'exportSinglePdf'])->name('perabot.export.single');
    Route::resource('perabot', PerabotController::class);
});