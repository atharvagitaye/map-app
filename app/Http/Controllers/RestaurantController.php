<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RestaurantController extends Controller
{
    public function index()
    {
        return view('restaurants.index');
    }

    public function search(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
        ]);

        $city = $request->input('city');
        $apiKey = env('GOOGLE_MAPS_API_KEY');

        // Geocoding for city (lat/lng)
        $geoResponse = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
            'address' => $city,
            'key' => $apiKey,
        ]);

        if ($geoResponse->failed() || empty($geoResponse['results'])) {
            return back()->withErrors(['city' => 'City not found.']);
        }

        $location = $geoResponse['results'][0]['geometry']['location'];
        $lat = $location['lat'];
        $lng = $location['lng'];

        // Fetching Nearby Restos
        $placesResponse = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-Goog-Api-Key' => $apiKey,
            'X-Goog-FieldMask' => 'places.displayName,places.formattedAddress,places.rating',
        ])->post("https://places.googleapis.com/v1/places:searchNearby", [
            'includedTypes' => ['restaurant'],
            'maxResultCount' => 10,
            'locationRestriction' => [
                'circle' => [
                    'center' => [
                        'latitude' => $lat,
                        'longitude' => $lng,
                    ],
                    'radius' => 5000.0,
                ],
            ],
        ]);

        if ($placesResponse->failed()) {
            return back()->withErrors([
                'city' => 'Sorry, we could not fetch restaurants at the moment. Please try again later.'
             ]);
        }

        $restaurants = $placesResponse->json()['places'] ?? [];

        return view('restaurants.index', compact('restaurants', 'city'));
    }
}
