<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <flux:heading size="xl">{{ __('Complaints') }}</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="create">
            {{ __('New Complaint') }}
        </flux:button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <flux:input
            wire:model.live.debounce.300ms="search"
            icon="magnifying-glass"
            placeholder="{{ __('Search complaints...') }}"
            class="w-full sm:w-72"
        />
        <flux:select wire:model.live="filterStatus" class="w-full sm:w-48">
            <flux:select.option value="">{{ __('All Statuses') }}</flux:select.option>
            <flux:select.option value="pending">{{ __('Pending') }}</flux:select.option>
            <flux:select.option value="in_progress">{{ __('In Progress') }}</flux:select.option>
            <flux:select.option value="resolved">{{ __('Resolved') }}</flux:select.option>
            <flux:select.option value="closed">{{ __('Closed') }}</flux:select.option>
        </flux:select>
    </div>

    {{-- Table --}}
    <flux:table :paginate="$this->complaints">
        <flux:table.columns>
            <flux:table.column>{{ __('Title') }}</flux:table.column>
            <flux:table.column>{{ __('Category') }}</flux:table.column>
            <flux:table.column>{{ __('Status') }}</flux:table.column>
            <flux:table.column>{{ __('Submitted By') }}</flux:table.column>
            <flux:table.column>{{ __('Date') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->complaints as $complaint)
                <flux:table.row wire:key="{{ $complaint->id }}">
                    <flux:table.cell class="font-medium">{{ $complaint->title }}</flux:table.cell>
                    <flux:table.cell>{{ $complaint->category ?? '—' }}</flux:table.cell>
                    <flux:table.cell>
                        @php
                            $statusColor = match($complaint->status) {
                                'pending'     => 'yellow',
                                'in_progress' => 'blue',
                                'resolved'    => 'green',
                                'closed'      => 'zinc',
                            };
                            $statusLabel = match($complaint->status) {
                                'pending'     => __('Pending'),
                                'in_progress' => __('In Progress'),
                                'resolved'    => __('Resolved'),
                                'closed'      => __('Closed'),
                            };
                        @endphp
                        <flux:badge :color="$statusColor" size="sm" inset="top bottom">
                            {{ $statusLabel }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $complaint->user->name }}</flux:table.cell>
                    <flux:table.cell>{{ $complaint->created_at->format('d M Y') }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <flux:button size="sm" icon="pencil" variant="ghost" wire:click="edit({{ $complaint->id }})" />
                            <flux:button size="sm" icon="trash" variant="ghost" class="text-red-500" wire:click="confirmDelete({{ $complaint->id }})" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="py-12 text-center text-zinc-400">
                        {{ __('No complaints found.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showFormModal" class="md:w-[560px]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    {{ $editingId ? __('Edit Complaint') : __('New Complaint') }}
                </flux:heading>
                <flux:text class="mt-1">
                    {{ $editingId ? __('Update the complaint details below.') : __('Fill in the details to submit a complaint.') }}
                </flux:text>
            </div>

            <form wire:submit="save" class="space-y-4">
                <flux:field>
                    <flux:label>{{ __('Title') }}</flux:label>
                    <flux:input wire:model="title" placeholder="{{ __('Enter complaint title') }}" />
                    <flux:error name="title" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Description') }}</flux:label>
                    <flux:textarea wire:model="description" rows="4" placeholder="{{ __('Describe the complaint...') }}" />
                    <flux:error name="description" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Category') }} <flux:badge size="sm">{{ __('Optional') }}</flux:badge></flux:label>
                    <flux:input wire:model="category" placeholder="{{ __('e.g. Technical, Billing, Service') }}" />
                    <flux:error name="category" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Status') }}</flux:label>
                    <flux:select wire:model="status">
                        <flux:select.option value="pending">{{ __('Pending') }}</flux:select.option>
                        <flux:select.option value="in_progress">{{ __('In Progress') }}</flux:select.option>
                        <flux:select.option value="resolved">{{ __('Resolved') }}</flux:select.option>
                        <flux:select.option value="closed">{{ __('Closed') }}</flux:select.option>
                    </flux:select>
                    <flux:error name="status" />
                </flux:field>

                <div class="flex justify-end gap-3 pt-2">
                    <flux:button type="button" variant="ghost" wire:click="$set('showFormModal', false)">
                        {{ __('Cancel') }}
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        {{ $editingId ? __('Update') : __('Submit') }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="showDeleteModal" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete Complaint') }}</flux:heading>
                <flux:text class="mt-2">
                    {{ __('Are you sure you want to delete this complaint? This action cannot be undone.') }}
                </flux:text>
            </div>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('showDeleteModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button variant="danger" wire:click="delete">
                    {{ __('Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>
