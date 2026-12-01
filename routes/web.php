<?php

use App\Http\Controllers\{AuthController, RegistoController, PerfilController, LigacaoController, InicioController,
    AdolescenteController, CriseController, SinalSintomaController, CalendarioController, EventoController,
    MedicacaoController, TomaController, ComentarioController};
use App\Models\Utilizador;
use Illuminate\Support\Facades\Route;

Route::model('adolescente', Utilizador::class);

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('registo', [RegistoController::class, 'create'])->name('registo');
    Route::post('registo', [RegistoController::class, 'store'])->name('registo.store');
    Route::get('forgot-password', [AuthController::class, 'showForgot'])->name('senha.esqueci');
    Route::post('forgot-password', [AuthController::class, 'forgot'])->name('senha.email');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [InicioController::class, 'index'])->name('inicio');

    Route::get('perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::patch('perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::get('perfil/exportar', [PerfilController::class, 'exportar'])->name('perfil.exportar');
    Route::delete('perfil', [PerfilController::class, 'destroy'])->name('perfil.destroy');

    Route::get('pedidos-acesso', [LigacaoController::class, 'create'])->name('pedidos.create');
    Route::post('pedidos-acesso', [LigacaoController::class, 'store'])->name('pedidos.store');
    Route::patch('ligacoes/{ligacao}', [LigacaoController::class, 'update'])->name('ligacoes.update');

    Route::get('adolescentes/{adolescente}', [AdolescenteController::class, 'show'])->name('adolescentes.show');

    Route::get('adolescentes/{adolescente}/crises', [CriseController::class, 'index'])->name('crises.index');
    Route::get('adolescentes/{adolescente}/crises/nova', [CriseController::class, 'create'])->name('crises.create');
    Route::post('adolescentes/{adolescente}/crises', [CriseController::class, 'store'])->name('crises.store');
    Route::get('videos/{video}', [CriseController::class, 'video'])->name('videos.show');

    Route::get('adolescentes/{adolescente}/sintomas', [SinalSintomaController::class, 'index'])->name('sintomas.index');
    Route::get('adolescentes/{adolescente}/sintomas/novo', [SinalSintomaController::class, 'create'])->name('sintomas.create');
    Route::post('adolescentes/{adolescente}/sintomas', [SinalSintomaController::class, 'store'])->name('sintomas.store');

    Route::get('adolescentes/{adolescente}/calendario', [CalendarioController::class, 'index'])->name('calendario.index');
    Route::post('adolescentes/{adolescente}/eventos', [EventoController::class, 'store'])->name('eventos.store');
    Route::get('eventos/{evento}', [EventoController::class, 'show'])->name('eventos.show');
    Route::post('eventos/{evento}/notas', [EventoController::class, 'nota'])->name('eventos.notas');
    Route::post('eventos/{evento}/confirmar', [EventoController::class, 'confirmar'])->name('eventos.confirmar');

    Route::get('adolescentes/{adolescente}/medicacao', [MedicacaoController::class, 'index'])->name('medicacao.index');
    Route::post('adolescentes/{adolescente}/medicacoes', [MedicacaoController::class, 'store'])->name('medicacoes.store');
    Route::post('tomas/{toma}/confirmar', [TomaController::class, 'confirmar'])->name('tomas.confirmar');

    Route::post('comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
});
