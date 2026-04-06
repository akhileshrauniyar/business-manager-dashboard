<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $total = Business::count();

        $cityWise = Business::select('city', DB::raw('count(*) as total'))
            ->groupBy('city')
            ->get();

        $categoryCity = Business::select('category', 'city', DB::raw('count(*) as total'))
            ->groupBy('category', 'city')
            ->get();

        $categoryArea = Business::select('category', 'area', DB::raw('count(*) as total'))
            ->groupBy('category', 'area')
            ->get();

        $duplicate = Business::select('business_name', 'area', 'city')
            ->groupBy('business_name', 'area', 'city')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        $unique = Business::select('business_name', 'area', 'city')
            ->groupBy('business_name', 'area', 'city')
            ->havingRaw('COUNT(*) = 1')
            ->count();

        $incomplete = Business::whereNull('mobile_no')
            ->orWhereNull('category')
            ->orWhereNull('city')
            ->count();

        return view('report', compact(
            'total',
            'cityWise',
            'categoryCity',
            'categoryArea',
            'duplicate',
            'unique',
            'incomplete'
        ));
    }
}
