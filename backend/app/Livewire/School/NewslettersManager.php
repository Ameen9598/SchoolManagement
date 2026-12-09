<?php

namespace App\Livewire\School;

use App\Models\Newsletter;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Circulars & Newsletters')]
class NewslettersManager extends Component
{
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $content = '';
    public string $category = 'circular';

    public function openCreateModal(): void
    {
        $this->cancelEdit();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate(['title' => 'required|string|max:255', 'content' => 'required|string']);
        $schoolId = auth()->user()->school_id;
        $payload = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category,
            'published_at' => now(),
            'created_by' => auth()->id(),
        ];
        if ($this->editingId) {
            Newsletter::where('school_id', $schoolId)->findOrFail($this->editingId)->update($payload);
            session()->flash('status', 'Circular updated.');
        } else {
            Newsletter::create($payload);
            session()->flash('status', 'Circular published.');
        }
        $this->cancelEdit();
    }

    public function edit(int $id): void
    {
        $n = Newsletter::where('school_id', auth()->user()->school_id)->findOrFail($id);
        $this->editingId = $n->id;
        $this->title = $n->title;
        $this->content = $n->content;
        $this->category = $n->category;
        $this->showModal = true;
    }

    public function delete(int $id): void
    {
        Newsletter::where('school_id', auth()->user()->school_id)->where('id', $id)->delete();
        session()->flash('status', 'Circular deleted.');
    }

    public function cancelEdit(): void
    {
        $this->reset(['showModal', 'editingId', 'title', 'content']);
        $this->category = 'circular';
    }

    public function render()
    {
        return view('livewire.school.newsletters-manager', [
            'newsletters' => Newsletter::where('school_id', auth()->user()->school_id)->latest()->get(),
        ]);
    }
}
