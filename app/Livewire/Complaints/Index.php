<?php

namespace App\Livewire\Complaints;

use App\Models\Complaint;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Complaints')]
#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filterStatus = '';

    public ?int $editingId = null;

    public string $title = '';

    public string $description = '';

    public string $category = '';

    public string $status = 'pending';

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    public ?int $deletingId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatus(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function complaints(): LengthAwarePaginator
    {
        return Complaint::query()
            ->with('user')
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%")
                ->orWhere('description', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->latest()
            ->paginate(10);
    }

    public function create(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showFormModal = true;
    }

    public function edit(int $id): void
    {
        $complaint = Complaint::findOrFail($id);

        $this->editingId = $complaint->id;
        $this->title = $complaint->title;
        $this->description = $complaint->description;
        $this->category = $complaint->category ?? '';
        $this->status = $complaint->status;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,resolved,closed'],
        ]);

        if ($this->editingId) {
            $complaint = Complaint::findOrFail($this->editingId);
            $complaint->update($validated);
            Flux::toast(variant: 'success', text: __('Complaint updated.'));
        } else {
            Auth::user()->complaints()->create($validated);
            Flux::toast(variant: 'success', text: __('Complaint created.'));
        }

        $this->showFormModal = false;
        $this->resetForm();
        unset($this->complaints);
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            Complaint::findOrFail($this->deletingId)->delete();
            Flux::toast(variant: 'success', text: __('Complaint deleted.'));
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        unset($this->complaints);
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.complaints.index');
    }

    private function resetForm(): void
    {
        $this->title = '';
        $this->description = '';
        $this->category = '';
        $this->status = 'pending';
        $this->editingId = null;
        $this->resetValidation();
    }
}
