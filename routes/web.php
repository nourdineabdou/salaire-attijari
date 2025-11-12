<?php

use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('home');
});


//Route::get('test', [App\Http\Controllers\MealController::class, 'test']);

Auth::routes();

Route::group(['middleware' => ['auth'], 'prefix' => 'dashboard'], function () {
    Route::get('', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});


Route::group(['middleware' => ['auth'], 'prefix' => 'structures'], function () {
    Route::get('', function () {
        $baseFolder = resource_path('views/pages/structures'); // Replace with your folder path
        $folders = collect(File::directories($baseFolder))
            ->map(function ($folder) use ($baseFolder) {
                $folderName = basename($folder);
                return [
                    'slug' => $folderName,
                    'title' => str_replace('_', ' ', ucfirst($folderName)),
                    'creation_time' => filemtime($folder)
                ];
            })
            ->sortBy('creation_time')
            ->values();
        return view('pages.structures.index', compact('folders'));
    })->name('structures.index');
});
// Route::get('/language/switch/{locale}', [LanguageController::class, 'switchLanguage'])->name('language.switch');

// Route::get('/language/switch/{locale}', [LanguageController::class, 'switchLanguage'])->name('language.switch');
// Route::get('/translations', [LanguageController::class, 'getTranslations'])->name('translations');

// change language ar ou fr ou en
Route::get('/language/switch/{locale}', [LanguageController::class, 'switchLanguage'])->name('language.switch');
// routes for salaires
Route::group(['middleware' => ['auth'], 'prefix' => 'salaires'], function () {
    Route::get('/{id}', [App\Http\Controllers\SalireController::class, 'index'])->name('salaires.index');
    Route::get('/create/{id}', [App\Http\Controllers\SalireController::class, 'create'])->name('salaires.create');
    Route::post('/store/{id}', [App\Http\Controllers\SalireController::class, 'store'])->name('salaires.store');
    Route::delete('/destroy/{id}', [App\Http\Controllers\SalireController::class, 'destroy'])->name('salaires.destroy');
    // export salaires
    Route::get('/export/{id}', [App\Http\Controllers\SalireController::class, 'download'])->name('salaires.export');
    // dowload_file
    Route::get('/download/{id}', [App\Http\Controllers\SalireController::class, 'download'])->name('salaires.download');
});

// routes for matricules
Route::group(['middleware' => ['auth'], 'prefix' => 'matricules'], function () {
    Route::get('', [App\Http\Controllers\MatriculeController::class, 'index'])->name('matricules.index');
    Route::get('/create', [App\Http\Controllers\MatriculeController::class, 'create'])->name('matricules.create');
    Route::post('/store', [App\Http\Controllers\MatriculeController::class, 'store'])->name('matricules.store');
    Route::get('/edit/{matricule}', [App\Http\Controllers\MatriculeController::class, 'edit'])->name('matricules.edit');
    Route::put('/update/{matricule}', [App\Http\Controllers\MatriculeController::class, 'update'])->name('matricules.update');
    Route::delete('/destroy/{matricule}', [App\Http\Controllers\MatriculeController::class, 'destroy'])->name('matricules.destroy');
});

//comptes.rejets.update
Route::post('/comptes/rejets/update', [App\Http\Controllers\SalireController::class, 'updateRejets'])->name('comptes.rejets.update');


Route::get('blade_test', function () {
    return view('emails.user_created' , [
        'name' => 'John Doe',
        'password' => 'securepassword123'
    ]);
});

Route::post('/gpg/decrypt', [CaisseController::class, 'decrypt']);
