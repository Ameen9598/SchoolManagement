<?php

namespace App\Livewire\School;

use App\Models\Grade;
use App\Models\OnlineClass;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Section;
use App\Models\StaffDetail;
use App\Models\Subject;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Online Classes & Quizzes (LMS)')]
class LmsManager extends Component
{
    public string $classTitle = '';
    public string $meetingUrl = 'https://meet.google.com/';
    public string $scheduledAt = '';
    public ?int $grade_id = null;
    public ?int $section_id = null;
    public ?int $subject_id = null;

    public string $quizTitle = '';
    public string $questionText = '';
    public string $optA = '';
    public string $optB = '';
    public string $optC = '';
    public string $optD = '';
    public string $correctOption = '';
    public ?int $selectedQuizId = null;

    public function mount(): void
    {
        $this->scheduledAt = now()->addDay()->format('Y-m-d\TH:i');
    }

    public function createOnlineClass(): void
    {
        $this->validate([
            'classTitle' => 'required|string',
            'meetingUrl' => 'required|url',
            'grade_id' => 'required|exists:grades,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);
        $schoolId = auth()->user()->school_id;
        $staff = auth()->user()->staffDetail ?? StaffDetail::where('school_id', $schoolId)->first();

        OnlineClass::create([
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'staff_id' => $staff->id,
            'title' => $this->classTitle,
            'meeting_url' => $this->meetingUrl,
            'scheduled_at' => $this->scheduledAt,
        ]);
        $this->reset('classTitle');
        session()->flash('status', 'Live online class scheduled.');
    }

    public function createQuiz(): void
    {
        $this->validate(['quizTitle' => 'required|string', 'grade_id' => 'required|exists:grades,id', 'subject_id' => 'required|exists:subjects,id']);
        $schoolId = auth()->user()->school_id;
        $staff = auth()->user()->staffDetail ?? StaffDetail::where('school_id', $schoolId)->first();

        $quiz = Quiz::create([
            'school_id' => $schoolId,
            'grade_id' => $this->grade_id,
            'subject_id' => $this->subject_id,
            'staff_id' => $staff->id,
            'title' => $this->quizTitle,
        ]);
        $this->selectedQuizId = $quiz->id;
        $this->reset('quizTitle');
        session()->flash('status', 'Quiz created. Add MCQ questions below.');
    }

    public function addQuestion(): void
    {
        $this->validate([
            'selectedQuizId' => 'required|exists:quizzes,id',
            'questionText' => 'required|string',
            'optA' => 'required', 'optB' => 'required', 'correctOption' => 'required',
        ]);
        QuizQuestion::create([
            'quiz_id' => $this->selectedQuizId,
            'question' => $this->questionText,
            'options' => array_values(array_filter([$this->optA, $this->optB, $this->optC, $this->optD])),
            'correct_option' => $this->correctOption,
            'marks' => 5,
        ]);
        $this->reset(['questionText', 'optA', 'optB', 'optC', 'optD', 'correctOption']);
        session()->flash('status', 'MCQ question added.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;
        return view('livewire.school.lms-manager', [
            'grades' => Grade::where('school_id', $schoolId)->get(),
            'sections' => Section::where('school_id', $schoolId)->get(),
            'subjects' => Subject::where('school_id', $schoolId)->get(),
            'onlineClasses' => OnlineClass::with(['grade', 'section', 'subject'])->where('school_id', $schoolId)->latest()->get(),
            'quizzes' => Quiz::with(['grade', 'subject', 'questions'])->where('school_id', $schoolId)->latest()->get(),
        ]);
    }
}
