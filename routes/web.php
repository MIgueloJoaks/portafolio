<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortafolioController;

Route::get('/', [PortafolioController::class, 'index'])->name('portafolio.index');
Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
Route::get('/experiencia', [ExperienciaController::class, 'index'])->name('experiencia.index');
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');