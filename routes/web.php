<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenerarTarjetaController;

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

Route::get('/', function () {
    return phpinfo();
});

Route::get('/api/Tarjetas/pre', [GenerarTarjetaController::class, 'pre']);
Route::post('/view', [GenerarTarjetaController::class, 'view']);
Route::get('qr-code', function () {

    
   /**$path = public_path().'/qr-code.png';
 
    $filename = '/qr-code.png';
    QRCode::text('QR Code Generator for Laravel!')
        ->setOutfile($path )
        ->png();
    return '<img src=' . $filename . '>';*/
  });
