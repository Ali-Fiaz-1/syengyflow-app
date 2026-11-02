<?php

namespace App\Services;

use App\Models\Leave;
use Carbon\Carbon;

class LeaveAnomalyDetector
{
    private $trees = [];
    private $numTrees = 50;
    private $maxDepth = 10;
    private $features = ['total_days', 'is_adjacent_to_weekend', 'start_day_of_week', 'recent_leaves_count_30d'];

    /**
     * Train the Isolation Forest model on historical leaves.
     */
    public function train(array $samples)
    {
        $n = count($samples);
        if ($n === 0) {
            return;
        }

        // Standard max depth for Isolation Forest: ceil(log2(n))
        $this->maxDepth = (int)ceil(log($n, 2));
        $this->trees = [];

        for ($i = 0; $i < $this->numTrees; $i++) {
            // sub-sample size is min(256, n)
            $subSampleSize = min(256, $n);
            $subSample = $this->getRandomSubsample($samples, $subSampleSize);
            $this->trees[] = $this->buildIsolationTree($subSample, 0, $this->maxDepth);
        }
    }

    /**
     * Compute path length for a single entry.
     */
    public function computeAnomalyScore(array $x, $sampleSize)
    {
        if (empty($this->trees)) {
            return 0.0;
        }

        $totalPathLength = 0;
        foreach ($this->trees as $tree) {
            $totalPathLength += $this->getPathLength($x, $tree);
        }

        $avgPathLength = $totalPathLength / count($this->trees);
        $c = $this->c($sampleSize);

        if ($c == 0.0) return 0.0;

        return pow(2, -($avgPathLength / $c));
    }

    /**
     * Recursively computes path length of x in tree.
     */
    private function getPathLength(array $x, array $tree)
    {
        if (isset($tree['is_leaf']) && $tree['is_leaf']) {
            return $tree['size'] > 1 ? $this->c($tree['size']) : 0;
        }

        $splitFeature = $tree['split_feature'];
        $splitValue = $tree['split_value'];

        if ($x[$splitFeature] < $splitValue) {
            return 1 + $this->getPathLength($x, $tree['left']);
        } else {
            return 1 + $this->getPathLength($x, $tree['right']);
        }
    }

    /**
     * Isolation Tree builder.
     */
    private function buildIsolationTree(array $samples, $currentDepth, $maxDepth)
    {
        $n = count($samples);
        if ($currentDepth >= $maxDepth || $n <= 1) {
            return [
                'is_leaf' => true,
                'size' => $n
            ];
        }

        // Select a random feature that has non-constant values
        $shuffledFeatures = $this->features;
        shuffle($shuffledFeatures);
        
        $splitFeature = null;
        $minVal = 0;
        $maxVal = 0;

        foreach ($shuffledFeatures as $feat) {
            $vals = array_column($samples, $feat);
            if (empty($vals)) continue;
            $min = min($vals);
            $max = max($vals);
            if ($min < $max) {
                $splitFeature = $feat;
                $minVal = $min;
                $maxVal = $max;
                break;
            }
        }

        // If all features are constant, return leaf
        if ($splitFeature === null) {
            return [
                'is_leaf' => true,
                'size' => $n
            ];
        }

        // Random split value between min and max
        $splitValue = $minVal + (mt_rand() / mt_getrandmax()) * ($maxVal - $minVal);

        $left = [];
        $right = [];

        foreach ($samples as $sample) {
            if ($sample[$splitFeature] < $splitValue) {
                $left[] = $sample;
            } else {
                $right[] = $sample;
            }
        }

        return [
            'is_leaf' => false,
            'split_feature' => $splitFeature,
            'split_value' => $splitValue,
            'left' => $this->buildIsolationTree($left, $currentDepth + 1, $maxDepth),
            'right' => $this->buildIsolationTree($right, $currentDepth + 1, $maxDepth)
        ];
    }

    /**
     * Average path length computation for unsuccessful BST search.
     */
    private function c($n)
    {
        if ($n <= 1) return 0.0;
        if ($n == 2) return 1.0;
        // Euler's constant approximation: 0.5772156649
        return 2 * (log($n - 1) + 0.5772156649) - (2 * ($n - 1) / $n);
    }

    /**
     * Get a random subsample of size $size.
     */
    private function getRandomSubsample(array $samples, $size)
    {
        $keys = array_rand($samples, $size);
        if (!is_array($keys)) {
            $keys = [$keys];
        }
        $sub = [];
        foreach ($keys as $k) {
            $sub[] = $samples[$k];
        }
        return $sub;
    }

    /**
     * Map a Leave model/request attributes into a numeric feature array.
     */
    public static function extractFeaturesFromAttributes($startDate, $endDate, $totalDays, $employeeEmail, $historicalLeaves = null)
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        
        $dayOfWeek = $start->dayOfWeek; // 0 (Sunday) to 6 (Saturday) in PHP Carbon defaults
        $dayOfWeek = $dayOfWeek === 0 ? 7 : $dayOfWeek;

        // Weekend adjacency: starts Monday/Tuesday OR ends Thursday/Friday
        $isAdjacent = ($dayOfWeek == 1 || $dayOfWeek == 5 || $dayOfWeek == 6 || $dayOfWeek == 7 || $end->dayOfWeek == 1 || $end->dayOfWeek == 5) ? 1.0 : 0.0;

        // Calculate frequency of requests in past 30 days
        $recentCount = 0;
        if ($historicalLeaves !== null) {
            foreach ($historicalLeaves as $h) {
                if ($h->employee_email === $employeeEmail) {
                    $hStart = Carbon::parse($h->start_date);
                    $diff = $start->diffInDays($hStart, false);
                    if ($diff >= -30 && $diff <= 0) {
                        $recentCount++;
                    }
                }
            }
        } else {
            // Count from database directly
            $recentCount = Leave::where('employee_email', $employeeEmail)
                ->where('start_date', '>=', $start->copy()->subDays(30)->toDateString())
                ->where('start_date', '<=', $start->toDateString())
                ->count();
        }

        return [
            'total_days' => (float)$totalDays,
            'is_adjacent_to_weekend' => (float)$isAdjacent,
            'start_day_of_week' => (float)$dayOfWeek,
            'recent_leaves_count_30d' => (float)$recentCount,
        ];
    }
}
