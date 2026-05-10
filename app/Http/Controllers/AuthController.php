<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $member = Member::where('username', $request->username)->first();

        if (!$member || $request->password !== $member->password) {
            return back()->withErrors([
                'username' => 'Invalid username or password.',
            ]);
        }

        // Set session auth
        session(['member_id' => $member->id, 'member' => $member]);
        
        return redirect()->route('welcome')->with('success', 'Logged in successfully!');
    }

    /**
     * Show the welcome dashboard.
     */
    public function welcome()
    {
        $member = self::getAuthenticatedMember();

        return view('welcome', compact('member'));
    }

    /**
     * Handle logout request.
     */
    public function logout()
    {
        session()->flush();
        
        return redirect('/')->with('success', 'Logged out successfully!');
    }

    /**
     * Check if user is authenticated.
     */
    public static function isAuthenticated()
    {
        return session()->has('member_id');
    }

    /**
     * Get authenticated member.
     */
    public static function getAuthenticatedMember()
    {
        return session('member');
    }

    /**
     * Check if user is admin.
     */
    public static function isAdmin()
    {
        return session('member') && session('member')->role === 'admin';
    }
}
