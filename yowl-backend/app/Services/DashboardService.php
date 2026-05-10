<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Models\Comment;
use App\Models\Page;


class DashboardService
{

    public function getDashboardKpis() : array
    {
        return [
            'totalUsers' => $this->getTotalUsers(),
            'totalComments' => $this->getTotalComments(),
            'totalPagesCommented' => $this->getTotalPagesCommented(),
            'mostCommentedPages' => $this->getMostCommentedPages(),
            'totalUsersLast30Days' => $this->getTotalUsersLast30Days(),
            'fourMostRecentComments' => $this->getFourMostRecentComments(),
            'newUsersPerMonth' => $this->getNewUsersPerMonth(),
            'commentsPerCategory' => $this->getCommentsPerCategory(),
            'top5DomainsPerComments' => $this->getTop5DomainsPerComments(),

            // New KPIs
            'engagementRate' => $this->getEngagementRate(),
            'retentionRate' => $this->getRetentionRate(),
            'commentsHealthScore' => $this->getCommentsHealthScore(),
        ];
    }

    private function getTotalUsers()
    {
        return User::count();
    }

    private function getTotalComments()
    {
        return Comment::count();
    }

    private function getTotalPagesCommented()
    {
        return Page::count();
    }

    private function getMostCommentedPages()
    {
        return Page::withCount('comments')
            ->orderBy('comments_count', 'desc')
            ->take(5)
            ->get(['id', 'url', 'domain', 'comments_count']);
    }

    private function getTotalUsersLast30Days()
    {
        return User::where('created_at', '>=', now()->subDays(30))->count();
    }

    private function getFourMostRecentComments()
    {
        return Comment::with(['user:id,pseudo,avatar_url', 'page:id,domain', 'category:id,name'])
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
    }

    private function getNewUsersPerMonth()
    {
        $users = User::where('created_at', '>=', now()->subYear())->get();

        return $users
            ->groupBy(function ($user) {
                return $user->created_at->format('Y-m');
            })
            ->map(function ($group, $month) {
                return [
                    'month' => $month,
                    'total' => $group->count()
                ];
            })
            ->sortBy('month')
            ->values();
    }

    private function getCommentsPerCategory()
    {
        return Category::withCount('comments')->get();
    }

    private function getTop5DomainsPerComments()
    {
        return Page::withCount('comments')
            ->orderBy('comments_count', 'desc')
            ->take(5)
            ->get(['domain', 'comments_count']);
    }

    /**
     * Engagement Rate: (Number of active users / Total number of users) * 100
     * A user is considered "active" if they posted at least one comment in the last 30 days.
     */
    private function getEngagementRate()
    {
        $totalUsers = User::count();

        if ($totalUsers === 0) {
            return 0;
        }

        // Users who commented in the last 30 days
        $activeUsers = User::whereHas('comments', function ($query) {
            $query->where('created_at', '>=', now()->subDays(30));
        })->count();

        $engagementRate = ($activeUsers / $totalUsers) * 100;

        return [
            'rate' => round($engagementRate, 2),
            'activeUsers' => $activeUsers,
            'totalUsers' => $totalUsers,
            'period' => '30 days'
        ];
    }

    /**
     * Retention Rate: Percentage of users who registered about one month ago and are still active today.
     */
    private function getRetentionRate()
    {
        $oneMonthAgo = now()->subMonth();

        // Users who registered about one month ago (window between ~25 and ~35 days)
        $usersRegisteredOneMonthAgo = User::whereBetween('created_at', [
            $oneMonthAgo->copy()->subDays(5), // ~35 days ago
            $oneMonthAgo->copy()->addDays(5)  // ~25 days ago
        ])->get();

        $totalUsersFromOneMonthAgo = $usersRegisteredOneMonthAgo->count();

        if ($totalUsersFromOneMonthAgo === 0) {
            return [
                'rate' => 0,
                'activeRetainedUsers' => 0,
                'totalUsersFromPeriod' => 0,
                'period' => 'Users registered ~1 month ago'
            ];
        }

        // Among these users, count how many are still active (commented in the last 7 days)
        $activeRetainedUsers = $usersRegisteredOneMonthAgo->filter(function ($user) {
            return $user->comments()->where('created_at', '>=', now()->subDays(7))->exists();
        })->count();

        $retentionRate = ($activeRetainedUsers / $totalUsersFromOneMonthAgo) * 100;

        return [
            'rate' => round($retentionRate, 2),
            'activeRetainedUsers' => $activeRetainedUsers,
            'totalUsersFromPeriod' => $totalUsersFromOneMonthAgo,
            'period' => 'Users registered ~1 month ago, active in last 7 days'
        ];
    }

    /**
     * Comments "Health Score": (Number of approved comments / Total number of comments) * 100
     * This measures the overall quality of discussions.
     * "Approved" comments are those that are not hidden (is_hidden = false)
     */
    private function getCommentsHealthScore()
    {
        $totalComments = Comment::count();

        if ($totalComments === 0) {
            return [
                'score' => 100, // Perfect score if there are no comments yet
                'approvedComments' => 0,
                'totalComments' => 0,
                'hiddenComments' => 0,
                'healthLevel' => 'Perfect'
            ];
        }

        // Approved comments (not hidden)
        $approvedComments = Comment::where('is_hidden', false)->count();
        $hiddenComments = Comment::where('is_hidden', true)->count();

        $healthScore = ($approvedComments / $totalComments) * 100;

        // Determine health level
        $healthLevel = 'Poor';
        if ($healthScore >= 90) {
            $healthLevel = 'Excellent';
        } elseif ($healthScore >= 75) {
            $healthLevel = 'Good';
        } elseif ($healthScore >= 60) {
            $healthLevel = 'Fair';
        }

        return [
            'score' => round($healthScore, 2),
            'approvedComments' => $approvedComments,
            'totalComments' => $totalComments,
            'hiddenComments' => $hiddenComments,
            'healthLevel' => $healthLevel,
            'reportedComments' => $this->getReportedCommentsCount(),
            'averageScore' => $this->getAverageCommentScore()
        ];
    }

    private function getReportedCommentsCount()
    {
        return Comment::whereHas('reports')->count();
    }


    private function getAverageCommentScore()
    {
        $averageScore = Comment::where('is_hidden', false)->avg('score');
        return $averageScore ? round($averageScore, 2) : 0;
    }
}
