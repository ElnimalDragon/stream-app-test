<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card card-primary card-outline">
                <div class="card-header">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h3 class="card-title mb-0">Gestión de Webhooks</h3>
                        <button type="button" class="btn btn-primary" wire:click="openCreateModal">
                            <i class="bi bi-plus-lg me-1"></i>
                            Nuevo webhook
                        </button>
                    </div>
                </div>

                <div class="card-body border-bottom">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <label for="searchName" class="form-label">Nombre</label>
                            <input
                                id="searchName"
                                type="text"
                                class="form-control"
                                placeholder="Buscar por nombre"
                                wire:model.live.debounce.300ms="searchName"
                            >
                        </div>

                        <div class="col-12 col-md-3">
                            <label for="filterEvent" class="form-label">Tipo de evento</label>
                            <select id="filterEvent" class="form-select" wire:model.live="filterEvent">
                                <option value="">Todos</option>
                                @foreach ($this->eventOptions as $event)
                                    <option value="{{ $event->id }}">{{ $event->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-3">
                            <label for="filterCreatedAt" class="form-label">Fecha de creación</label>
                            <input id="filterCreatedAt" type="date" class="form-control" wire:model.live="filterCreatedAt">
                        </div>

                        <div class="col-12 col-md-2">
                            <button type="button" class="btn btn-outline-secondary w-100" wire:click="clearFilters">
                                Limpiar filtros
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>
                                    <button type="button" class="btn btn-link p-0 text-decoration-none" wire:click="sortBy('name')">
                                        Nombre
                                        @if ($sortColumn === 'name')
                                            <i class="bi {{ $sortDirection === 'asc' ? 'bi-sort-alpha-down' : 'bi-sort-alpha-up' }} ms-1"></i>
                                        @endif
                                    </button>
                                </th>
                                <th>
                                    <button type="button" class="btn btn-link p-0 text-decoration-none" wire:click="sortBy('event_name')">
                                        Tipo de evento
                                        @if ($sortColumn === 'event_name')
                                            <i class="bi {{ $sortDirection === 'asc' ? 'bi-sort-alpha-down' : 'bi-sort-alpha-up' }} ms-1"></i>
                                        @endif
                                    </button>
                                </th>
                                <th>URL de destino</th>
                                <th>
                                    <button type="button" class="btn btn-link p-0 text-decoration-none" wire:click="sortBy('created_at')">
                                        Fecha de creación
                                        @if ($sortColumn === 'created_at')
                                            <i class="bi {{ $sortDirection === 'asc' ? 'bi-sort-down' : 'bi-sort-up' }} ms-1"></i>
                                        @endif
                                    </button>
                                </th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($webhooks as $webhook)
                                <tr wire:key="webhook-{{ $webhook->id }}">
                                    <td class="fw-semibold">{{ $webhook->name }}</td>
                                    <td>
                                        <span class="badge text-bg-info">{{ $webhook->event?->name ?? 'Sin evento' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ $webhook->destination_url }}" target="_blank" rel="noopener" class="text-break">
                                            ***********
                                        </a>
                                    </td>
                                    <td>{{ $webhook->created_at?->format('Y-m-d H:i') }}</td>
                                    <td class="text-end">
                                        <div class="btn-group" role="group" aria-label="Acciones webhook">
                                            <a href="{{ route('webhook.message', ['webhook' => $webhook->id]) }}" class="btn btn-success btn-sm mx-2">
                                                <i class="bi bi-send me-1"></i>
                                                Enviar
                                            </a>
                                            <button type="button" class="btn btn-primary btn-sm" wire:click="openEditModal({{ $webhook->id }})">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Editar
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" wire:click="confirmDelete({{ $webhook->id }})">
                                                <i class="bi bi-trash me-1"></i>
                                                Eliminar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No hay webhooks para mostrar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-center">
                    {{ $webhooks->links() }}
                </div>
            </div>
        </div>
    </div>

    @if ($showFormModal)
        <div class="modal fade show d-block" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form wire:submit="saveWebhook">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $editingWebhookId === null ? 'Crear webhook' : 'Editar webhook' }}</h5>
                            <button type="button" class="btn-close" aria-label="Close" wire:click="closeFormModal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <label for="webhookName" class="form-label">Nombre</label>
                                    <input
                                        id="webhookName"
                                        type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Webhook de notificaciones"
                                        wire:model="name"
                                    >
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="webhookEvent" class="form-label">Tipo de evento</label>
                                    <select id="webhookEvent" class="form-select @error('webhookEventId') is-invalid @enderror" wire:model="webhookEventId">
                                        <option value="">Selecciona un evento</option>
                                        @foreach ($this->eventOptions as $event)
                                            <option value="{{ $event->id }}">{{ $event->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('webhookEventId')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="destinationUrl" class="form-label">URL de destino</label>
                                    <input
                                        id="destinationUrl"
                                        type="url"
                                        class="form-control @error('destinationUrl') is-invalid @enderror"
                                        placeholder="https://example.com/webhook"
                                        wire:model="destinationUrl"
                                    >
                                    @error('destinationUrl')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" wire:click="closeFormModal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                {{ $editingWebhookId === null ? 'Crear webhook' : 'Guardar cambios' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    @if ($showDeleteModal)
        <div class="modal fade show d-block" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmar eliminación</h5>
                        <button type="button" class="btn-close" aria-label="Close" wire:click="closeDeleteModal"></button>
                    </div>

                    <div class="modal-body">
                        <p class="mb-0">¿Seguro que deseas eliminar este webhook? Esta acción no se puede deshacer.</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" wire:click="closeDeleteModal">Cancelar</button>
                        <button type="button" class="btn btn-danger" wire:click="deleteWebhook">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif
</div>
