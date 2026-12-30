<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(AdminAnalyticsService $analyticsService)
    {
        return Inertia::render('Admin/Dashboard', $analyticsService->getDashboardData());
    }
}
