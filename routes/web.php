<?php

use App\Http\Controllers\ContaBancariaController;
use App\Http\Controllers\NfSeController;
use App\Http\Controllers\OpenFinanceController;
use App\Http\Controllers\EstabelecimentoController;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\PlanoContasController;
use App\Http\Controllers\TituloController;
use App\Http\Controllers\UploadSpedController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', [WelcomeController::class, 'dashboard'])->name('dashboard');

    // Open Finance
    Route::get('/openfinance', [OpenFinanceController::class, 'index'])->name('openfinance.index');
    Route::get('/openfinance/callback', [OpenFinanceController::class, 'callback'])->name('openfinance.callback');

    // NFS-e
    Route::get('/nfse', [NfSeController::class, 'index'])->name('nfse.index');
    Route::get('/nfse/create', [NfSeController::class, 'create'])->name('nfse.create');
    Route::get('/nfse/{nfse}/edit', [NfSeController::class, 'edit'])->name('nfse.edit');
    Route::get('/nfse/{nfse}/xml', [NfSeController::class, 'xml'])->name('nfse.xml');

    // Upload SPED / MANAD
    Route::get('/upload-sped', [UploadSpedController::class, 'index'])->name('upload-sped.index');
    Route::get('/upload-sped/{uploadSped}/download', [UploadSpedController::class, 'download'])->name('upload-sped.download');

    // Títulos (Contas a Pagar / Receber)
    Route::get('/titulos', [TituloController::class, 'index'])->name('titulos.index');
    Route::get('/titulos/create', [TituloController::class, 'create'])->name('titulos.create');
    Route::get('/titulos/{titulo}/edit', [TituloController::class, 'edit'])->name('titulos.edit');

    // Pessoas
    Route::get('/pessoas', [PessoaController::class, 'index'])->name('pessoas.index');
    Route::get('/pessoas/create', [PessoaController::class, 'create'])->name('pessoas.create');
    Route::get('/pessoas/{pessoa}/edit', [PessoaController::class, 'edit'])->name('pessoas.edit');

    // Contas Bancárias
    Route::get('/contas-bancarias', [ContaBancariaController::class, 'index'])->name('contas-bancarias.index');
    Route::get('/contas-bancarias/create', [ContaBancariaController::class, 'create'])->name('contas-bancarias.create');
    Route::get('/contas-bancarias/{conta}/edit', [ContaBancariaController::class, 'edit'])->name('contas-bancarias.edit');

    // Estabelecimentos
    Route::get('/estabelecimentos', [EstabelecimentoController::class, 'index'])->name('estabelecimentos.index');
    Route::get('/estabelecimentos/create', [EstabelecimentoController::class, 'create'])->name('estabelecimentos.create');
    Route::get('/estabelecimentos/{estabelecimento}/edit', [EstabelecimentoController::class, 'edit'])->name('estabelecimentos.edit');

    // Plano de Contas
    Route::get('/plano-contas', [PlanoContasController::class, 'index'])->name('plano-contas.index');
    Route::get('/plano-contas/create', [PlanoContasController::class, 'create'])->name('plano-contas.create');
    Route::get('/plano-contas/{conta}/edit', [PlanoContasController::class, 'edit'])->name('plano-contas.edit');
    Route::get('/plano-contas/seed', [PlanoContasController::class, 'seed'])->name('plano-contas.seed');
});
