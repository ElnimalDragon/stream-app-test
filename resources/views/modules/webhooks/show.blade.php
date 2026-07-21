<x-app-template>
    @php
        $initialPayload = [
            'content' => old('content', $defaultPayload['content']),
            'username' => old('username', $defaultPayload['username']),
            'avatar_url' => old('avatar_url', $defaultPayload['avatar_url']),
            'embeds' => old('embeds', $defaultPayload['embeds']),
        ];
    @endphp

    <div class="container-fluid px-3 px-lg-4 py-4 overflow-hidden" style="overflow-x: hidden;">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los datos del formulario.</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted small mb-1">Webhook message composer</p>
                <h1 class="h3 mb-1">Enviar mensaje al webhook</h1>
                <div class="text-muted text-break">{{ $webhook->name }} · ID {{ $webhook->id }}</div>
            </div>

            <a href="{{ route('webhook') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Volver a webhooks
            </a>
        </div>

        <div class="row g-4 align-items-stretch overflow-hidden">
            <div class="col-12 col-xl-7" style="min-width: 0;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-body-tertiary border-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0">Formulario</h2>
                            <small class="text-muted">Completa los datos del mensaje antes de enviarlo.</small>
                        </div>
                        <span class="badge text-bg-primary">{{ $maxEmbeds }} embeds max.</span>
                    </div>

                    <div class="card-body">
                        <form id="webhook-message-form" method="POST" action="{{ route('webhook.message.send', ['webhook' => $webhook->id]) }}" class="row g-3">
                            @csrf

                            <div class="col-12">
                                <label for="content" class="form-label">Contenido</label>
                                <textarea
                                    id="content"
                                    name="content"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Escribe el contenido principal del mensaje"
                                >{{ $initialPayload['content'] }}</textarea>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="username" class="form-label">Nombre visible</label>
                                <input
                                    id="username"
                                    name="username"
                                    type="text"
                                    class="form-control"
                                    placeholder="Webhook Bot"
                                    value="{{ $initialPayload['username'] }}"
                                >
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="avatar_url" class="form-label">Avatar URL</label>
                                <input
                                    id="avatar_url"
                                    name="avatar_url"
                                    type="url"
                                    class="form-control"
                                    placeholder="https://example.com/avatar.png"
                                    value="{{ $initialPayload['avatar_url'] }}"
                                >
                            </div>

                            <div class="col-12">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                    <div>
                                        <h3 class="h5 mb-1">Embeds</h3>
                                        <p class="text-muted small mb-0">Agrega hasta {{ $maxEmbeds }} embeds por mensaje. Cada cambio actualiza la vista previa.</p>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary" data-add-embed>
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Agregar embed
                                    </button>
                                </div>

                                <div class="alert alert-danger d-none mb-3" role="alert" data-embed-feedback></div>
                                <div class="d-grid gap-3" data-embeds-container></div>
                                <div class="rounded-4 border border-dashed border-secondary-subtle bg-body-tertiary p-4 text-center text-muted small" data-empty-embeds>
                                    No hay embeds configurados. Usa el botón "Agregar embed" para crear uno.
                                </div>
                            </div>

                            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i>
                                    Enviar mensaje
                                </button>
                                <button type="button" class="btn btn-outline-warning" data-reset-form>
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reiniciar formulario
                                </button>
                                <a href="{{ route('webhook') }}" class="btn btn-outline-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5" style="min-width: 0;">
                <div class="card border-0 shadow-sm h-100 bg-dark text-light overflow-hidden">
                    <div class="card-header border-secondary bg-transparent d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h2 class="h5 mb-0 text-light">Vista previa</h2>
                            <small class="text-secondary">Render en tiempo real del mensaje y del JSON final.</small>
                        </div>
                        <span class="badge text-bg-secondary">Discord style</span>
                    </div>

                    <div class="card-body d-flex flex-column gap-3 overflow-hidden" style="min-width: 0;">
                        <div class="rounded-4 border border-secondary bg-body text-body p-3 overflow-hidden" style="min-width: 0;">
                            <div class="d-flex align-items-start gap-3 text-break" data-discord-preview></div>
                        </div>

                        <div class="rounded-4 border border-secondary bg-black bg-opacity-25 p-3 flex-grow-1 overflow-hidden" style="min-width: 0;">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <h3 class="h6 text-light mb-0">Payload JSON</h3>
                                <span class="badge text-bg-dark border border-secondary">POST body</span>
                            </div>
                            <pre class="mb-0 text-light small text-break" data-json-preview style="white-space: pre-wrap; max-height: 100%; overflow: auto;"></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script id="webhook-message-config" type="application/json">@json([
        'maxEmbeds' => $maxEmbeds,
        'initialPayload' => $initialPayload,
    ])</script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const configElement = document.getElementById('webhook-message-config');
            const config = JSON.parse(configElement?.textContent ?? '{}');
            const maxEmbeds = Number.parseInt(String(config.maxEmbeds ?? 0), 10);
            const initialPayload = config.initialPayload ?? {};
            const defaultColorPickerValue = '#5865f2';

            const form = document.getElementById('webhook-message-form');
            const previewContainer = document.querySelector('[data-discord-preview]');
            const jsonPreview = document.querySelector('[data-json-preview]');
            const embedsContainer = document.querySelector('[data-embeds-container]');
            const emptyEmbedsState = document.querySelector('[data-empty-embeds]');
            const embedFeedback = document.querySelector('[data-embed-feedback]');
            const addEmbedButton = document.querySelector('[data-add-embed]');
            const resetButton = document.querySelector('[data-reset-form]');

            const escapeHtml = (value) => String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            const normalizeColor = (value) => {
                const normalized = String(value ?? '').replace(/^#/, '').trim();

                if (normalized === '') {
                    return null;
                }

                if (/^\d+$/.test(normalized)) {
                    return Number.parseInt(normalized, 10);
                }

                if (/^[0-9a-fA-F]{6}$/.test(normalized)) {
                    return Number.parseInt(normalized, 16);
                }

                return null;
            };

            const normalizeColorInputValue = (value) => {
                const normalized = normalizeColor(value);

                if (normalized === null) {
                    return '';
                }

                return `#${normalized.toString(16).padStart(6, '0')}`;
            };

            const createEmptyEmbed = () => ({
                title: '',
                description: '',
                url: '',
                color: '',
                author: {
                    name: '',
                    url: '',
                    icon_url: '',
                },
                footer: {
                    text: '',
                },
            });

            const normalizeEmbedState = (embed = {}) => ({
                title: embed.title ?? '',
                description: embed.description ?? '',
                url: embed.url ?? '',
                color: normalizeColorInputValue(embed.color),
                author: {
                    name: embed.author?.name ?? '',
                    url: embed.author?.url ?? '',
                    icon_url: embed.author?.icon_url ?? '',
                },
                footer: {
                    text: embed.footer?.text ?? '',
                },
            });

            let embedsState = Array.isArray(initialPayload.embeds)
                ? initialPayload.embeds.map((embed) => normalizeEmbedState(embed))
                : [];

            const setEmbedFeedback = (message = '') => {
                if (message === '') {
                    embedFeedback.textContent = '';
                    embedFeedback.classList.add('d-none');

                    return;
                }

                embedFeedback.textContent = message;
                embedFeedback.classList.remove('d-none');
            };

            const collectEmbedsFromDom = () => Array.from(embedsContainer.querySelectorAll('[data-embed-card]')).map((card) => ({
                title: card.querySelector('[data-field="title"]')?.value ?? '',
                description: card.querySelector('[data-field="description"]')?.value ?? '',
                url: card.querySelector('[data-field="url"]')?.value ?? '',
                color: card.querySelector('[data-color-value]')?.value ?? '',
                author: {
                    name: card.querySelector('[data-field="author.name"]')?.value ?? '',
                    url: card.querySelector('[data-field="author.url"]')?.value ?? '',
                    icon_url: card.querySelector('[data-field="author.icon_url"]')?.value ?? '',
                },
                footer: {
                    text: card.querySelector('[data-field="footer.text"]')?.value ?? '',
                },
            }));

            const syncEmbedsState = () => {
                embedsState = collectEmbedsFromDom();
            };

            const renderEmbeds = () => {
                embedsContainer.innerHTML = embedsState.map((embed, index) => {
                    const colorValue = embed.color || '';
                    const pickerValue = colorValue || defaultColorPickerValue;

                    return `
                        <div class="border rounded-4 p-3 bg-body-tertiary" data-embed-card data-index="${index}">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div>
                                    <h3 class="h6 mb-1">Embed ${index + 1}</h3>
                                    <p class="text-muted small mb-0">Configura el contenido visual que se enviará al webhook.</p>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-remove-embed="${index}">
                                    <i class="bi bi-trash me-1"></i>
                                    Eliminar
                                </button>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-8">
                                    <label for="embed_${index}_title" class="form-label">Título</label>
                                    <input
                                        id="embed_${index}_title"
                                        name="embeds[${index}][title]"
                                        type="text"
                                        class="form-control"
                                        placeholder="Título del embed"
                                        value="${escapeHtml(embed.title)}"
                                        data-field="title"
                                    >
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="embed_${index}_color_picker" class="form-label">Color</label>
                                    <input
                                        id="embed_${index}_color_picker"
                                        type="color"
                                        class="form-control form-control-color w-100"
                                        value="${escapeHtml(pickerValue)}"
                                        data-color-picker
                                    >
                                    <input
                                        type="hidden"
                                        name="embeds[${index}][color]"
                                        value="${escapeHtml(colorValue)}"
                                        data-color-value
                                    >
                                </div>

                                <div class="col-12">
                                    <label for="embed_${index}_description" class="form-label">Descripción</label>
                                    <textarea
                                        id="embed_${index}_description"
                                        name="embeds[${index}][description]"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Descripción del embed"
                                        data-field="description"
                                    >${escapeHtml(embed.description)}</textarea>
                                </div>

                                <div class="col-12">
                                    <label for="embed_${index}_url" class="form-label">URL del embed</label>
                                    <input
                                        id="embed_${index}_url"
                                        name="embeds[${index}][url]"
                                        type="url"
                                        class="form-control"
                                        placeholder="https://example.com"
                                        value="${escapeHtml(embed.url)}"
                                        data-field="url"
                                    >
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="embed_${index}_author_name" class="form-label">Autor</label>
                                    <input
                                        id="embed_${index}_author_name"
                                        name="embeds[${index}][author][name]"
                                        type="text"
                                        class="form-control"
                                        placeholder="Nombre del autor"
                                        value="${escapeHtml(embed.author.name)}"
                                        data-field="author.name"
                                    >
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="embed_${index}_author_url" class="form-label">Autor URL</label>
                                    <input
                                        id="embed_${index}_author_url"
                                        name="embeds[${index}][author][url]"
                                        type="url"
                                        class="form-control"
                                        placeholder="https://example.com/author"
                                        value="${escapeHtml(embed.author.url)}"
                                        data-field="author.url"
                                    >
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="embed_${index}_author_icon_url" class="form-label">Autor icono</label>
                                    <input
                                        id="embed_${index}_author_icon_url"
                                        name="embeds[${index}][author][icon_url]"
                                        type="url"
                                        class="form-control"
                                        placeholder="https://example.com/icon.png"
                                        value="${escapeHtml(embed.author.icon_url)}"
                                        data-field="author.icon_url"
                                    >
                                </div>

                                <div class="col-12">
                                    <label for="embed_${index}_footer_text" class="form-label">Footer</label>
                                    <input
                                        id="embed_${index}_footer_text"
                                        name="embeds[${index}][footer][text]"
                                        type="text"
                                        class="form-control"
                                        placeholder="Texto del footer"
                                        value="${escapeHtml(embed.footer.text)}"
                                        data-field="footer.text"
                                    >
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');

                emptyEmbedsState.classList.toggle('d-none', embedsState.length > 0);
                addEmbedButton.disabled = embedsState.length >= maxEmbeds;
            };

            const trimValue = (selector) => form.querySelector(selector)?.value.trim() ?? '';

            const buildEmbedFromCard = (card) => {
                const title = card.querySelector('[data-field="title"]')?.value.trim() ?? '';
                const description = card.querySelector('[data-field="description"]')?.value.trim() ?? '';
                const url = card.querySelector('[data-field="url"]')?.value.trim() ?? '';
                const colorValue = card.querySelector('[data-color-value]')?.value ?? '';
                const color = normalizeColor(colorValue);
                const authorName = card.querySelector('[data-field="author.name"]')?.value.trim() ?? '';
                const authorUrl = card.querySelector('[data-field="author.url"]')?.value.trim() ?? '';
                const authorIconUrl = card.querySelector('[data-field="author.icon_url"]')?.value.trim() ?? '';
                const footerText = card.querySelector('[data-field="footer.text"]')?.value.trim() ?? '';

                if (![title, description, url, color, authorName, authorUrl, authorIconUrl, footerText].some((value) => value !== '' && value !== null)) {
                    return null;
                }

                const embed = {};

                if (title !== '') {
                    embed.title = title;
                }

                if (description !== '') {
                    embed.description = description;
                }

                if (url !== '') {
                    embed.url = url;
                }

                if (color !== null) {
                    embed.color = color;
                }

                const author = {};

                if (authorName !== '') {
                    author.name = authorName;
                }

                if (authorUrl !== '') {
                    author.url = authorUrl;
                }

                if (authorIconUrl !== '') {
                    author.icon_url = authorIconUrl;
                }

                if (Object.keys(author).length > 0) {
                    embed.author = author;
                }

                if (footerText !== '') {
                    embed.footer = { text: footerText };
                }

                return embed;
            };

            const buildPayload = () => ({
                content: trimValue('#content'),
                username: trimValue('#username'),
                avatar_url: trimValue('#avatar_url'),
                embeds: Array.from(embedsContainer.querySelectorAll('[data-embed-card]'))
                    .map((card) => buildEmbedFromCard(card))
                    .filter(Boolean),
                attachments: [],
            });

            const renderEmbedPreview = (embed) => {
                const borderColor = typeof embed.color === 'number'
                    ? `#${embed.color.toString(16).padStart(6, '0')}`
                    : '#6c757d';
                const authorLabel = embed.author?.name ? escapeHtml(embed.author.name) : '';
                const authorUrl = embed.author?.url ? escapeHtml(embed.author.url) : '';
                const footerText = embed.footer?.text ? escapeHtml(embed.footer.text) : '';
                const title = embed.title ? escapeHtml(embed.title) : '';
                const description = embed.description ? escapeHtml(embed.description).replaceAll('\n', '<br>') : '';

                return `
                    <div class="d-flex gap-3 rounded-3 p-3 bg-body-tertiary border-start border-5 text-body" style="border-left-color: ${borderColor} !important; min-width: 0;">
                        <div class="flex-grow-1" style="min-width: 0;">
                            ${authorLabel ? `<div class="small text-muted mb-2">${authorUrl ? `<a href="${authorUrl}" target="_blank" rel="noopener" class="text-decoration-none">${authorLabel}</a>` : authorLabel}</div>` : ''}
                            ${title ? `<div class="fw-semibold mb-2 text-break">${title}</div>` : ''}
                            ${description ? `<div class="small text-break">${description}</div>` : '<div class="small text-muted fst-italic">Embed vacío</div>'}
                            ${footerText ? `<div class="small text-muted mt-3 pt-2 border-top">${footerText}</div>` : ''}
                        </div>
                    </div>
                `;
            };

            const renderAvatar = (payload) => {
                if (payload.avatar_url !== '') {
                    return `<img src="${escapeHtml(payload.avatar_url)}" alt="Avatar" class="rounded-circle flex-shrink-0" style="width: 40px; height: 40px; object-fit: cover;">`;
                }

                const initial = payload.username.charAt(0).toUpperCase() || 'W';

                return `<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">${escapeHtml(initial)}</div>`;
            };

            const renderPreview = () => {
                const payload = buildPayload();
                const content = payload.content !== ''
                    ? escapeHtml(payload.content).replaceAll('\n', '<br>')
                    : '<span class="text-muted fst-italic">Escribe contenido para ver una vista previa estilo Discord.</span>';
                const username = payload.username !== '' ? escapeHtml(payload.username) : 'Webhook';
                const embedsMarkup = payload.embeds.length > 0
                    ? payload.embeds.map((embed) => renderEmbedPreview(embed)).join('<div class="mt-3"></div>')
                    : '<div class="small text-muted fst-italic mt-3">Añade un embed para ver su renderizado.</div>';

                previewContainer.innerHTML = `
                    ${renderAvatar(payload)}
                    <div class="flex-grow-1" style="min-width: 0;">
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            <span class="fw-semibold text-dark text-break">${username}</span>
                            <span class="badge text-bg-secondary">Webhook</span>
                        </div>
                        <div class="text-body text-break">${content}</div>
                        <div class="mt-3 d-flex flex-column gap-3">${embedsMarkup}</div>
                    </div>
                `;

                jsonPreview.textContent = JSON.stringify(payload, null, 2);
            };

            addEmbedButton.addEventListener('click', () => {
                syncEmbedsState();

                if (embedsState.length >= maxEmbeds) {
                    setEmbedFeedback(`No se pueden agregar más de ${maxEmbeds} embeds.`);

                    return;
                }

                embedsState.push(createEmptyEmbed());
                setEmbedFeedback();
                renderEmbeds();
                renderPreview();
            });

            embedsContainer.addEventListener('click', (event) => {
                const removeButton = event.target.closest('[data-remove-embed]');

                if (!removeButton) {
                    return;
                }

                syncEmbedsState();
                embedsState.splice(Number.parseInt(removeButton.dataset.removeEmbed, 10), 1);
                setEmbedFeedback();
                renderEmbeds();
                renderPreview();
            });

            embedsContainer.addEventListener('input', (event) => {
                const picker = event.target.closest('[data-color-picker]');

                if (picker) {
                    const card = picker.closest('[data-embed-card]');
                    const hiddenColorInput = card?.querySelector('[data-color-value]');

                    if (hiddenColorInput) {
                        hiddenColorInput.value = picker.value;
                    }
                }

                setEmbedFeedback();
                renderPreview();
            });

            embedsContainer.addEventListener('change', (event) => {
                const picker = event.target.closest('[data-color-picker]');

                if (!picker) {
                    renderPreview();

                    return;
                }

                const card = picker.closest('[data-embed-card]');
                const hiddenColorInput = card?.querySelector('[data-color-value]');

                if (hiddenColorInput) {
                    hiddenColorInput.value = picker.value;
                }

                setEmbedFeedback();
                renderPreview();
            });

            form.addEventListener('input', (event) => {
                if (event.target.closest('[data-embeds-container]')) {
                    return;
                }

                renderPreview();
            });

            form.addEventListener('change', (event) => {
                if (event.target.closest('[data-embeds-container]')) {
                    return;
                }

                renderPreview();
            });

            resetButton.addEventListener('click', () => {
                form.reset();
                form.querySelector('#content').value = '';
                form.querySelector('#username').value = '';
                form.querySelector('#avatar_url').value = '';
                embedsState = [];
                setEmbedFeedback();
                renderEmbeds();
                renderPreview();
            });

            renderEmbeds();
            renderPreview();
        });
    </script>
</x-app-template>