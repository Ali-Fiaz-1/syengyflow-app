<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\EmployeeDetail;
use App\Models\UserLoginLog;
use App\Services\LoginAnomalyDetector;
use Carbon\Carbon;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * The user has been authenticated.
     * Run geofenced IP & device anomaly detection on every login.
     */
    protected function authenticated($request, $user)
    {
        // --- GEOFENCED IP & DEVICE AUTHENTICATION VERIFICATION ---
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent', 'Unknown');

        $detector = new LoginAnomalyDetector();
        $result = $detector->evaluateLogin($user->id, $ip, $userAgent);

        // Persist the login log
        UserLoginLog::create([
            'user_id' => $user->id,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'latitude' => $result['latitude'],
            'longitude' => $result['longitude'],
            'login_time' => Carbon::now(),
            'is_anomaly' => $result['is_anomaly'],
            'anomaly_reason' => $result['reason'],
        ]);

        if ($result['is_anomaly']) {
            // Lock the user account
            $user->update([
                'is_locked' => true,
                'lock_reason' => $result['reason'],
            ]);

            // Notify HR via email
            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "⚠️ SECURITY ALERT: Account locked for user {$user->name} ({$user->email}).\n\nReason: {$result['reason']}\n\nIP: {$ip}\nUser Agent: {$userAgent}\nTime: " . Carbon::now()->toDateTimeString(),
                    function ($message) {
                        $message->to('itsalifiaz@gmail.com')
                                ->subject('🔒 SynergyFlow Security Alert: Account Locked');
                    }
                );
            } catch (\Exception $e) {
                Log::warning("HR notification email failed: " . $e->getMessage());
            }

            // Logout the user immediately
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('account.locked')->with('lock_reason', $result['reason']);
        }

        // Normal flow: check if employee details form is filled
        $hasDetails = EmployeeDetail::where('user_id', $user->id)->exists();

        if (!$hasDetails) {
            return redirect()->route('employee.details.form');
        }

        return redirect()->route('home');
    }
}

