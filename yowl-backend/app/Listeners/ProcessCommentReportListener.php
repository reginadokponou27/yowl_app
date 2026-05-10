<?php

namespace App\Listeners;

use App\Events\CommentWasReported;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ProcessCommentReportListener
{
    const REPORT_LIMIT = 5;
    const WARNING_LIMIT = 3;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommentWasReported $event): void
    {
        $comment = $event->comment;

        if($comment->is_hidden) {
            return;
        }

        $reportCount = $comment->reports()->where('status', 'pending')->count();

        if($reportCount >= self::REPORT_LIMIT) {
            $comment->update(['is_hidden' => true]);

            $comment->reports()->where('status', 'pending')->update(['status' => 'awaiting_review']);
        }
    }
}
