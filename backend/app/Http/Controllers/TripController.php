<?php

namespace App\Http\Controllers;

use App\Events\TripAccepted;
use App\Events\TripCreated;
use App\Events\TripEnded;
use App\Events\TripLocationUpdated;
use App\Events\TripStarted;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'origin' => 'required',
            'destination' => 'required',
            'destination_name' => 'required',
        ]);

        $trip = $request->user()->trips()->create($request->only([
            'origin',
            'destination',
            'destination_name',
        ]));

       TripCreated::dispatch($trip, $request->user());
        
        return $trip;
    }

    public function show(Request $request, Trip $trip)
    {

        $user = $request->user();
        $userDriverId = optional($user->driver)->id;
        $tripDriverId = optional($trip->driver)->id;

        if ($trip->user->id === $user->id || $tripDriverId === $userDriverId) {
            return $trip;
        }

        return response()->json([
            'message' => 'Could not find the trip'
        ], 404);
    }
    public function accept(Request $request, Trip $trip) {

        $request->validate([
            'driver_location'=> 'required',
        ]);

        $trip->update([
            'driver_id'=>$request->user()->id,
            'driver_location'=>$request->driver_location,
        ]);

        $trip->load('driver.user');

        TripAccepted::dispatch($trip, $request->user());

        return $trip;
    }
    public function start(Request $request, Trip $trip) {
        $trip->update([
            'is_started'=>true,
        ]);

        $trip->load('driver.user');

        TripStarted::dispatch($trip, $request->user());

        return $trip;
    }
    public function end(Request $request, Trip $trip) {
        $trip->update([
            'is_complete'=>true,
        ]);

        $trip->load('driver.user');

        TripEnded::dispatch($trip, $request->user());

        return $trip;
        
    }
    public function location(Request $request, Trip $trip) {
        $request->validate([
            'driver_location'=>'required'
        ]);

        $trip->update([
            'driver_location'=>$request->driver_location,
        ]);

        $trip->load('driver.user');

        TripLocationUpdated::dispatch($trip, $request->user());

        return $trip;
    }
}
