<?php

use App\Http\Controllers\Api\PostApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostApiController::class)->names('api.posts');
