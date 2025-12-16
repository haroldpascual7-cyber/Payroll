<?php

namespace App\Http\Controllers;

use App\Models\ChatbotRule;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $question = strtolower($request->question);
        $keywords = explode(' ', $question);

        // Find matching rules
        $rules = ChatbotRule::where('is_active', true)
            ->get()
            ->map(function ($rule) use ($question, $keywords) {
                $score = 0;
                $ruleKeywords = $rule->keywords ?? [];
                
                // Check keyword matches
                foreach ($keywords as $keyword) {
                    if (in_array($keyword, $ruleKeywords)) {
                        $score += 2;
                    }
                    if (stripos($rule->question, $keyword) !== false) {
                        $score += 1;
                    }
                }

                // Check direct question match
                if (stripos($rule->question, $question) !== false) {
                    $score += 5;
                }

                return [
                    'rule' => $rule,
                    'score' => $score + $rule->priority,
                ];
            })
            ->sortByDesc('score')
            ->first();

        if ($rules && $rules['score'] > 0) {
            return response()->json([
                'success' => true,
                'answer' => $rules['rule']->answer,
                'category' => $rules['rule']->category,
            ]);
        }

        return response()->json([
            'success' => false,
            'answer' => 'I apologize, but I couldn\'t find a specific answer to your question. Please try rephrasing your question or contact your HR department for assistance.',
        ]);
    }

    public function index()
    {
        $categories = ChatbotRule::where('is_active', true)
            ->select('category')
            ->distinct()
            ->get();

        $faqs = ChatbotRule::where('is_active', true)
            ->orderBy('category')
            ->orderBy('priority', 'desc')
            ->get()
            ->groupBy('category');

        return view('chatbot.index', compact('categories', 'faqs'));
    }
}
