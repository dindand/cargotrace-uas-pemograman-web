<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\NewsArticle;
use App\Models\NegativeWord;
use App\Models\PositiveWord;
use App\Models\RiskScore;
use App\Services\ExternalApiService;
use App\Services\RiskEngineService;
use App\Services\SentimentService;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    protected RiskEngineService $riskEngine;
    protected SentimentService $sentimentService;
    protected ExternalApiService $apiService;

    public function __construct(
        RiskEngineService $riskEngine,
        SentimentService $sentimentService,
        ExternalApiService $apiService
    ) {
        $this->riskEngine = $riskEngine;
        $this->sentimentService = $sentimentService;
        $this->apiService = $apiService;
    }

    public function risk(Request $request)
    {
        $countries = Country::with('latestRiskScore')->get();

        // Selected Country for Deep Analytics
        $selectedCode = $request->query('country', 'DE');
        $selectedCountry = Country::where('code', $selectedCode)->first() ?? $countries->first();

        // Comparison feature (Page 6: Germany vs Australia)
        $compareCode = $request->query('compare_with', 'AU');
        $compareCountry = Country::where('code', $compareCode)->first();

        // Calculate live or fetch latest risk score
        $latestRisk = $selectedCountry ? $this->riskEngine->computeRisk($selectedCountry) : null;
        $compareRisk = $compareCountry ? $this->riskEngine->computeRisk($compareCountry) : null;

        // Exchange rate info
        $exchange = $this->apiService->getExchangeRates('USD');

        return view('intelligence.risk', compact(
            'countries',
            'selectedCountry',
            'latestRisk',
            'compareCountry',
            'compareRisk',
            'exchange'
        ));
    }

    public function news(Request $request)
    {
        $category = $request->query('category', 'ALL');
        $impact = $request->query('impact', 'ALL');
        $forceRefresh = $request->boolean('refresh');

        // 1. Fetch real-time live news from RSS/API
        $liveRaw = $this->apiService->getLiveMaritimeNews($forceRefresh);

        if (!empty($liveRaw)) {
            $allItems = collect($liveRaw)->map(function ($item) {
                $analysis = $this->sentimentService->analyze($item['title'] . ' ' . $item['full_content']);
                $item['sentiment'] = $analysis['sentiment'] ?? 'Neutral';
                return (object) $item;
            });
            $isLiveFeed = true;
        } else {
            // Fallback to DB articles if offline
            $allItems = NewsArticle::orderBy('published_at', 'desc')->get()->map(function ($a) {
                $a->is_live = false;
                $a->image = null;
                $a->full_content = $a->content_preview;
                return $a;
            });
            $isLiveFeed = false;
        }

        if ($category !== 'ALL') {
            $allItems = $allItems->where('category', $category);
        }

        if ($impact !== 'ALL') {
            $allItems = $allItems->where('sentiment', $impact);
        }

        $articles = $allItems->values();

        $positiveWords = PositiveWord::pluck('word')->toArray();
        $negativeWords = NegativeWord::pluck('word')->toArray();

        return view('intelligence.news', compact('articles', 'positiveWords', 'negativeWords', 'category', 'impact', 'isLiveFeed'));
    }

    public function testSentiment(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        $result = $this->sentimentService->analyze($validated['text']);

        return response()->json($result);
    }
}
