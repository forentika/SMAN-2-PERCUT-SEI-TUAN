<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        // Jika user adalah guru, tampilkan hanya kuis milik guru tersebut
        $guru = Guru::where('user_id', $userId)->first();
        $query = Quiz::withCount('questions')->with('guru.mapel');
        if ($guru) {
            $query->where('guru_id', $guru->id);
        }
        $quizList = $query->get();

        // Ambil semua quiz_id yang sudah dikerjakan user dari tabel quiz_attempts
        $attemptedQuizIds = QuizAttempt::where('user_id', $userId)->pluck('quiz_id')->toArray();

        return view('pages.guru.kuis.index', compact('quizList', 'attemptedQuizIds'));
    }


    public function create()
    {
        $kelasList = Kelas::all();
        return view('pages.guru.kuis.create', compact('kelasList'));
    }

    public function siswa()
    {
        $user = auth()->user();

        if ($user->siswa && $user->siswa->kelas_id) {
            $kelasId = $user->siswa->kelas_id;

            $quizList = Quiz::withCount('questions')
                ->with('guru.mapel') 
                ->where('target_class', $kelasId)
                ->get();

            $attemptedQuizIds = QuizAttempt::where('user_id', $user->id)->pluck('quiz_id')->toArray();

            return view('pages.siswa.kuis.index', compact('quizList', 'attemptedQuizIds'));
        }

        return redirect()->back()->with('error', 'Kelas siswa tidak ditemukan.');
    }


    public function store(Request $request)
    {
        $request->validate([
            
            'quiz_title' => 'required|string|max:255',
            'quiz_description' => 'required|string',
            'quiz_duration' => 'required|integer',
            'target_class' => 'required|string',
            'show_answers' => 'nullable|in:0,1',
            'allow_review' => 'nullable|in:0,1',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.options' => 'required|array|min:4',
            'questions.*.answer' => 'required|string|in:A,B,C,D',
        ]);

        // set guru_id from authenticated guru user
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        $data = $request->only(['quiz_title', 'quiz_description', 'quiz_duration', 'show_answers', 'target_class']);
        $data['show_answers'] = $request->input('show_answers', 0);
        $data['allow_review'] = $request->input('allow_review', 0);
        if ($guru) {
            $data['guru_id'] = $guru->id;
        }

        $quiz = Quiz::create($data);

        foreach ($request->input('questions') as $questionData) {
            $options = [
                'A' => $questionData['options'][0],
                'B' => $questionData['options'][1],
                'C' => $questionData['options'][2],
                'D' => $questionData['options'][3],
            ];
            $quiz->questions()->create([
                'question' => $questionData['question'],
                'options' => $options,
                'answer' => $questionData['answer'],
            ]);
        }

        return redirect()->route('pages.guru.kuis.index')->with('success', 'Kuis berhasil dibuat!');
    }

    public function kerjakan($id)
    {
        $userId = Auth::id();

        $alreadyAttempted = QuizAttempt::where('user_id', $userId)
            ->where('quiz_id', $id)
            ->exists();

        if ($alreadyAttempted) {
            return redirect()->route('pages.siswa.kuis.index')->with('error', 'Anda sudah mengerjakan kuis ini.');
        }

        $quiz = Quiz::with('questions')->findOrFail($id);

        return view('pages.siswa.kuis.kerjakan', compact('quiz'));
    }

    public function submit(Request $request, $quizId)
    {
        try {
            $userId = Auth::id();
            $quiz = Quiz::with('questions')->findOrFail($quizId);

            $alreadyAttempted = QuizAttempt::where('user_id', $userId)
                ->where('quiz_id', $quizId)
                ->exists();

            if ($alreadyAttempted) {
                return redirect()->route('pages.siswa.kuis.index')->with('error', 'Anda sudah mengerjakan kuis ini.');
            }

            $request->validate([
                'answers' => 'required|array',
                'answers.*' => 'nullable|string|in:A,B,C,D',
            ]);

            $score = 0;
            $total = $quiz->questions->count();

            foreach ($quiz->questions as $question) {
                if (
                    isset($request->answers[$question->id]) &&
                    $request->answers[$question->id] === $question->answer
                ) {
                    $score++;
                }
            }

            QuizAttempt::create([
                'user_id' => $userId,
                'quiz_id' => $quizId,
                'score' => $score,
                'answers' => $request->answers,
                'submitted_at' => now(),
                'completed_at' => now(),
            ]);

            // Determine whether students are allowed to review answers
            $forceShowAnswers = ($quiz->show_answers || ($quiz->allow_review ?? false));

            return view('pages.siswa.kuis.hasil', [
                'quiz' => $quiz,
                'score' => $score,
                'total' => $total,
                'answers' => $request->answers,
                'forceShowAnswers' => $forceShowAnswers,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses kuis: ' . $e->getMessage());
        }
    }

    /**
     * Show student's saved results for a quiz (if they have attempted it).
     */
    public function showResults($quizId)
    {
        $userId = Auth::id();

        $quiz = Quiz::with('questions')->findOrFail($quizId);

        $attempt = QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', $userId)
            ->orderBy('submitted_at', 'desc')
            ->first();

        if (! $attempt) {
            return redirect()->route('siswa.quiz')->with('error', 'Anda belum mengerjakan kuis ini.');
        }

        $score = $attempt->score;
        $total = $quiz->questions->count();
        $answers = $attempt->answers ?? [];

        $forceShowAnswers = ($quiz->show_answers || ($quiz->allow_review ?? false));

        return view('pages.siswa.kuis.hasil', [
            'quiz' => $quiz,
            'score' => $score,
            'total' => $total,
            'answers' => $answers,
            'forceShowAnswers' => $forceShowAnswers,
        ]);
    }

    public function edit($id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        if ($guru && $quiz->guru_id !== $guru->id) {
            abort(403, 'Anda tidak berhak mengakses kuis ini.');
        }
        $kelasList = Kelas::all();
        return view('pages.guru.kuis.edit', compact('quiz', 'kelasList'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quiz_title' => 'required|string|max:255',
            'quiz_description' => 'required|string',
            'quiz_duration' => 'required|integer',
            'target_class' => 'required|string',
            'show_answers' => 'nullable|in:0,1',
            'allow_review' => 'nullable|in:0,1',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string',
            'questions.*.options' => 'required|array|min:4',
            'questions.*.answer' => 'required|string|in:A,B,C,D',
        ]);

        $quiz = Quiz::findOrFail($id);
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        if ($guru && $quiz->guru_id !== $guru->id) {
            abort(403, 'Anda tidak berhak mengubah kuis ini.');
        }
        $data = $request->only(['quiz_title', 'quiz_description', 'quiz_duration', 'show_answers', 'target_class']);
        $data['show_answers'] = $request->input('show_answers', 0);
        $data['allow_review'] = $request->input('allow_review', 0);
        $quiz->update($data);

        // Update existing questions when possible, otherwise create new ones.
        foreach ($request->input('questions') as $questionData) {
            $options = [
                'A' => $questionData['options'][0],
                'B' => $questionData['options'][1],
                'C' => $questionData['options'][2],
                'D' => $questionData['options'][3],
            ];

            if (!empty($questionData['id'])) {
                $existing = $quiz->questions()->find($questionData['id']);
                if ($existing) {
                    $existing->update([
                        'question' => $questionData['question'],
                        'options' => $options,
                        'answer' => $questionData['answer'],
                    ]);
                    continue;
                }
            }

            // create new question if no existing id matched
            $quiz->questions()->create([
                'question' => $questionData['question'],
                'options' => $options,
                'answer' => $questionData['answer'],
            ]);
        }

        return redirect()->route('pages.guru.kuis.index')->with('success', 'Kuis berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        if ($guru && $quiz->guru_id !== $guru->id) {
            abort(403, 'Anda tidak berhak menghapus kuis ini.');
        }
        $quiz->delete();
        return redirect()->route('pages.guru.kuis.index')->with('success', 'Kuis berhasil dihapus!');
    }

    // Tambahan: method untuk menampilkan hasil kuis (untuk guru)
    public function hasil($quizId)
    {
        // Load quiz with questions count so we can compute percentage scores in the view
        $quiz = Quiz::withCount('questions')->findOrFail($quizId);
        $guru = Guru::where('user_id', Auth::user()->id)->first();
        if ($guru && $quiz->guru_id !== $guru->id) {
            abort(403, 'Anda tidak berhak melihat hasil kuis ini.');
        }

        // Total number of questions in the quiz
        $total = $quiz->questions_count;

        // Ambil semua attempt dari siswa yang mengerjakan quiz ini beserta relasi user
        $attempts = QuizAttempt::where('quiz_id', $quizId)
            ->with('user')
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('pages.guru.kuis.detail_hasil', compact('quiz', 'attempts', 'total'));
    }
}