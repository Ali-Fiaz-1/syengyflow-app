<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\User;

class BiometricRegistrationController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Save biometric embedding matrix for the authenticated user.
     */
    public function saveEmbedding(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'error' => 'Unauthorized.'], 401);
        }

        try {
            // Forward base64 image to Python microservice on port 8001
            $response = Http::timeout(10)->post('http://127.0.0.1:8001/api/ai/register-face', [
                'image' => $request->input('image'),
            ]);

            if (!$response->successful()) {
                $errorMsg = $response->json()['error'] ?? 'Failed to extract face embedding from image.';
                return response()->json([
                    'success' => false,
                    'error' => $errorMsg
                ], 400);
            }

            $embedding = $response->json();

            if (!is_array($embedding) || count($embedding) !== 128) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid embedding vector returned from AI microservice.'
                ], 400);
            }

            // Save array embedding to user (automatically cast to JSON/Array)
            $user->face_embedding = $embedding;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Face matrix successfully saved.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'An error occurred during face registration: ' . $e->getMessage()
            ], 400);
        }
    }
}
