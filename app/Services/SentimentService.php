<?php

namespace App\Services;

use App\Models\NegativeWord;
use App\Models\PositiveWord;

class SentimentService
{
    /**
     * Analyze text sentiment using database lexicon dictionary.
     */
    public function analyze(string $text): array
    {
        $positiveWords = PositiveWord::pluck('word')->map(fn($w) => strtolower(trim($w)))->toArray();
        $negativeWords = NegativeWord::pluck('word')->map(fn($w) => strtolower(trim($w)))->toArray();

        // Fallback default dictionary if DB is empty
        if (empty($positiveWords)) {
            $positiveWords = ['growth', 'increase', 'profit', 'stable', 'improve', 'boom', 'surge', 'peace', 'recovery', 'efficient'];
        }
        if (empty($negativeWords)) {
            $negativeWords = ['war', 'crisis', 'inflation', 'delay', 'disaster', 'strike', 'conflict', 'decline', 'congestion', 'damage'];
        }

        // Clean & tokenize text into words
        $cleanText = strtolower(preg_replace('/[^a-zA-Z0-9\s]/', ' ', $text));
        $words = array_filter(explode(' ', $cleanText), fn($w) => strlen($w) > 2);

        $positiveScore = 0;
        $negativeScore = 0;
        $matchedPositive = [];
        $matchedNegative = [];

        foreach ($words as $word) {
            if (in_array($word, $positiveWords)) {
                $positiveScore++;
                $matchedPositive[] = $word;
            }
            if (in_array($word, $negativeWords)) {
                $negativeScore++;
                $matchedNegative[] = $word;
            }
        }

        $totalMatches = $positiveScore + $negativeScore;
        $positivePct = $totalMatches > 0 ? round(($positiveScore / $totalMatches) * 100) : 50;
        $negativePct = $totalMatches > 0 ? round(($negativeScore / $totalMatches) * 100) : 0;
        $neutralPct  = $totalMatches > 0 ? (100 - $positivePct - $negativePct) : 50;

        if ($positiveScore > $negativeScore) {
            $sentiment = 'Positive';
        } elseif ($negativeScore > $positiveScore) {
            $sentiment = 'Negative';
        } else {
            $sentiment = 'Neutral';
        }

        return [
            'sentiment'        => $sentiment,
            'positive_score'   => $positiveScore,
            'negative_score'   => $negativeScore,
            'positive_pct'     => $positivePct,
            'negative_pct'     => $negativePct,
            'neutral_pct'      => max(0, $neutralPct),
            'matched_positive' => array_unique($matchedPositive),
            'matched_negative' => array_unique($matchedNegative),
        ];
    }
}
