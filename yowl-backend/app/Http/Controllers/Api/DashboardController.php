<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(DashboardService $dashboardService)
    {
        $kpis = $dashboardService->getDashboardKpis();
        return response()->json($kpis);
    }

}
