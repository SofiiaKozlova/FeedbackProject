<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;

Route::match(['GET', 'POST'], '/feedback', FeedbackController::class)
    ->name('feedback.index');
