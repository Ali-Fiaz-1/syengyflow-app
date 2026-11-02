<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SnakeScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'score',
        'level',
        'food_eaten',
        'time_played'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // User ke through employeeDetail tak relation
    public function employeeDetail()
    {
        return $this->hasOneThrough(
            EmployeeDetail::class,
            User::class,
            'id', // Users table ka foreign key
            'user_id', // EmployeeDetails table ka foreign key
            'user_id', // SnakeScores table ka local key
            'id' // Users table ka local key
        );
    }

    // Highest score wala user department ke saath
    public static function getLeaderboard()
    {
        return self::with(['user.employeeDetail'])
            ->select('user_id', \DB::raw('MAX(score) as max_score'))
            ->groupBy('user_id')
            ->orderBy('max_score', 'DESC')
            ->limit(10)
            ->get();
    }

    // Department-wise leaderboard
    public static function getDepartmentLeaderboard()
    {
        $scores = self::with(['user.employeeDetail'])
            ->select('user_id', \DB::raw('MAX(score) as max_score'))
            ->groupBy('user_id')
            ->orderBy('max_score', 'DESC')
            ->get();

        // Group by department
        $departmentScores = [];
        foreach ($scores as $score) {
            $department = $score->user->employeeDetail->department ?? 'Unknown Department';
            if (!isset($departmentScores[$department])) {
                $departmentScores[$department] = collect();
            }
            $departmentScores[$department]->push($score);
        }

        return collect($departmentScores);
    }

    // Alternative method agar upper wala kaam na kare
    public static function getSimpleLeaderboard()
    {
        return self::with(['user.employeeDetail'])
            ->select('user_id', \DB::raw('MAX(score) as max_score'))
            ->groupBy('user_id')
            ->orderBy('max_score', 'DESC')
            ->limit(10)
            ->get()
            ->map(function($score) {
                return (object) [
                    'user_id' => $score->user_id,
                    'max_score' => $score->max_score,
                    'user' => $score->user
                ];
            });
    }
}