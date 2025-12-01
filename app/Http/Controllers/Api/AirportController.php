<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirportController extends Controller
{
    /**
     * Get all airports
     */
    public function index()
    {
        $airports = DB::table('airports')->orderBy('airport_name')->get();

        return response()->json([
            'status' => true,
            'message' => 'Airport list loaded',
            'data' => $airports
        ]);
    }

    /**
     * Store a new airport
     */
    public function store(Request $request)
    {
        $request->validate([
            'airport_name' => 'required|string|max:100',
            'city'         => 'nullable|string|max:100',
            'country'      => 'nullable|string|max:100',
        ]);

        $id = DB::table('airports')->insertGetId([
            'airport_name' => $request->airport_name,
            'city'         => $request->city,
            'country'      => $request->country,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Airport created successfully',
            'id' => $id
        ], 201);
    }

    /**
     * Show single airport
     */
    public function show($id)
    {
        $airport = DB::table('airports')->find($id);

        if (!$airport) {
            return response()->json([
                'status' => false,
                'message' => 'Airport not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $airport
        ]);
    }

    /**
     * Update airport
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'airport_name' => 'required|string|max:100',
            'city'         => 'nullable|string|max:100',
            'country'      => 'nullable|string|max:100',
        ]);

        $exists = DB::table('airports')->where('id', $id)->first();
        if (!$exists) {
            return response()->json([
                'status' => false,
                'message' => 'Airport not found'
            ], 404);
        }

        DB::table('airports')->where('id', $id)->update([
            'airport_name' => $request->airport_name,
            'city'         => $request->city,
            'country'      => $request->country,
            'updated_at'   => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Airport updated successfully'
        ]);
    }

    /**
     * Delete airport
     */
    public function destroy($id)
    {
        $exists = DB::table('airports')->find($id);

        if (!$exists) {
            return response()->json([
                'status' => false,
                'message' => 'Airport not found'
            ], 404);
        }

        DB::table('airports')->delete($id);

        return response()->json([
            'status' => true,
            'message' => 'Airport deleted successfully'
        ]);
    }
}
