<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnboardingAnswer;
use App\Models\OnboardingQuestion;
use Illuminate\Http\Request;

class AdminOnboardingQuestionController extends Controller
{
    public function index()
    {
        $questions = OnboardingQuestion::with('answers')->ordered()->get();
        return view('admin.onboarding-questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.onboarding-questions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'question'          => 'required|string|max:1000',
            'category'          => 'required|in:general,terminology,expression,location,lifestyle',
            'difficulty'        => 'required|in:easy,medium,hard',
            'weight'            => 'required|integer|min:1|max:5',
            'sort_order'        => 'required|integer|min:0',
            'answers'           => 'required|array|min:2|max:8',
            'answers.*.text'    => 'required|string|max:255',
            'answers.*.correct' => 'sometimes|boolean',
        ]);

        $this->validateHasCorrectAnswer($request);

        $question = OnboardingQuestion::create([
            'question'   => $request->input('question'),
            'category'   => $request->input('category'),
            'difficulty' => $request->input('difficulty'),
            'weight'     => $request->input('weight'),
            'sort_order' => $request->input('sort_order', 0),
            'is_active'  => $request->boolean('is_active', true),
        ]);

        $this->syncAnswers($question, $request->input('answers', []));

        return redirect()->route('admin.onboarding-questions.index')
            ->with('success', 'Question created successfully.');
    }

    public function edit(OnboardingQuestion $onboardingQuestion)
    {
        $onboardingQuestion->load('answers');
        return view('admin.onboarding-questions.edit', ['question' => $onboardingQuestion]);
    }

    public function update(Request $request, OnboardingQuestion $onboardingQuestion)
    {
        $request->validate([
            'question'          => 'required|string|max:1000',
            'category'          => 'required|in:general,terminology,expression,location,lifestyle',
            'difficulty'        => 'required|in:easy,medium,hard',
            'weight'            => 'required|integer|min:1|max:5',
            'sort_order'        => 'required|integer|min:0',
            'answers'           => 'required|array|min:2|max:8',
            'answers.*.text'    => 'required|string|max:255',
            'answers.*.correct' => 'sometimes|boolean',
        ]);

        $this->validateHasCorrectAnswer($request);

        $onboardingQuestion->update([
            'question'   => $request->input('question'),
            'category'   => $request->input('category'),
            'difficulty' => $request->input('difficulty'),
            'weight'     => $request->input('weight'),
            'sort_order' => $request->input('sort_order', 0),
            'is_active'  => $request->boolean('is_active', true),
        ]);

        $this->syncAnswers($onboardingQuestion, $request->input('answers', []));

        return redirect()->route('admin.onboarding-questions.index')
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(OnboardingQuestion $onboardingQuestion)
    {
        $onboardingQuestion->delete();
        return redirect()->route('admin.onboarding-questions.index')
            ->with('success', 'Question deleted.');
    }

    private function validateHasCorrectAnswer(Request $request): void
    {
        $answers = $request->input('answers', []);
        $hasCorrect = collect($answers)->contains(fn($a) => !empty($a['correct']));

        if (!$hasCorrect) {
            abort(422, 'At least one answer must be marked as correct.');
        }
    }

    private function syncAnswers(OnboardingQuestion $question, array $answers): void
    {
        $question->answers()->delete();

        foreach ($answers as $idx => $a) {
            if (empty(trim($a['text'] ?? ''))) continue;

            OnboardingAnswer::create([
                'question_id' => $question->id,
                'text'        => $a['text'],
                'is_correct'  => !empty($a['correct']),
                'sort_order'  => $idx,
            ]);
        }
    }
}
