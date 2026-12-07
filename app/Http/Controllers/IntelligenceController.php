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
                $text = $item['title'] . ' ' . $item['full_content'];
                $analysis = $this->sentimentService->analyze($text);
                $item['sentiment'] = $analysis['sentiment'] ?? 'Neutral';
                $item['decision_note'] = $this->buildDecisionNote($text, $item['sentiment']);
                $item['published_at'] = \Carbon\Carbon::createFromTimestamp($item['published_ts'] ?? time());
                return (object) $item;
            });
            $isLiveFeed = true;
        } else {
            // Fallback to DB articles if offline
            $allItems = NewsArticle::orderBy('published_at', 'desc')->get()->map(function ($a) {
                $a->is_live = false;
                $a->image = null;
                $a->full_content = $a->content_preview;
                $a->decision_note = $this->buildDecisionNote($a->title . ' ' . $a->content_preview, $a->sentiment);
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

    private function buildDecisionNote(string $text, string $sentiment): string
    {
        $t = mb_strtolower($text);

        if (str_contains($t, 'squeeze') || str_contains($t, 'delay') || str_contains($t, 'congestion') || str_contains($t, 'strike') || str_contains($t, 'attack') || str_contains($t, 'hormuz') || str_contains($t, 'red sea')) {
            return 'Pertimbangan: Ada potensi hambatan jalur atau kepadatan pengiriman. Disarankan booking armada lebih awal, tambah cadangan waktu 2–4 hari, atau siapkan jalur alternatif.';
        }
        if (str_contains($t, 'tariff') || str_contains($t, 'bea') || str_contains($t, 'pajak') || str_contains($t, 'inflation') || str_contains($t, 'kurs') || str_contains($t, 'rupiah') || str_contains($t, 'harga')) {
            return 'Pertimbangan: Berpengaruh pada biaya ekspor–impor & nilai tukar. Tinjau ulang estimasi bea masuk, ongkos kirim, dan margin harga barang sebelum kirim.';
        }
        if ($sentiment === 'Positive' || str_contains($t, 'growth') || str_contains($t, 'orderbook') || str_contains($t, 'swells') || str_contains($t, 'deal') || str_contains($t, 'ekspor') || str_contains($t, 'naik')) {
            return 'Pertimbangan: Peluang bagus untuk kelancaran distribusi & kapasitas armada. Momen tepat untuk negosiasi tarif pengiriman atau menambah volume ekspor–impor.';
        }
        if ($sentiment === 'Negative') {
            return 'Pertimbangan: Waspadai risiko gangguan rantai pasok. Pantau status kapal/pesawat lebih sering dan siapkan opsi carrier cadangan.';
        }

        return 'Pertimbangan: Informasi pasar terkini untuk referensi penjadwalan pengiriman dan perencanaan stok ekspor–impor Anda.';
    }
}
