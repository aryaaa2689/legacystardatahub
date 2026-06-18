<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeveloperController extends Controller
{
    // 1. Show the Developer Hub
    public function index()
    {
        // Fetch the user's active API keys
        $tokens = auth()->user()->tokens;
        return view('developer-hub', compact('tokens'));
    }

    // 2. Generate a new B2B API Key
    public function generateKey(Request $request)
    {
        $user = auth()->user();
        
        // For security, if they generate a new key, we delete the old one to prevent leaks
        $user->tokens()->delete(); 

        // Create a fresh API Token
        $token = $user->createToken('PrimePeak-B2B-Key')->plainTextToken;

        // Return the plain text token to the view ONE TIME ONLY
        return back()
            ->with('api_key', $token)
            ->with('success', 'API Key generated successfully! Copy it now, as it will never be shown again.');
    }
}