<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrivacyController extends Controller
{
    // ✅ Accept the Privacy Policy (for authenticated users)
    public function accept(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $user->privacy_accepted_at = now();
        $user->save();

        return response()->json(['ok' => true]);
    }
}
