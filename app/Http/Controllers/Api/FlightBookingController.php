<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightBookingController extends Controller
{
    /**
     * Show flight booking details
     */
    public function show($id)
    {
        $flight = DB::table('flights as f')
            ->join('airlines as a', 'f.airline_id', '=', 'a.id')
            ->join('airports as d', 'f.departure_airport_id', '=', 'd.id')
            ->join('airports as r', 'f.arrival_airport_id', '=', 'r.id')
            ->where('f.id', $id)
            ->select(
                'f.*',
                'a.airline_name',
                'd.airport_name as departure_airport',
                'r.airport_name as arrival_airport'
            )
            ->first();

        if (!$flight) {
            return response()->json([
                'status' => false,
                'message' => 'Flight not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Flight details fetched successfully',
            'data' => $flight
        ], 200);
    }

    /**
     * Store flight booking
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string',
            'email'       => 'required|email',
            'phone'       => 'required|string',
            'seat_class'  => 'required|string|in:Economy,Business',
        ]);

        $flight = DB::table('flights')->where('id', $id)->first();

        if (!$flight) {
            return response()->json([
                'status' => false,
                'message' => 'Flight not found'
            ], 404);
        }

        // Booking save
        $bookingId = DB::table('bookings')->insertGetId([
            'user_id'        => null, // use Auth::id() if needed
            'booking_type_id' => 1,
            'total_price'    => $flight->price,
            'status_id'      => 1, 
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // Save booking flight details
        DB::table('booking_flights')->insert([
            'booking_id'    => $bookingId,
            'flight_id'     => $flight->id,
            'seat_class_id' => ($request->seat_class == 'Business') ? 2 : 1,
            'price'         => $flight->price,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Booking completed successfully!',
            'booking_id' => $bookingId
        ], 201);
    }
}
