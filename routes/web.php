<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\AiQuestionController;
use App\Http\Controllers\SyncProgressController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\LanguageController;

// Language route
Route::post('/language/{lang}', [LanguageController::class, 'change'])->name('language.change');

// YachayPlay Routes
Route::prefix('yachayplay')->name('yachayplay.')->group(function () {
    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Student routes
    Route::get('/estudiantes', [StudentController::class, 'index'])->name('students.index');
    Route::get('/estudiante/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/estudiante/{student}/mapa', [StudentController::class, 'show'])->name('students.map');
    
    // Game routes
    Route::get('/estudiante/{student}/juego/{game}', [GameController::class, 'play'])->name('games.play');
    Route::get('/estudiante/{student}/resultado/{game}', [GameController::class, 'result'])->name('games.result');
    
    // Progress routes
    Route::post('/progreso/guardar', [ProgressController::class, 'store'])->name('progress.store');
    
    // Teacher routes
    Route::prefix('docente')->name('teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/estudiante/{student}', [TeacherDashboardController::class, 'studentDetail'])->name('student-detail');
        
        // Student CRUD
        Route::get('/estudiantes/crear', [StudentController::class, 'create'])->name('students.create');
        Route::post('/estudiantes', [StudentController::class, 'store'])->name('students.store');
        Route::get('/estudiantes/{student}/editar', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/estudiantes/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/estudiantes/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        
        // Game CRUD
        Route::get('/juegos/crear', [GameController::class, 'create'])->name('games.create');
        Route::post('/juegos', [GameController::class, 'store'])->name('games.store');
        Route::get('/juegos/{game}/editar', [GameController::class, 'edit'])->name('games.edit');
        Route::put('/juegos/{game}', [GameController::class, 'update'])->name('games.update');
        Route::delete('/juegos/{game}', [GameController::class, 'destroy'])->name('games.destroy');
        
        // Question CRUD
        Route::get('/preguntas/crear', [QuestionController::class, 'create'])->name('questions.create');
        Route::post('/preguntas', [QuestionController::class, 'store'])->name('questions.store');
        Route::get('/preguntas/{question}/editar', [QuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/preguntas/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/preguntas/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    });
    
    // AI routes
    Route::get('/ia/generar-pregunta', [AiQuestionController::class, 'generate'])->name('ai.generate');
    
    // API routes for sync
    Route::prefix('api')->name('api.')->group(function () {
        Route::post('/sync-progress', [SyncProgressController::class, 'sync'])->name('sync-progress');
    });
});
