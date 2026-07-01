<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class GeminiHelper
{
    public static function checkNudity($imagePath)
    {
        $image = base64_encode(file_get_contents($imagePath));

        $response = Http::post(
            "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . env('GEMINI_API_KEY'),
            [
                "contents" => [
                    [
                        "parts" => [
                            [
                                "text" =>
                                "Analyze this image. Reply ONLY in JSON like this:
                                {
                                  \"nudity\": true,
                                  \"confidence\": 95,
                                  \"reason\": \"Brief reason\"
                                }
                                If there is no nudity return nudity=false."
                            ],
                            [
                                "inline_data" => [
                                    "mime_type" => "image/jpeg",
                                    "data" => $image
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        );

        return $response->json();
    }
}