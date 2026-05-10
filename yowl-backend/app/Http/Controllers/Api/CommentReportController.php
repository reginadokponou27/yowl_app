<?php

namespace App\Http\Controllers\Api;

use App\Events\CommentWasReported;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentReportController extends Controller
{
     public function index()
    {
        return Comment::whereNull('parent_id')->where('is_hidden', true)->with(['user:id,pseudo,avatar_url', 'category:id,name', 'images', 'page', 'replies'])->latest()->get();
    }
    public function store(ReportRequest $request, Comment $comment) {
        $user = $request->user();

        if($user->id === $comment->user_id) {
            return response()->json(['message' => 'You cannot report your own comment.'], 403);
        }

        $report = $comment->reports()->firstOrCreate(
            ['reporter_id' => $user->id],
            ['reason' => $request->validated('reason')]
        );

        if($report->wasRecentlyCreated) {
            event(new CommentWasReported($comment));
            return response()->json(['message' => 'The comment has been reported'], 201);
        }

        return response()->json(['message' => 'You have already reported this comment.']);
    }
}
