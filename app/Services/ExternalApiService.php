<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class ExternalApiService
{
    /**
     * Fetch real-time weather from Open-Meteo API (Free, No Key required).
     */
    public function getWeather(float $lat, float $lon): array
    {
        $cacheKey = "weather_{$lat}_{$lon}";

        return Cache::remember($cacheKey, 1800, function () use ($lat, $lon) {
            try {
                $response = Http::timeout(4)->get("https://api.open-meteo.com/v1/forecast", [
                    'latitude'        => $lat,
                    'longitude'       => $lon,
                    'current_weather' => 'true',
                    'hourly'          => 'precipitation_probability,wind_speed_10m',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $current = $data['current_weather'] ?? [];

                    return [
                        'success'     => true,
                        'temperature' => $current['temperature'] ?? 26.0,
                        'windspeed'   => $current['windspeed'] ?? 14.0,
                        'weathercode' => $current['weathercode'] ?? 0,
                        'condition'   => $this->mapWeatherCode($current['weathercode'] ?? 0),
                        'source'      => 'Open-Meteo Live API',
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Open-Meteo API request failed: " . $e->getMessage());
            }

            // Reliable fallback
            return [
                'success'     => false,
                'temperature' => 27.5,
                'windspeed'   => 12.0,
                'weathercode' => 1,
                'condition'   => 'Partly Cloudy',
                'source'      => 'Fallback Cached Weather',
            ];
        });
    }

    /**
     * Fetch live currency exchange rates (USD base).
     */
    public function getExchangeRates(string $base = 'USD'): array
    {
        return Cache::remember("exchange_rates_{$base}", 3600, function () use ($base) {
            try {
                $response = Http::timeout(4)->get("https://open.er-api.com/v6/latest/{$base}");

                if ($response->successful()) {
                    $rates = $response->json('rates') ?? [];
                    return [
                        'success' => true,
                        'base'    => $base,
                        'rates'   => [
                            'IDR' => $rates['IDR'] ?? 16602.00,
                            'EUR' => $rates['EUR'] ?? 0.92,
                            'SGD' => $rates['SGD'] ?? 1.34,
                            'CNY' => $rates['CNY'] ?? 7.23,
                            'AUD' => $rates['AUD'] ?? 1.52,
                            'JPY' => $rates['JPY'] ?? 154.20,
                        ],
                        'updated_at' => now()->toIso8601String(),
                        'source'     => 'Live ExchangeRate API',
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("ExchangeRate API failed: " . $e->getMessage());
            }

            // Realistic baseline fallback
            return [
                'success' => false,
                'base'    => $base,
                'rates'   => [
                    'IDR' => 16602.00,
                    'EUR' => 0.92,
                    'SGD' => 1.34,
                    'CNY' => 7.23,
                    'AUD' => 1.52,
                    'JPY' => 154.20,
                ],
                'updated_at' => now()->toIso8601String(),
                'source'     => 'Standard Industrial Benchmark',
            ];
        });
    }

    /**
     * Fetch real-time maritime, supply-chain & economy news with real article photos.
     */
    public function getLiveMaritimeNews(bool $forceRefresh = false): array
    {
        $cacheKey = 'live_maritime_news_v3';
        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, 900, function () {
            $feeds = [
                [
                    'url' => 'https://splash247.com/feed/',
                    'category' => 'shipping',
                    'source' => 'Splash247 Maritime',
                ],
                [
                    'url' => 'https://www.supplychaindive.com/feeds/news/',
                    'category' => 'logistics',
                    'source' => 'Supply Chain Dive',
                ],
                [
                    'url' => 'https://www.antaranews.com/rss/ekonomi.xml',
                    'category' => 'economy',
                    'source' => 'ANTARA Ekonomi',
                ],
            ];

            $articles = [];

            foreach ($feeds as $feed) {
                try {
                    $response = Http::timeout(6)
                        ->withHeaders(['User-Agent' => 'Mozilla/5.0 CargoTrace/1.0'])
                        ->get($feed['url']);

                    if (!$response->successful()) {
                        continue;
                    }

                    $xml = @simplexml_load_string($response->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
                    if (!$xml || !isset($xml->channel->item)) {
                        continue;
                    }

                    $count = 0;
                    foreach ($xml->channel->item as $item) {
                        if ($count >= 6) {
                            break;
                        }

                        $title = trim((string) $item->title);
                        $link = trim((string) $item->link);
                        $rawDesc = (string) $item->description;
                        $pubDate = (string) $item->pubDate;

                        // Extract real image from enclosure, media:content, media:thumbnail, or <img>
                        $image = null;
                        if (isset($item->enclosure['url'])) {
                            $image = (string) $item->enclosure['url'];
                        }
                        if (!$image) {
                            $media = $item->children('http://search.yahoo.com/mrss/');
                            if (isset($media->content)) {
                                $attrs = $media->content->attributes();
                                if (isset($attrs['url'])) {
                                    $image = (string) $attrs['url'];
                                }
                            }
                            if (!$image && isset($media->thumbnail)) {
                                $attrs = $media->thumbnail->attributes();
                                if (isset($attrs['url'])) {
                                    $image = (string) $attrs['url'];
                                }
                            }
                        }
                        if (!$image && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $rawDesc, $m)) {
                            $image = $m[1];
                        }

                        // Skip items without a real article image
                        if (!$image) {
                            continue;
                        }

                        $cleanDesc = trim(html_entity_decode(strip_tags($rawDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                        $cleanDesc = preg_replace('/\s+/', ' ', $cleanDesc);
                        if ($cleanDesc === '') {
                            $cleanDesc = $title;
                        }

                        $pubTs = $pubDate ? strtotime($pubDate) : time();
                        if (!$pubTs) {
                            $pubTs = time();
                        }

                        $articles[] = [
                            'title' => $title,
                            'url' => $link,
                            'category' => $feed['category'],
                            'source' => $feed['source'],
                            'image' => $image,
                            'content_preview' => mb_strimwidth($cleanDesc, 0, 240, '...'),
                            'full_content' => $cleanDesc,
                            'published_ts' => $pubTs,
                            'is_live' => true,
                        ];
                        $count++;
                    }
                } catch (\Throwable $e) {
                    Log::warning("Live RSS feed failed ({$feed['url']}): " . $e->getMessage());
                }
            }

            usort($articles, fn ($a, $b) => $b['published_ts'] <=> $a['published_ts']);

            return $articles;
        });
    }

    /**
     * Map WMO weather codes to human readable condition string.
     */
    private function mapWeatherCode(int $code): string
    {
        return match ($code) {
            0       => 'Clear Sky',
            1, 2, 3 => 'Partly Cloudy',
            45, 48  => 'Foggy / Low Visibility',
            51, 53, 55, 61, 63, 65 => 'Rain Shower',
            71, 73, 75 => 'Snow Flurries',
            80, 81, 82 => 'Heavy Rain Shower',
            95, 96, 99 => 'Severe Thunderstorm',
            default    => 'Normal Conditions',
        };
    }
}
