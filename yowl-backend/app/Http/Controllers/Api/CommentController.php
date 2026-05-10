<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Page;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       // DB::enableQueryLog();

        $query = Comment::query()->whereNull('parent_id')->where('is_hidden', false);

        $query->when($request->input('search'), function ($q, $search) {
            $q->where(function($subQuery) use ($search) {
                $subQuery->where('content', 'like', "%{$search}%")
                    ->orWhereHas('page', function($pageQuery) use ($search) {
                        $pageQuery->where('url', 'like', "%{$search}%")
                            ->orWhere('domain', 'like', "%{$search}%");
                    });
            });
        });

        $query->when($request->input('category'), function ($q, $categoryId) {
            $q->where('category_id', $categoryId);
        });

        $query->when($request->input('date'), function ($q, $date) {
            match ($date) {
                'week' => $q->where('created_at', '>=', now()->subWeek()),
                'month' => $q->where('created_at', '>=', now()->subMonth()),
                'year' => $q->where('created_at', '>=', now()->subYear()),
                default => null,
            };
        });

        $query->when($request->input('has_images'), function ($q, $hasImages) {
            if ($hasImages === 'with') {
                $q->whereHas('images');
            } elseif ($hasImages === 'without') {
                $q->whereDoesntHave('images');
            }
        });

        return $query->with([
            'user:id,pseudo,avatar_url',
            'category:id,name',
            'images',
            'page',
            'replies',
            'userVote'
        ])
            ->latest()
            ->get();

        //dd(DB::getQueryLog());
        //return $comments;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentRequest $request)
    {
        $validatedData = $request->validated();
        $commentData = Arr::except($validatedData, ['images', 'url']);

        if ($request->has('parent_id') && $validatedData['parent_id']) {
            $parentComment = Comment::findOrFail($validatedData['parent_id']);
            if ($parentComment->is_hidden) {
                return response()->json(['message' => 'Cannot reply to a hidden comment'], 400);
            }
            // If it's a reply, we don't need url and category_id
            $commentData['page_id'] = $parentComment->page_id;
            $commentData['category_id'] = $parentComment->category_id;
        } else {
            // We parse the URL to extract the domain
            $domain = parse_url($validatedData['url'], PHP_URL_HOST);

            $page = Page::firstOrCreate(
                ['url_hash' => hash('sha256', $validatedData['url'])],
                [
                    'url' => $validatedData['url'],
                    'domain' => $domain,
                ]
            );

            $commentData['page_id'] = $page->id;
        }

        $comment = $request->user()->comments()->create($commentData);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('comment_images', 'public');
                $comment->images()->create(['path' => $path]);
            }
        }

        return response()->json($comment->load(['user:id,pseudo,avatar_url', 'category:id,name', 'images', 'page']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        $comment->load([
            'user:id,pseudo,avatar_url',
            'category:id,name',
            'images',
            'page',
            'replies',
            'userVote'
        ]);

        return response()->json($comment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentRequest $request, Comment $comment)
    {
        //only the owner of the comment can modify it
        if ($request->user()->id !== $comment->user_id) {
            return response()->json(['message' => 'Unauthorized access'], 401);
        }

        $comment->update($request->validated());

        return response()->json($comment->load(['user:id,pseudo,avatar_url', 'category:id,name', 'images', 'replies']), 201);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment)
    {
        //only the owner of the comment can modify it
        if ($request->user()->id !== $comment->user_id) {
            return response()->json(['message' => 'Unauthorized access'], 401);
        }

        foreach ($comment->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $comment->delete();

        return response()->noContent();
    }

    public function rehabilitate(Comment $comment)
    {

        $comment->reports()->delete();

        $comment->is_hidden = false;
        $comment->save();

        return response()->json(['message' => 'Comment restored successfully.', 'comment' => $comment]);
    }

    public function getUnreportedComments()
    {
        return Comment::where('is_hidden', false)
        ->whereNull('parent_id')
        ->with(['user', 'category'])
        ->latest()
            ->get();
    }

    public function getReportedComments()
    {
        return Comment::where('is_hidden', true)
        ->whereNull('parent_id')
        ->with(['user', 'category'])
        ->latest()
            ->get();
    }

    public function getCommentsByUser($userId)
    {
        return Comment::where('user_id', $userId)
        ->whereNull('parent_id')
        ->with(['user', 'category', 'page', 'images'])
        ->latest()
            ->get();
    }

    public function hide(Comment $comment)
    {
        $comment->is_hidden = true;
        $comment->save();

        return response()->json(['message' => 'Comment hidden successfully.', 'comment' => $comment]);
    }
}
