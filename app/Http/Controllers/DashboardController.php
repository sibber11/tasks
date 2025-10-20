<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(#[CurrentUser] User $user)
    {
        return Inertia::render('Dashboard', [
            'can' => [
                'recent_orders' => $user->hasPermission('dashboard recent_orders'),
                'statistics' => $user->hasPermission('dashboard statistics'),
                'demographic' => $user->hasPermission('dashboard demographic'),
            ],
        ]);
    }
}
