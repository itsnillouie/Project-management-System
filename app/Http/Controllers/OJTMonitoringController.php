<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ojt;

    class OJTMonitoringController extends Controller
{
    public function __construct() {

        $this->middleware('auth');
    }

    /*
    Display a list of OJT trainees
    */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default 10 items per page
        $ojts = Ojt::orderBy('name')->paginate($perPage);
        return view('dashboard.ojtmonitoring', compact('ojts'));
    }
}
