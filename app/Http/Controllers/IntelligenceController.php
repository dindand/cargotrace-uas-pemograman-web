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
        $query = NewsArticle::orderBy('published_at', 'desc');

        if ($category !== 'ALL') {
            $query->where('category', $category);
        }

        if ($impact !== 'ALL') {
            $query->where('sentiment', $impact);
        }

        $articles = $query->paginate(9)->withQueryString();

        $positiveWords = PositiveWord::pluck('word')->toArray();
        $negativeWords = NegativeWord::pluck('word')->toArray();

        return view('intelligence.news', compact('articles', 'positiveWords', 'negativeWords', 'category', 'impact'));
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
