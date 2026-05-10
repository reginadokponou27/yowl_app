<?php

namespace App\Http\Controllers\Api;

use App\Events\CommentVoted;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentVote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    /**
     * Manages a positive vote (upvote) on a comment.
     */
    public function upvote(Request $request, Comment $comment) {
        return $this->vote($request->user(), $comment, 1);
    }

    /**
     * Manages a negative vote (downvote) on a comment.
     */
    public function downvote(Request $request, Comment $comment)
    {
        return $this->vote($request->user(), $comment, -1);
    }

    /**
     * Generic vote handler
     */
    private function vote($user, Comment $comment, int $voteType)
    {
        // Empêcher de voter sur son propre commentaire
        if($user->id === $comment->user_id) {
            return response()->json([
                'message' => 'You cannot vote on your own comment'
            ], 403);
        }

        // Utiliser une transaction pour garantir la cohérence
        DB::beginTransaction();

        try {
            $existingVote = $comment->votes()->where('user_id', $user->id)->first();

            if($existingVote) {
                if($existingVote->vote_type === $voteType) {
                    // Annuler le vote si c'est le même type
                    $existingVote->delete();
                    $message = 'Vote canceled';
                } else {
                    // Changer le vote si c'est un type différent
                    $existingVote->update(['vote_type' => $voteType]);
                    $message = 'Vote updated';
                }
            } else {
                // Créer un nouveau vote
                $comment->votes()->create([
                    'user_id' => $user->id,
                    'vote_type' => $voteType,
                ]);
                $message = 'Vote saved';
            }

            // Mettre à jour les compteurs et le score directement
            $this->updateCommentScore($comment);

            DB::commit();

            // Recharger le commentaire avec les nouvelles valeurs
            $comment->refresh();

            return response()->json([
                'message' => $message,
                'comment' => [
                    'id' => $comment->id,
                    'upvotes' => $comment->upvotes,
                    'downvotes' => $comment->downvotes,
                    'score' => $comment->score
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'An error occurred while processing your vote',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Met à jour les compteurs de votes et le score d'un commentaire
     */
    private function updateCommentScore(Comment $comment): void
    {
        $upvotes = $comment->votes()->where('vote_type', 1)->count();
        $downvotes = $comment->votes()->where('vote_type', -1)->count();
        $score = $upvotes - $downvotes;

        $comment->update([
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
            'score' => $score
        ]);
    }

    /**
     * Obtenir le statut du vote de l'utilisateur pour un commentaire
     */
    public function getVoteStatus(Request $request, Comment $comment)
    {
        $vote = $comment->votes()
            ->where('user_id', $request->user()->id)
            ->first();

        return response()->json([
            'voted' => $vote !== null,
            'vote_type' => $vote ? $vote->vote_type : null
        ]);
    }

    /**
     * Obtenir tous les votes de l'utilisateur connecté
     */
    public function userVotes(Request $request)
    {
        $votes = CommentVote::where('user_id', $request->user()->id)
            ->with('comment')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($votes);
    }

    /**
     * Supprimer un vote
     */
    public function removeVote(Request $request, Comment $comment)
    {
        $deleted = $comment->votes()
            ->where('user_id', $request->user()->id)
            ->delete();

        if ($deleted) {
            // Mettre à jour les scores
            $this->updateCommentScore($comment);
            $comment->refresh();

            return response()->json([
                'message' => 'Vote removed',
                'comment' => [
                    'id' => $comment->id,
                    'upvotes' => $comment->upvotes,
                    'downvotes' => $comment->downvotes,
                    'score' => $comment->score
                ]
            ]);
        }

        return response()->json([
            'message' => 'No vote found to remove'
        ], 404);
    }
}
