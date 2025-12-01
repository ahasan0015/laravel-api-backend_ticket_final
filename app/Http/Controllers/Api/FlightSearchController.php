<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightSearchController extends Controller
{
    /**
     * Get all airports for search dropdowns
     */
    public function index()
    {
        $airports = DB::table('airports')->get();

        return response()->json([
            'status' => true,
            'message' => 'Airports fetched successfully',
            'data' => $airports
        ], 200);
    }

    /**
     * Search flights
     */
    public function search(Request $request)
    {
        $request->validate([
            'from' => 'required|integer',
            'to' => 'required|integer|different:from',
            'date' => 'required|date',
        ]);

        $flights = DB::table('flights as f')
            ->join('airlines as a', 'f.airline_id', '=', 'a.id')
            ->join('airports as d', 'f.departure_airport_id', '=', 'd.id')
            ->join('airports as r', 'f.arrival_airport_id', '=', 'r.id')
            ->where('f.departure_airport_id', $request->from)
            ->where('f.arrival_airport_id', $request->to)
            ->whereDate('f.departure_time', $request->date)
            ->select(
                'f.*',
                'a.airline_name',
                'd.airport_name as departure_airport',
                'r.airport_name as arrival_airport'
            )
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Flight search results loaded',
            'data' => $flights
        ], 200);
    }
}
