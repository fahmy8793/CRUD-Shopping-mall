
<?php
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\CustomerFileController;
use Illuminate\Support\Facades\Route;

Route::prefix('customers')->group(function () {
    Route::get('/', [CustomerController::class, 'index']);
    Route::post('/', [CustomerController::class, 'store']);
    Route::get('{id}', [CustomerController::class, 'show']);
    Route::put('{id}', [CustomerController::class, 'update']);
    Route::delete('{id}', [CustomerController::class, 'destroy']);

    Route::post('{id}/logo', [CustomerFileController::class, 'uploadLogo']);
    Route::post('{id}/images', [CustomerFileController::class, 'uploadImages']);
    Route::delete('{id}/images/{imageId}', [CustomerFileController::class, 'deleteImage']);

    Route::get('{id}/tenant-card', [CustomerController::class, 'tenantCard']);
});
