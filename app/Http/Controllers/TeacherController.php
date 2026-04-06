<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question; // Tambahkan ini agar Question dikenali
use App\Models\Option;   // Tambahkan ini agar Option dikenali
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan ini untuk transaksi database

class TeacherController extends Controller
{
    public function index()
    {
        // Mengambil semua ujian dan menghitung jumlah pertanyaan
        $exams = Exam::withCount('questions')->get();
        
        return view('teacher.dashboard', compact('exams'));
    }

    public function create()
    {
        $exams = Exam::all(); 
        return view('teacher.create', compact('exams'));
    }

    /**
     * Simpan 1 Soal (Single Insert)
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'question_text' => 'required',
            'options' => 'required|array|min:4',
            'correct_option' => 'required' 
        ]);

        DB::transaction(function () use ($request) {
            $question = Question::create([
                'exam_id' => $request->exam_id,
                'question_text' => $request->question_text,
            ]);

            foreach ($request->options as $index => $text) {
                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $text,
                    'is_correct' => ($index == $request->correct_option) ? 1 : 0,
                ]);
            }
        });

        return redirect()->route('teacher.dashboard')->with('success', 'Soal berhasil ditambahkan!');
    }

    

    /**
     * Simpan Banyak Soal Sekaligus (Bulk Insert)
     */
    public function storeBulk(Request $request)
    {
        // Validasi input array questions
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'questions' => 'required|array',
            'questions.*.text' => 'required',
            'questions.*.options' => 'required|array|min:4',
            'questions.*.correct' => 'required',
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->questions as $qData) {
                    // 1. Simpan Pertanyaan
                    $question = Question::create([
                        'exam_id' => $request->exam_id,
                        'question_text' => $qData['text'],
                    ]);

                    // 2. Simpan Opsi (A, B, C, D)
                    foreach ($qData['options'] as $index => $optionText) {
                        Option::create([
                            'question_id' => $question->id,
                            'option_text' => $optionText,
                            'is_correct' => ($index == $qData['correct']) ? 1 : 0,
                        ]);
                    }
                }
            });

            return redirect()->route('teacher.dashboard')->with('success', 'Semua soal berhasil disimpan!');
            
        } catch (\Exception $e) {
            // Jika ada error, kembali ke halaman sebelumnya dengan pesan error
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data.');
        }
    }

public function results()
{
    // Mengambil semua hasil, termasuk data user dan exam-nya
    $results = \App\Models\Result::with(['user', 'exam'])
                ->latest()
                ->get();

    return view('teacher.results', compact('results'));
}
}