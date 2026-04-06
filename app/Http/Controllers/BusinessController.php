<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Imports\BusinessImport;
use Maatwebsite\Excel\Facades\Excel;
use DB;

class BusinessController extends Controller
{

    public function index()
    {
        return view('upload');
    }

    public function import(Request $request)
    {
        Excel::import(new BusinessImport, $request->file('file'));

        return back()->with('success', 'Data Imported Successfully');
    }

    public function duplicates()
    {
        $duplicates = Business::select('business_name', 'area', 'city', DB::raw('COUNT(*) as total'))
            ->groupBy('business_name', 'area', 'city')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        return view('duplicates', compact('duplicates'));
    }

    public function mergeDuplicates()
    {
        $duplicates = Business::select('business_name', 'area', 'city')
            ->groupBy('business_name', 'area', 'city')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {

            $records = Business::where([
                'business_name' => $dup->business_name,
                'area' => $dup->area,
                'city' => $dup->city
            ])->get();

            $keep = $records->shift();

            foreach ($records as $r) {
                $r->delete();
            }
        }

        return redirect()->back()->with('success', 'Duplicates merged');
    }
}
