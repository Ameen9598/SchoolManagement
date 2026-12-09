<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\StaffDetail;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Quizzes')]
class QuizzesManager extends Component
{
    public bool $showQuizModal = false;
    public bool $showQuestionModal = false;

    public ?int $editingId = null;
    public ?int $grade_id = null;
    public ?int $subject_id = null;
    public string $title = '';
    public int $duration_minutes = 15;

    public ?int $questionQuizId = null;
    public string $questionText = '';
    public string $optA = '';
    public string $optB = '';
    public string $optC = '';
    public string $optD = '';
    public string $correctOption = '';

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showQuizModal = true;
    }

    public function saveQuiz(): void
    {
        $this->validate([
            'grade_id' => 'required|exists:grades,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
        ]);

        $schoolId = auth()->user()->school_id;
        $staff = auth()->user()->staffDetail ?? StaffDetail::where('school_id', $schoolId)->first();

        $payload = [
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'subject_id' => $this->subject_id,
            'staff_id' => $staff->id,
            'title' => $this->title,
            'duration_minutes' => $this->duration_minutes,
            'is_published' => true,
        ];

        if ($this->editingId) {
            Quiz::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Quiz updated.');
        } else {
            Quiz::create($payload);
            session()->flash('status', 'Quiz created.');
        }

        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $q = Quiz::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $q->id;
        $this->grade_id = $q->grade_id;
        $this->subject_id = $q->subject_id;
        $this->title = $q->title;
        $this->duration_minutes = $q->duration_minutes;
        $this->showQuizModal = true;
    }

    public function delete(int $id): void
    {
        Quiz::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        if ($this->editingId === $id) $this->cancelEdit();
        session()->flash('status', 'Quiz deleted.');
    }

    public function openQuestionModal(int $quizId): void
    {
        $this->questionQuizId = $quizId;
        $this->reset(['questionText', 'optA', 'optB', 'optC', 'optD', 'correctOption']);
        $this->showQuestionModal = true;
    }

    public function saveQuestion(): void
    {
        $this->validate([
            'questionQuizId' => 'required|exists:quizzes,id',
            'questionText' => 'required|string',
            'optA' => 'required',
            'optB' => 'required',
            'correctOption' => 'required',
        ]);

        QuizQuestion::create([
            'quiz_id' => $this->questionQuizId,
            'question' => $this->questionText,
            'options' => array_values(array_filter([$this->optA, $this->optB, $this->optC, $this->optD])),
            'correct_option' => $this->correctOption,
            'marks' => 5,
        ]);

        $this->showQuestionModal = false;
        session()->flash('status', 'MCQ question added.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showQuizModal', 'editingId', 'grade_id', 'subject_id', 'title']);
        $this->duration_minutes = 15;
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.quizzes-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'quizzes' => Quiz::with(['grade', 'subject', 'questions'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
