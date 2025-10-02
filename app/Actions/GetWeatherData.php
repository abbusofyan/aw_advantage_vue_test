<?php

namespace App\Actions;

use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class GetWeatherData
{
    use AsAction;

	public function handle(string $city): array
	{
	    $apiKey = env('WEATHER_API_KEY', 'demo');

	    $response = Http::get("http://api.weatherapi.com/v1/forecast.json", [
	        'q'     => $city,
	        'key'   => $apiKey,
	        'days'  => 3,
	        'aqi'   => 'no',
	        'alerts'=> 'no'
	    ]);

	    if (!$response->successful()) {
	        throw new \Exception('City not found or API error');
	    }

	    $data = $response->json();

	    $forecast = collect($data['forecast']['forecastday'] ?? [])->map(function ($day) {
	        return [
	            'date'        => $day['date'],
	            'temperature' => round($day['day']['avgtemp_c']),
	            'description' => $day['day']['condition']['text'],
	            'icon'        => $day['day']['condition']['icon'],
	        ];
	    })->toArray();

	    return [
	        'city'        => $data['location']['name'],
	        'country'     => $data['location']['country'],
	        'temperature' => round($data['current']['temp_c']),
	        'feels_like'  => round($data['current']['feelslike_c']),
	        'description' => $data['current']['condition']['text'],
	        'humidity'    => $data['current']['humidity'],
	        'wind_speed'  => $data['current']['wind_kph'],
	        'icon'        => $data['current']['condition']['icon'],
	        'forecast'    => $forecast,
	    ];
	}

    public function asController(): JsonResponse
    {
        $city = request()->validate([
            'city' => 'required|string|max:255',
        ])['city'];

        try {
            $weatherData = $this->handle($city);

            return response()->json([
                'success' => true,
                'data' => $weatherData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }
}
