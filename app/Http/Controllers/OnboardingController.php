<?php

namespace App\Http\Controllers;

use App\Models\OnboardingAnswer;
use App\Models\OnboardingQuestion;
use App\Models\OnboardingSession;
use App\Models\SignupSetting;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        if (!$user->needsOnboarding()) {
            return redirect()->route('home');
        }

        $totalAttempts   = OnboardingSession::countAttemptsForUser($user);
        $maxAttempts     = SignupSetting::onboardingMaxAttempts();
        $attemptsLeft    = max(0, $maxAttempts - $totalAttempts);
        $lastSession     = OnboardingSession::where('user_id', $user->id)->latest()->first();

        // User has exhausted all attempts and is fully blocked
        if ($lastSession && $lastSession->isFailed() && $attemptsLeft <= 0) {
            return view('onboarding.culture', [
                'state'   => 'blocked',
                'message' => SignupSetting::onboardingFailMessage(),
            ]);
        }

        // Build a fresh session with random questions
        $count     = SignupSetting::onboardingQuestionsCount();
        $questions = OnboardingQuestion::forSession($count)->with('answers')->get();

        if ($questions->isEmpty()) {
            // No questions — auto-pass (misconfiguration safety net)
            $user->forceFill(['onboarding_verified_at' => now()])->save();
            return redirect()->route('home')->with('success', 'Welcome to SouthApp!');
        }

        $attemptNumber = $totalAttempts + 1;

        $session = OnboardingSession::create([
            'user_id'        => $user->id,
            'question_ids'   => $questions->pluck('id')->all(),
            'status'         => 'pending',
            'attempt_number' => $attemptNumber,
            'ip_address'     => $request->ip(),
        ]);

        // Shuffle answers for each question so order is randomised each render
        $questions->each(fn($q) => $q->setRelation('answers', $q->answers->shuffle()));

        return view('onboarding.culture', [
            'state'        => 'quiz',
            'questions'    => $questions,
            'session'      => $session,
            'attemptsLeft' => $attemptsLeft,
            'maxAttempts'  => $maxAttempts,
            'attemptNum'   => $attemptNumber,
        ]);
    }

    public function verify(Request $request)
    {
        $user    = $request->user();
        $session = OnboardingSession::where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please refresh.'], 422);
        }

        $submitted   = $request->input('answers', []);
        $questionIds = $session->question_ids ?? [];

        if (empty($questionIds)) {
            return response()->json(['success' => false, 'message' => 'Invalid session.'], 422);
        }

        // Load questions + answers in one query
        $questions = OnboardingQuestion::with('answers')
            ->whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $score    = 0;
        $maxScore = 0;

        foreach ($questionIds as $qId) {
            $question = $questions[$qId] ?? null;
            if (!$question) continue;

            $maxScore += $question->weight;
            $selectedId = $submitted[$qId] ?? null;

            if ($selectedId) {
                $answer = $question->answers->firstWhere('id', (int) $selectedId);
                if ($answer && $answer->is_correct) {
                    $score += $question->weight;
                }
            }
        }

        $passingScore = SignupSetting::onboardingPassingScore();
        $passed       = $score >= $passingScore;

        $session->update([
            'answers'      => $submitted,
            'score'        => $score,
            'max_score'    => $maxScore,
            'status'       => $passed ? 'passed' : 'failed',
            'completed_at' => now(),
        ]);

        if ($passed) {
            $user->forceFill(['onboarding_verified_at' => now()])->save();
            return response()->json([
                'success'  => true,
                'redirect' => route('home'),
            ]);
        }

        // Failed — check remaining attempts
        $totalAttempts = OnboardingSession::countAttemptsForUser($user);
        $maxAttempts   = SignupSetting::onboardingMaxAttempts();
        $attemptsLeft  = max(0, $maxAttempts - $totalAttempts);

        if ($attemptsLeft > 0) {
            return response()->json([
                'success'      => false,
                'retry'        => true,
                'attemptsLeft' => $attemptsLeft,
            ]);
        }

        return response()->json([
            'success' => false,
            'retry'   => false,
            'message' => SignupSetting::onboardingFailMessage(),
        ]);
    }
}
