<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(): View
    {
        $questions = Question::query()->orderBy('id')->get();

        return view('questions.index', compact('questions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['nullable', 'string'],
        ]);

        foreach ($validated['answers'] as $questionId => $answerText) {
            $text = is_string($answerText) ? trim($answerText) : '';
            if ($text === '') {
                continue;
            }

            Answer::create([
                'question_id' => (int) $questionId,
                'answer_text' => $text,
            ]);
        }

        return redirect()
            ->back()
            ->with('status', 'Thank you for answering the questionnaire!');
    }
}


