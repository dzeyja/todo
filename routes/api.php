<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserController::class, 'login']);

Route::get('/articles', [ArticleController::class, 'getArticles']);
Route::get('/articles/{id}', [ArticleController::class, 'getArticleById']);

Route::post('/article/comments', [CommentController::class, 'sendComment']);
Route::get('/article/{id}/comments', [CommentController::class, 'getCommentsByArticleId']);
