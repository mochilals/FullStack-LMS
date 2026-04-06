<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Result;
use App\Models\Question;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function show($id)
    {
        // Pastikan model Exam sudah memiliki public function questions()
        $exam = Exam::with(['questions.options'])->findOrFail($id);
        return view('exam.show', compact('exam'));
    }

    public function submit(Request $request, $id)
{
    $exam = Exam::with('questions.options')->findOrFail($id);
    $userAnswers = $request->input('answers', []); 
    $totalQuestions = $exam->questions->count();
    $correctCount = 0;

    foreach ($exam->questions as $question) {
        $selectedOptionId = $userAnswers[$question->id] ?? null;
        $correctOption = $question->options->where('is_correct', 1)->first();
        if ($correctOption && $selectedOptionId == $correctOption->id) {
            $correctCount++;
        }
    }

    $score = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;

    // SIMPAN KE DATABASE
    Result::create([
        'user_id' => auth()->id(),
        'exam_id' => $id,
        'score' => round($score),
        'correct_answers' => $correctCount,
        'wrong_answers' => $totalQuestions - $correctCount,
    ]);

    return redirect()->route('exam.result', $id)->with([
        'score' => round($score),
        'correct' => $correctCount,
        // ... data lainnya
    ]);
}

    public function result($id)
    {
        $exam = Exam::findOrFail($id);

        // Proteksi: Jika tidak ada data skor di session, balikkan ke dashboard
        if (!session()->has('score')) {
            return redirect()->route('dashboard')->with('error', 'Silakan selesaikan ujian terlebih dahulu.');
        }

        return view('exam.result', compact('exam'));
    }
}