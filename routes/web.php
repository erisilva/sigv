<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SituacaoController;
use App\Http\Controllers\JustificativaController;
use App\Http\Controllers\ClassificacaoController;
use App\Http\Controllers\SolicitacaoController;
use App\Http\Middleware\EstaAtivo;

Auth::routes(['verify' => false, 'register' => false, 'reset' => false]);

# about page
Route::get('/about', function () {
    return view('about.about');
})->name('about')->middleware('auth');

Route::get('/', function () {
    #if the user is logged return index view, if not logged return login view
    if (Auth::check()) {
        return view('index');
    } else {
        return view('auth.login');
    }
});

Auth::routes(['verify' => false, 'register' => false]);

Route::get('/profile', [ProfileController::class, 'show'])->name('profile')->middleware(['auth', EstaAtivo::class]);

Route::post('/profile/update/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update')->middleware(['auth', EstaAtivo::class]);

Route::post('/profile/update/theme', [ProfileController::class, 'updateTheme'])->name('profile.theme.update')->middleware(['auth', EstaAtivo::class]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

# Permission::class

Route::get('/permissions/export/csv', [PermissionController::class, 'exportcsv'])->name('permissions.export.csv')->middleware(['auth', EstaAtivo::class]);

Route::get('/permissions/export/xls', [PermissionController::class, 'exportxls'])->name('permissions.export.xls')->middleware(['auth', EstaAtivo::class]); // Export XLS

Route::get('/permissions/export/pdf', [PermissionController::class, 'exportpdf'])->name('permissions.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/permissions', PermissionController::class)->middleware(['auth', EstaAtivo::class]);

# Role::class

Route::get('/roles/export/csv', [RoleController::class, 'exportcsv'])->name('roles.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/roles/export/xls', [RoleController::class, 'exportxls'])->name('roles.export.xls')->middleware(['auth', EstaAtivo::class]); // Export XLS

Route::get('/roles/export/pdf', [RoleController::class, 'exportpdf'])->name('roles.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/roles', RoleController::class)->middleware(['auth', EstaAtivo::class]);

# User::class

Route::get('/users/export/csv', [UserController::class, 'exportcsv'])->name('users.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/users/export/xls', [UserController::class, 'exportxls'])->name('users.export.xls')->middleware(['auth', EstaAtivo::class]); // Export XLS

Route::get('/users/export/pdf', [UserController::class, 'exportpdf'])->name('users.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/users', UserController::class)->middleware(['auth', EstaAtivo::class]);

# Log::class

Route::resource('/logs', LogController::class)->middleware(['auth', EstaAtivo::class])->only('show', 'index');

Route::get('/situacaos/export/csv', [SituacaoController::class, 'exportcsv'])->name('situacaos.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/situacaos/export/pdf', [SituacaoController::class, 'exportpdf'])->name('situacaos.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/situacaos', SituacaoController::class)->middleware(['auth', EstaAtivo::class]);

# Justificativa::class

Route::get('/justificativas/export/csv', [JustificativaController::class, 'exportcsv'])->name('justificativas.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/justificativas/export/pdf', [JustificativaController::class, 'exportpdf'])->name('justificativas.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/justificativas', JustificativaController::class)->middleware(['auth', EstaAtivo::class]);

# Classificação da Vaga::class

Route::get('/classificacaos/export/csv', [ClassificacaoController::class, 'exportcsv'])->name('classificacaos.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/classificacaos/export/pdf', [ClassificacaoController::class, 'exportpdf'])->name('classificacaos.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/classificacaos', ClassificacaoController::class)->middleware(['auth', EstaAtivo::class]);

# Solicitacao::class

Route::get('/solicitacaos/export/csv', [SolicitacaoController::class, 'exportcsv'])->name('solicitacaos.export.csv')->middleware(['auth', EstaAtivo::class]); // Export CSV

Route::get('/solicitacaos/export/xls', [SolicitacaoController::class, 'exportxls'])->name('solicitacaos.export.xls')->middleware(['auth', EstaAtivo::class]); // Export XLS

Route::get('/solicitacaos/export/pdf', [SolicitacaoController::class, 'exportpdf'])->name('solicitacaos.export.pdf')->middleware(['auth', EstaAtivo::class]); // Export PDF

Route::resource('/solicitacaos', SolicitacaoController::class)->middleware(['auth', EstaAtivo::class]);



