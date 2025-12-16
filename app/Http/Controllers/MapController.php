<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class MapController extends Controller
{

    // openstreetmap + leaflet.js

    public function index()
    {
        return view('map.index');
    }


//     public function index()
//     {
//         return view('map.index');
//     }

  
// public function search(Request $request)
// {
//     $request->validate([
//         'query' => 'required|string',
//     ]);

//     $response = Http::withHeaders([
//         'X-RapidAPI-Key' => env('RAPIDAPI_KEY'),
//         'X-RapidAPI-Host' => 'maps-data.p.rapidapi.com',
//     ])->get('https://maps-data.p.rapidapi.com/search', [
//         'q' => $request->query,
//         'll' => '26.9124,75.7873', // Jaipur lat,lng
//     ]);

//     if ($response->failed()) {
//         return response()->json([
//             'status' => 'error',
//             'message' => $response->json(),
//         ], $response->status());
//     }

//     return response()->json([
//         'data' => $response->json()['data'] ?? []
//     ]);
// }



}



