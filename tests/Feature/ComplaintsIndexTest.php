<?php

use App\Livewire\Complaints\Index;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
    actingAs($this->user);
});

it('renders the complaints index page', function () {
    $this->get(route('complaints.index'))->assertOk();
});

it('can create a complaint', function () {
    Livewire::test(Index::class)
        ->call('create')
        ->assertSet('showFormModal', true)
        ->set('title', 'Test Complaint')
        ->set('description', 'This is a test description.')
        ->set('category', 'Technical')
        ->set('status', 'pending')
        ->call('save')
        ->assertSet('showFormModal', false);

    expect(Complaint::where('title', 'Test Complaint')->exists())->toBeTrue();
});

it('validates required fields on save', function () {
    Livewire::test(Index::class)
        ->call('create')
        ->call('save')
        ->assertHasErrors(['title', 'description']);
});

it('can edit an existing complaint', function () {
    $complaint = Complaint::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(Index::class)
        ->call('edit', $complaint->id)
        ->assertSet('editingId', $complaint->id)
        ->assertSet('showFormModal', true)
        ->set('title', 'Updated Title')
        ->call('save')
        ->assertSet('showFormModal', false);

    expect($complaint->fresh()->title)->toBe('Updated Title');
});

it('can delete a complaint', function () {
    $complaint = Complaint::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(Index::class)
        ->call('confirmDelete', $complaint->id)
        ->assertSet('showDeleteModal', true)
        ->call('delete')
        ->assertSet('showDeleteModal', false);

    expect(Complaint::find($complaint->id))->toBeNull();
});

it('can search complaints', function () {
    Complaint::factory()->create(['user_id' => $this->user->id, 'title' => 'Network Issue']);
    Complaint::factory()->create(['user_id' => $this->user->id, 'title' => 'Billing Problem']);

    Livewire::test(Index::class)
        ->set('search', 'Network')
        ->assertSee('Network Issue')
        ->assertDontSee('Billing Problem');
});

it('can filter complaints by status', function () {
    Complaint::factory()->create(['user_id' => $this->user->id, 'status' => 'pending', 'title' => 'Pending One']);
    Complaint::factory()->create(['user_id' => $this->user->id, 'status' => 'resolved', 'title' => 'Resolved One']);

    Livewire::test(Index::class)
        ->set('filterStatus', 'pending')
        ->assertSee('Pending One')
        ->assertDontSee('Resolved One');
});
