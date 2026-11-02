<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SnakeScore;

class SnakeGameController extends Controller
{public function __construct()
{
    $this->middleware('permission:snake-play')->only(['showGame']);
    $this->middleware('permission:snake-save-score')->only(['saveScore']);
    $this->middleware('permission:snake-view-leaderboard')->only(['getLeaderboard']);
    $this->middleware('permission:snake-view-stats')->only(['getUserStats']);
}

    public function showGame()
    {
        return view('snake.game');
    }

    public function saveScore(Request $request)
    {
        $request->validate([
            'score' => 'required|integer',
            'level' => 'required|integer',
            'food_eaten' => 'required|integer',
            'time_played' => 'required|integer'
        ]);

        SnakeScore::create([
            'user_id' => Auth::id(),
            'score' => $request->score,
            'level' => $request->level,
            'food_eaten' => $request->food_eaten,
            'time_played' => $request->time_played
        ]);

        return response()->json(['success' => true, 'message' => 'Score saved successfully!']);
    }

    public function getLeaderboard()
    {
        try {
            $leaderboard = SnakeScore::getLeaderboard();
            
            // Agar data nahi mila to empty array return karo
            if (!$leaderboard || $leaderboard->isEmpty()) {
                $leaderboard = collect();
            }

            $departmentLeaderboard = SnakeScore::getDepartmentLeaderboard();
            
            // Agar department data nahi mila to empty collection return karo
            if (!$departmentLeaderboard || $departmentLeaderboard->isEmpty()) {
                $departmentLeaderboard = collect();
            }

            return view('snake.leaderboard', compact('leaderboard', 'departmentLeaderboard'));
            
        } catch (\Exception $e) {
            // Error handling
            $leaderboard = collect();
            $departmentLeaderboard = collect();
            return view('snake.leaderboard', compact('leaderboard', 'departmentLeaderboard'));
        }
    }

    public function getUserStats()
    {
        $userScores = SnakeScore::where('user_id', Auth::id())
            ->orderBy('score', 'DESC')
            ->limit(10)
            ->get();

        $highestScore = $userScores->max('score') ?? 0;
        $totalGames = SnakeScore::where('user_id', Auth::id())->count();
        $averageScore = SnakeScore::where('user_id', Auth::id())->avg('score') ?? 0;

        return response()->json([
            'userScores' => $userScores,
            'highestScore' => $highestScore,
            'totalGames' => $totalGames,
            'averageScore' => round($averageScore, 2)
        ]);
    }

    // Alternative method agar data show na ho
    public function getLeaderboardAlternative()
    {
        // Direct query use karke
        $leaderboard = \DB::table('snake_scores')
            ->select('user_id', \DB::raw('MAX(score) as max_score'))
            ->groupBy('user_id')
            ->orderBy('max_score', 'DESC')
            ->limit(10)
            ->get()
            ->map(function($item) {
                $user = \App\Models\User::with('employeeDetail')->find($item->user_id);
                return (object) [
                    'user_id' => $item->user_id,
                    'max_score' => $item->max_score,
                    'user' => $user
                ];
            });

        $departmentLeaderboard = $this->getDepartmentLeaderboardAlternative();

        return view('snake.leaderboard', compact('leaderboard', 'departmentLeaderboard'));
    }

    private function getDepartmentLeaderboardAlternative()
    {
        $scores = \DB::table('snake_scores')
            ->select('user_id', \DB::raw('MAX(score) as max_score'))
            ->groupBy('user_id')
            ->orderBy('max_score', 'DESC')
            ->get();

        $departmentScores = [];

        foreach ($scores as $score) {
            $user = \App\Models\User::with('employeeDetail')->find($score->user_id);
            $department = $user->employeeDetail->department ?? 'Unknown Department';
            
            if (!isset($departmentScores[$department])) {
                $departmentScores[$department] = collect();
            }
            
            $departmentScores[$department]->push((object) [
                'user_id' => $score->user_id,
                'max_score' => $score->max_score,
                'user' => $user
            ]);
        }

        return collect($departmentScores);
    }
}