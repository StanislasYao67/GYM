<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Données mock pour tester
        return Inertia::render('Dashboard/Index', [
            'user' => $request->user(),
            'stats' => [
                'memberships' => 1,
                'bookings' => 3,
                'trainers' => 2
            ]
        ]);
    }
}
