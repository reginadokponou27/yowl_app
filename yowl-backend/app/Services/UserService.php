<?php

namespace App\Services;

class UserService
{
    public function getUserStats() {
        return [
          "totalComments" => $this->getTotalComments(),
          "totalUpVotes" => $this->getTotalUpVotes(),
            "totalDownVotes" => $this->getTotalDownVotes(),
        ];
    }

    private function getTotalComments() {
        return auth()->user()->comments()->count();
    }

    private function getTotalUpVotes() {
        return auth()->user()->comments()->withCount(['votes' => function ($query) {
            $query->where('vote_type', 'upvote');
        }])->get()->sum('votes_count');
    }

    private function getTotalDownVotes() {
        return auth()->user()->comments()->withCount(['votes' => function ($query) {
            $query->where('vote_type', 'downvote');
        }])->get()->sum('votes_count');
    }

}
