<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LoginAnomalyDetector
{
    /**
     * Translate IP to coordinates (mocked for local development stability).
     */
    public static function getIpCoordinates($ip)
    {
        // Default office/home
        if ($ip === '127.0.0.1' || $ip === 'localhost' || strpos($ip, '192.168.') === 0) {
            return ['latitude' => 31.5204, 'longitude' => 74.3587]; // Lahore
        }

        // Simulating different IP subdivisions
        if ($ip === '185.33.22.11') {
            return ['latitude' => 51.5074, 'longitude' => -0.1278]; // London
        }

        if ($ip === '198.51.100.42') {
            return ['latitude' => 35.6762, 'longitude' => 139.6503]; // Tokyo
        }

        // Return a mock coordinate based on IP hash to ensure deterministic remote testing
        $hash = md5($ip);
        $lat = 30.0 + (hexdec(substr($hash, 0, 4)) % 1000) / 100.0;
        $lon = 70.0 + (hexdec(substr($hash, 4, 4)) % 1000) / 100.0;

        return ['latitude' => $lat, 'longitude' => $lon];
    }

    /**
     * Standard Haversine distance formula between two coordinate pairs (in kilometers).
     */
    public static function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Device signature parsing helper.
     */
    public static function parseDeviceSignature($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        $os = 'Unknown OS';
        if (strpos($userAgent, 'windows') !== false) $os = 'Windows';
        elseif (strpos($userAgent, 'macintosh') !== false || strpos($userAgent, 'mac os') !== false) $os = 'macOS';
        elseif (strpos($userAgent, 'linux') !== false) $os = 'Linux';
        elseif (strpos($userAgent, 'iphone') !== false || strpos($userAgent, 'ipad') !== false) $os = 'iOS';
        elseif (strpos($userAgent, 'android') !== false) $os = 'Android';

        $browser = 'Unknown Browser';
        if (strpos($userAgent, 'chrome') !== false && strpos($userAgent, 'safari') !== false && strpos($userAgent, 'edge') === false) $browser = 'Chrome';
        elseif (strpos($userAgent, 'safari') !== false && strpos($userAgent, 'chrome') === false) $browser = 'Safari';
        elseif (strpos($userAgent, 'firefox') !== false) $browser = 'Firefox';
        elseif (strpos($userAgent, 'edge') !== false || strpos($userAgent, 'edg') !== false) $browser = 'Edge';

        return ['os' => $os, 'browser' => $browser];
    }

    /**
     * Run DBSCAN clustering and concurrent velocity checks to identify login anomalies.
     */
    public function evaluateLogin($userId, $ip, $userAgent)
    {
        $newCoords = self::getIpCoordinates($ip);
        $newLat = $newCoords['latitude'];
        $newLon = $newCoords['longitude'];

        // Get past login logs
        $logs = DB::table('user_login_logs')
            ->where('user_id', $userId)
            ->orderBy('login_time', 'desc')
            ->get();

        $newSig = self::parseDeviceSignature($userAgent);

        // 1. Impossible Velocity check against concurrent logins
        if ($logs->isNotEmpty()) {
            $latest = $logs->first();
            $dist = self::haversineDistance($newLat, $newLon, $latest->latitude, $latest->longitude);

            $now = Carbon::now();
            $latestTime = Carbon::parse($latest->login_time);

            $timeDiffHours = abs($now->diffInMinutes($latestTime)) / 60.0;

            // Prevent divide by zero / check within 4 hours
            if ($timeDiffHours < 4.0) {
                // If velocity > 850 km/h and distance is significant
                $velocity = ($timeDiffHours > 0.01) ? ($dist / $timeDiffHours) : ($dist / 0.01);
                if ($velocity > 850.0 && $dist > 20.0) {
                    return [
                        'is_anomaly' => true,
                        'reason' => sprintf('Impossible concurrent login velocity between locations: %.1f km in %.1f minutes (Requires speed: %.1f km/h)', $dist, $timeDiffHours * 60, $velocity),
                        'latitude' => $newLat,
                        'longitude' => $newLon
                    ];
                }
            }
        }

        // 2. Spatial Clustering outlier detection (K-Means/DBSCAN approximation)
        if ($logs->count() >= 3) {
            // Group coordinates to check if this falls near any cluster
            // We implement a density-based coordinate check: is this point within 100km of ANY history cluster centroid?
            $matchedCentroid = false;
            // Let's identify the centroids of the main user clusters by grouping nearby points
            $points = [];
            foreach ($logs as $log) {
                $points[] = ['lat' => (float)$log->latitude, 'lon' => (float)$log->longitude];
            }

            // Simple DBSCAN to find core clusters
            $clusters = $this->dbscan($points, 50.0); // 50km radius
            
            // Check if our new point is close to any of the identified clusters
            foreach ($clusters as $cluster) {
                if (empty($cluster)) continue;
                // Calculate cluster centroid
                $sumLat = 0;
                $sumLon = 0;
                foreach ($cluster as $pt) {
                    $sumLat += $pt['lat'];
                    $sumLon += $pt['lon'];
                }
                $centroidLat = $sumLat / count($cluster);
                $centroidLon = $sumLon / count($cluster);

                $distToCentroid = self::haversineDistance($newLat, $newLon, $centroidLat, $centroidLon);
                if ($distToCentroid <= 150.0) { // within 150km of centroid
                    $matchedCentroid = true;
                    break;
                }
            }

            if (!$matchedCentroid && !empty($clusters)) {
                return [
                    'is_anomaly' => true,
                    'reason' => 'Login location is an outlier, far from any established historical location clusters.',
                    'latitude' => $newLat,
                    'longitude' => $newLon
                ];
            }
        } elseif ($logs->isNotEmpty()) {
            // If we have less than 3 historical logins, do a simple distance check:
            // Is it > 200km away from all past logins?
            $nearAny = false;
            foreach ($logs as $log) {
                $d = self::haversineDistance($newLat, $newLon, $log->latitude, $log->longitude);
                if ($d <= 200.0) {
                    $nearAny = true;
                    break;
                }
            }
            if (!$nearAny) {
                return [
                    'is_anomaly' => true,
                    'reason' => 'Spatial outlier: login location is far from previous login records.',
                    'latitude' => $newLat,
                    'longitude' => $newLon
                ];
            }
        }

        // 3. Unusual Device check
        if ($logs->isNotEmpty()) {
            $deviceMatch = false;
            foreach ($logs as $log) {
                $histSig = self::parseDeviceSignature($log->user_agent);
                if ($histSig['os'] === $newSig['os'] && $histSig['browser'] === $newSig['browser']) {
                    $deviceMatch = true;
                    break;
                }
            }

            if (!$deviceMatch) {
                // If it is a completely new OS & Browser combination, flag as device anomaly
                return [
                    'is_anomaly' => true,
                    'reason' => sprintf('Unusual device login detected: Unrecognized browser/OS footprint (%s on %s)', $newSig['browser'], $newSig['os']),
                    'latitude' => $newLat,
                    'longitude' => $newLon
                ];
            }
        }

        return [
            'is_anomaly' => false,
            'reason' => null,
            'latitude' => $newLat,
            'longitude' => $newLon
        ];
    }

    /**
     * Simple DBSCAN clustering implementation.
     */
    private function dbscan(array $points, $eps)
    {
        $clusters = [];
        $visited = array_fill(0, count($points), false);
        $clustered = array_fill(0, count($points), false);

        for ($i = 0; $i < count($points); $i++) {
            if ($visited[$i]) continue;
            $visited[$i] = true;

            $neighbors = $this->getNeighbors($points, $i, $eps);

            if (count($neighbors) >= 1) { // MinPts = 1 for simplicity of centroid building
                $cluster = [$points[$i]];
                $clustered[$i] = true;

                // Expand cluster
                for ($j = 0; $j < count($neighbors); $j++) {
                    $idx = $neighbors[$j];
                    if (!$visited[$idx]) {
                        $visited[$idx] = true;
                        $innerNeighbors = $this->getNeighbors($points, $idx, $eps);
                        if (count($innerNeighbors) >= 1) {
                            $neighbors = array_merge($neighbors, $innerNeighbors);
                        }
                    }
                    if (!$clustered[$idx]) {
                        $cluster[] = $points[$idx];
                        $clustered[$idx] = true;
                    }
                }
                $clusters[] = $cluster;
            }
        }
        return $clusters;
    }

    private function getNeighbors(array $points, $idx, $eps)
    {
        $neighbors = [];
        $p = $points[$idx];
        for ($i = 0; $i < count($points); $i++) {
            if ($i === $idx) continue;
            $d = self::haversineDistance($p['lat'], $p['lon'], $points[$i]['lat'], $points[$i]['lon']);
            if ($d <= $eps) {
                $neighbors[] = $i;
            }
        }
        return $neighbors;
    }
}
