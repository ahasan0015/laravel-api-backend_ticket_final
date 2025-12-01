<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;

class AirlineController extends Controller
{
    public function index()
    {
        $airlines = Airline::from('airlines as a')
            ->select('a.id', 'a.airline_name', 'a.country')
            ->orderBy('a.id', 'desc')
            ->paginate(5);

        return response()->json([
            'success' => true,
            'data' => $airlines
        ]);
    }

    public function store(Request $request)
    {
        // $request->validate([
        //     'airline_name' => 'required|min:2|max:20',
        //     'country' => 'required|min:3|max:20',
        // ]);

        $airline = Airline::create([
            'airline_name' => $request->airline_name,
            'country' => $request->country,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Airline created successfully',
            'data' => $airline
        ], 201);
    }

    public function show($id)
    {
        $airline = Airline::find($id);

        if (!$airline) {
            return response()->json([
                'success' => false,
                'message' => 'Airline not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $airline
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'airline_name' => 'required|min:2|max:20',
            'country' => 'required|min:3|max:20',
        ]);

        $airline = Airline::find($id);

        if (!$airline) {
            return response()->json([
                'success' => false,
                'message' => 'Airline not found'
            ], 404);
        }

        $airline->update([
            'airline_name' => $request->airline_name,
            'country' => $request->country,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Airline updated successfully',
            'data' => $airline
        ]);
    }

    public function destroy($id)
    {
        $airline = Airline::find($id);

        if (!$airline) {
            return response()->json([
                'success' => false,
                'message' => 'Airline not found'
            ], 404);
        }

        $airline->delete();

        return response()->json([
            'success' => true,
            'message' => 'Airline deleted successfully'
        ]);
    }
}
