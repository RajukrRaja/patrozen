<?php

use App\Http\Controllers\Api\DailyBlogPublisherController;
use App\Http\Middleware\AuthenticateBlogPublisher;
use Illuminate\Support\Facades\Route;

Route::prefix('blog-publisher')
    ->middleware(['throttle:30,1', AuthenticateBlogPublisher::class])
    ->group(function (): void {
        Route::get('/status', [DailyBlogPublisherController::class, 'status']);
        Route::get('/articles', [DailyBlogPublisherController::class, 'articles']);
        Route::post('/daily', [DailyBlogPublisherController::class, 'publish']);
        Route::post('/manual', [DailyBlogPublisherController::class, 'publishManual']);
    });
