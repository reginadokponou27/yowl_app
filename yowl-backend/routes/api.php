<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\CommentReportController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UserStatsController;
use App\Http\Controllers\Api\VoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//public routes
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.forgot-password');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.reset');

//routes for email verification
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
    ->middleware(['signed'])->name('verification.verify');

Route::post('/email/verification-notification', [AuthController::class, 'resend'])
    ->middleware(['auth:sanctum', 'throttle:6,1'])->name('verification.send');

//protected routes that need valid token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    //profiles users routes
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::delete('profile', [ProfileController::class, 'destroy']);

    Route::middleware('verified')->group(function () {
        Route::apiResource('comments', CommentController::class);

        //get all categories (no admin rights needed)
        Route::get('/categories', [CategoryController::class, 'index']);

        //get user statistics
        Route::get('/user/stats', [UserStatsController::class, 'index']);

        Route::get('/users/comments/{user}', [CommentController::class, 'getCommentsByUser']);

        Route::post('/contact', [ContactController::class, 'store']);

        //routes for votes
        Route::post('/comments/{comment}/upvote', [VoteController::class, 'upvote'])
            ->name('comments.upvote');

        Route::post('/comments/{comment}/downvote', [VoteController::class, 'downvote'])
            ->name('comments.downvote');

        // Delete a vote
        Route::delete('/comments/{comment}/vote', [VoteController::class, 'removeVote'])
            ->name('comments.vote.remove');

        // Obtain the voting status for a comment
        Route::get('/comments/{comment}/vote-status', [VoteController::class, 'getVoteStatus'])
            ->name('comments.vote.status');

        // Get all user votes
        Route::get('/user/votes', [VoteController::class, 'userVotes'])
            ->name('user.votes');

        Route::get('/comments/report', [CommentReportController::class, 'index']);
        Route::post('/comments/{comment}/report', [CommentReportController::class, 'store']);

        // --- Moderator and Admin routes for comment management ---
        Route::middleware('can:manage-comments')->group(function () {
            Route::post('/admin/comments/{comment}/rehabilitate', [CommentController::class, 'rehabilitate'])
                ->name('admin.comments.rehabilitate');

            //routes to get reported and unreported comments
            Route::get('/admin/comments/unreported', [CommentController::class, 'getUnreportedComments']);
            Route::get('/admin/comments/reported', [CommentController::class, 'getReportedComments']);

            Route::post('/comments/{comment}/hide', [CommentController::class, 'hide'])->name('comments.hide');

            //get admin dashboard kpis
            Route::get('/dashboard/kpis', [DashboardController::class, 'index']);
        });

        // --- Admin-only routes ---
        Route::middleware('can:manage-users')->group(function () {
            Route::apiResource('categories', CategoryController::class)->except(['index']);
            Route::apiResource('contact', ContactController::class)->except(['store']);

            //users management routes
            Route::get('/users', [UserController::class, 'index']);
            Route::get('/users/{user}', [UserController::class, 'show']);
            Route::post('/users/{user}/suspend', [UserController::class, 'suspend']);
            Route::delete('/users/{user}', [UserController::class, 'destroy']);

            Route::post('/change-role/{user}', [ProfileController::class, 'changeUserRole']);

            Route::get('/users-suspended', [UserController::class, 'getSuspendedUsers']);
            Route::get('/users-not-suspended', [UserController::class, 'getNotSuspendedUsers']);
        });
    });
});
