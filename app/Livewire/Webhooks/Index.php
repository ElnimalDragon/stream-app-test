<?php

namespace App\Livewire\Webhooks;

use App\Models\Webhook;
use App\Models\WebhookEvent;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $name = '';

    public string $destinationUrl = '';

    public string $webhookEventId = '';

    public ?int $editingWebhookId = null;

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    public ?int $webhookToDeleteId = null;

    public string $searchName = '';

    public string $filterEvent = '';

    public string $filterCreatedAt = '';

    public string $sortColumn = 'created_at';

    public string $sortDirection = 'desc';

    /**
     * @var array<int, string>
     */
    protected array $allowedSortColumns = ['name', 'event_name', 'created_at'];

    public function render(): View
    {
        return view('livewire.webhooks.index', [
            'webhooks' => $this->webhooks,
        ]);
    }

    public function updatingSearchName(): void
    {
        $this->resetPage();
    }

    public function updatingFilterEvent(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCreatedAt(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showFormModal = true;
    }

    public function openEditModal(int $webhookId): void
    {
        $webhook = $this->findOwnedWebhook($webhookId);

        $this->editingWebhookId = $webhook->id;
        $this->name = $webhook->name;
        $this->destinationUrl = $webhook->destination_url;
        $this->webhookEventId = (string) $webhook->webhook_event_id;
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetValidation();
        $this->resetForm();
    }

    public function saveWebhook(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'destinationUrl' => ['required', 'url', 'max:2048'],
            'webhookEventId' => ['required', 'integer', 'exists:webhook_events,id'],
        ]);

        $attributes = [
            'name' => $validated['name'],
            'destination_url' => $validated['destinationUrl'],
            'webhook_event_id' => (int) $validated['webhookEventId'],
        ];

        if ($this->editingWebhookId === null) {
            Webhook::query()->create([
                ...$attributes,
                'user_id' => (int) Auth::id(),
            ]);

            session()->flash('status', 'Webhook creado correctamente.');
        } else {
            $webhook = $this->findOwnedWebhook($this->editingWebhookId);
            $webhook->update($attributes);

            session()->flash('status', 'Webhook actualizado correctamente.');
        }

        $this->closeFormModal();
        $this->resetPage();
    }

    public function confirmDelete(int $webhookId): void
    {
        $this->webhookToDeleteId = $webhookId;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->webhookToDeleteId = null;
    }

    public function deleteWebhook(): void
    {
        if ($this->webhookToDeleteId === null) {
            return;
        }

        $webhook = $this->findOwnedWebhook($this->webhookToDeleteId);
        $webhook->delete();

        $this->closeDeleteModal();
        $this->resetPage();

        session()->flash('status', 'Webhook eliminado correctamente.');
    }

    public function clearFilters(): void
    {
        $this->searchName = '';
        $this->filterEvent = '';
        $this->filterCreatedAt = '';
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, $this->allowedSortColumns, true)) {
            return;
        }

        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortColumn = $column;
        $this->sortDirection = 'asc';
    }

    #[Computed]
    public function eventOptions(): Collection
    {
        return WebhookEvent::query()
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    #[Computed]
    public function webhooks(): LengthAwarePaginator
    {
        $query = Webhook::query()
            ->where('webhooks.user_id', (int) Auth::id())
            ->with('event')
            ->when($this->searchName !== '', function (Builder $builder): void {
                $builder->where('webhooks.name', 'like', '%'.$this->searchName.'%');
            })
            ->when($this->filterEvent !== '', function (Builder $builder): void {
                $builder->where('webhooks.webhook_event_id', (int) $this->filterEvent);
            })
            ->when($this->filterCreatedAt !== '', function (Builder $builder): void {
                $builder->whereDate('webhooks.created_at', $this->filterCreatedAt);
            });

        if ($this->sortColumn === 'event_name') {
            $query
                ->leftJoin('webhook_events', 'webhook_events.id', '=', 'webhooks.webhook_event_id')
                ->orderBy('webhook_events.name', $this->sortDirection)
                ->select('webhooks.*');
        } else {
            $query->orderBy('webhooks.'.$this->sortColumn, $this->sortDirection);
        }

        return $query->paginate(10);
    }

    private function resetForm(): void
    {
        $this->editingWebhookId = null;
        $this->name = '';
        $this->destinationUrl = '';
        $this->webhookEventId = '';
    }

    private function findOwnedWebhook(int $webhookId): Webhook
    {
        return Webhook::query()
            ->where('user_id', (int) Auth::id())
            ->findOrFail($webhookId);
    }
}
