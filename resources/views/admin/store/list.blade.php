@extends('admin.layouts.master')

@section('title', 'Stores | Radio 2 PI R Admin')
@section('page_title', 'Stores')
@section('breadcrumbs')
    <li class="breadcrumb-item text-muted"><a href="{{ route('admin.home') }}" class="text-muted text-hover-primary">Dashboard</a></li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-400 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-dark">Stores</li>
@endsection

@php
    $baseStoreUrl = config('app.env') === 'server' ? 'https://live.radio2pir.com' : url('/');
    $baseStoreUrl = rtrim($baseStoreUrl, '/');
@endphp

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        @include('admin.layouts.flash_message')

        <div class="card card-flush shadow-sm mb-6">
            <div class="card-header py-5 gap-4 flex-wrap">
                <div class="card-title d-flex align-items-center gap-3 flex-wrap">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y ms-4 text-muted"></i>
                        <input type="text" id="store_search_input" class="form-control form-control-solid ps-11 w-250px" placeholder="Search by name or slug...">
                    </div>
                    <select id="store_radio_filter" class="form-select form-select-solid w-180px">
                        <option value="all">All Stores ({{ $stores->count() }})</option>
                        <option value="enabled">Second Link Enabled</option>
                        <option value="disabled">Second Link Disabled</option>
                    </select>
                </div>

                <div class="card-toolbar d-flex align-items-center gap-3">
                    <div class="btn-group" role="group" aria-label="View Mode">
                        <button type="button" id="view_cards_btn" class="btn btn-sm btn-light-primary active" title="Card View">
                            <i class="bi bi-grid-3x3-gap-fill me-1"></i> Cards
                        </button>
                        <button type="button" id="view_table_btn" class="btn btn-sm btn-light" title="Table View">
                            <i class="bi bi-table me-1"></i> Table
                        </button>
                    </div>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.store.add') }}">
                        <i class="bi bi-plus-lg me-1"></i> Create Store
                    </a>
                </div>
            </div>
        </div>

        @if($stores->isEmpty())
            <div class="card card-flush shadow-sm">
                <div class="card-body text-center py-15">
                    <i class="bi bi-shop fs-3x text-muted mb-4 d-block"></i>
                    <h3 class="fw-bold mb-2">No Stores Created Yet</h3>
                    <p class="text-muted mb-6">Create your first store to automatically generate its slug URL, QR code, and storefront folder.</p>
                    <a href="{{ route('admin.store.add') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i> Create First Store
                    </a>
                </div>
            </div>
        @else
            <!-- Card Grid View -->
            <div id="stores_card_view" class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-6">
                @foreach($stores as $index => $store)
                    @php
                        $i = $index + 1;
                        $storePublicUrl = $baseStoreUrl . '/' . $store->store_slug;
                    @endphp
                    <div class="col store-item" data-name="{{ strtolower($store->store_name) }}" data-slug="{{ strtolower($store->store_slug) }}" data-radio="{{ $store->is_radio_enabled ? 'enabled' : 'disabled' }}">
                        <div class="card card-flush h-100 shadow-sm border hover-elevate-up">
                            <div class="card-body d-flex flex-column justify-content-between p-6">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
                                        <div class="d-flex align-items-center gap-3 min-w-0">
                                            <div class="symbol symbol-50px border rounded p-1 bg-light flex-shrink-0">
                                                <img src="{{ $store->logo_with_url }}" alt="{{ $store->store_name }}" style="object-fit: contain;">
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="fw-bold text-dark mb-1 text-truncate">{{ $store->store_name }}</h4>
                                                <span class="badge badge-light-primary fs-8">/{{ $store->store_slug }}</span>
                                            </div>
                                        </div>
                                        @if($store->is_radio_enabled)
                                            <span class="badge badge-light-success flex-shrink-0">2nd Link ON</span>
                                        @else
                                            <span class="badge badge-light-secondary flex-shrink-0">2nd Link OFF</span>
                                        @endif
                                    </div>

                                    <div class="bg-light rounded p-3 mb-4 d-flex align-items-center justify-content-between gap-2">
                                        <a href="{{ $storePublicUrl }}" target="_blank" class="text-primary fw-semibold fs-7 text-truncate" title="{{ $storePublicUrl }}">
                                            {{ $storePublicUrl }}
                                        </a>
                                        <button type="button" class="btn btn-icon btn-sm btn-light-primary copy-url-btn flex-shrink-0" data-url="{{ $storePublicUrl }}" title="Copy Store URL">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between bg-light-subtle border rounded p-3 mb-4">
                                        <div class="d-flex gap-4">
                                            <div>
                                                <div class="text-muted fs-8">Visits</div>
                                                <div class="fw-bold fs-5">{{ number_format((int) $store->visited) }}</div>
                                            </div>
                                            <div>
                                                <div class="text-muted fs-8">QR Scans</div>
                                                <div class="fw-bold fs-5 text-primary">{{ number_format((int) $store->qr_visited) }}</div>
                                            </div>
                                            <div>
                                                <div class="text-muted fs-8">Banners</div>
                                                <div class="fw-bold fs-5">{{ $store->active_banners_count ?? 0 }}</div>
                                            </div>
                                        </div>
                                        <div id="qrcode_card_{{ $i }}" class="store-qr-box bg-white p-1 rounded border" data-url="{{ $storePublicUrl }}"></div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                                    <button type="button" class="btn btn-light-info btn-sm flex-grow-1" onclick="downloadQR('card_{{ $i }}', '{{ $store->store_slug }}')">
                                        <i class="bi bi-qr-code me-1"></i> QR
                                    </button>
                                    <a class="btn btn-light-primary btn-sm flex-grow-1" href="{{ route('admin.banner', ['store_id' => $store->id]) }}">
                                        <i class="bi bi-images me-1"></i> Banners
                                    </a>
                                    <a class="btn btn-light-warning btn-sm flex-grow-1" href="{{ route('admin.store.edit', $store->id) }}">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-light-danger btn-sm delete-store-btn" data-bs-toggle="modal" data-bs-target="#deleteStoreModal" data-store-name="{{ $store->store_name }}" data-delete-url="{{ route('admin.store.delete', $store->id) }}" title="Delete Store">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Table View -->
            <div id="stores_table_view" class="card card-flush shadow-sm d-none">
                <div class="card-body pt-6">
                    <div class="table-responsive">
                        <table class="table table-row-dashed align-middle gs-0 gy-4 my-0">
                            <thead>
                                <tr class="fs-7 fw-bold text-gray-500 text-uppercase border-bottom">
                                    <th>#</th>
                                    <th>Store</th>
                                    <th>Generated URL</th>
                                    <th>Links</th>
                                    <th>Traffic</th>
                                    <th>QR</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stores as $index => $store)
                                    @php
                                        $i = $index + 1;
                                        $storePublicUrl = $baseStoreUrl . '/' . $store->store_slug;
                                    @endphp
                                    <tr class="store-item" data-name="{{ strtolower($store->store_name) }}" data-slug="{{ strtolower($store->store_slug) }}" data-radio="{{ $store->is_radio_enabled ? 'enabled' : 'disabled' }}">
                                        <td class="fw-semibold text-muted">{{ $i }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="symbol symbol-45px border rounded p-1 bg-light">
                                                    <img src="{{ $store->logo_with_url }}" alt="{{ $store->store_name }}" style="object-fit: contain;">
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $store->store_name }}</div>
                                                    <span class="text-muted fs-8">/{{ $store->store_slug }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ $storePublicUrl }}" target="_blank" class="text-primary fw-semibold fs-7">{{ $storePublicUrl }}</a>
                                                <button type="button" class="btn btn-icon btn-xs btn-light-primary copy-url-btn" data-url="{{ $storePublicUrl }}" title="Copy URL">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <a target="_blank" href="{{ $store->music_url }}" class="badge badge-light-primary me-1">1st Link</a>
                                            @if($store->is_radio_enabled)
                                                <span class="badge badge-light-success">2nd Link ON</span>
                                            @else
                                                <span class="badge badge-light-secondary">2nd Link OFF</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fs-7">Visits: <strong>{{ number_format((int) $store->visited) }}</strong></div>
                                            <div class="fs-8 text-muted">QR Scans: <strong>{{ number_format((int) $store->qr_visited) }}</strong></div>
                                        </td>
                                        <td>
                                            <div id="qrcode_table_{{ $i }}" class="store-qr-box" data-url="{{ $storePublicUrl }}"></div>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-light-info btn-sm" onclick="downloadQR('table_{{ $i }}', '{{ $store->store_slug }}')" title="Download QR">
                                                    <i class="bi bi-qr-code"></i>
                                                </button>
                                                <a class="btn btn-light-primary btn-sm" href="{{ route('admin.banner', ['store_id' => $store->id]) }}" title="Manage Banners">
                                                    <i class="bi bi-images"></i>
                                                </a>
                                                <a class="btn btn-light-warning btn-sm" href="{{ route('admin.store.edit', $store->id) }}" title="Edit Store">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button type="button" class="btn btn-light-danger btn-sm delete-store-btn" data-bs-toggle="modal" data-bs-target="#deleteStoreModal" data-store-name="{{ $store->store_name }}" data-delete-url="{{ route('admin.store.delete', $store->id) }}" title="Delete Store">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="no_store_matches" class="card card-flush shadow-sm d-none mt-4">
                <div class="card-body text-center py-10 text-muted">
                    No stores match your current search or filter.
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteStoreModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Store Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="delete_store_name">this store</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirm_delete_store_link" class="btn btn-danger">Delete Store</a>
            </div>
        </div>
    </div>
</div>

<a id="qrdl" hidden>Download</a>
@endsection

@section('footer_script')
<script src="{{ asset('js/qrcode.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.store-qr-box').forEach(function (el) {
        const url = el.getAttribute('data-url');
        if (url && typeof QRCode !== 'undefined') {
            new QRCode(el.id, {
                text: `${url}?qrscan=true`,
                width: 64,
                height: 64
            });
        }
    });

    const cardView = document.getElementById('stores_card_view');
    const tableView = document.getElementById('stores_table_view');
    const cardBtn = document.getElementById('view_cards_btn');
    const tableBtn = document.getElementById('view_table_btn');

    function setView(mode) {
        if (!cardView || !tableView) return;
        const isCard = mode === 'cards';
        cardView.classList.toggle('d-none', !isCard);
        tableView.classList.toggle('d-none', isCard);
        cardBtn.classList.toggle('btn-light-primary', isCard);
        cardBtn.classList.toggle('active', isCard);
        cardBtn.classList.toggle('btn-light', !isCard);
        tableBtn.classList.toggle('btn-light-primary', !isCard);
        tableBtn.classList.toggle('active', !isCard);
        tableBtn.classList.toggle('btn-light', isCard);
        localStorage.setItem('store_list_view', mode);
    }

    if (cardBtn && tableBtn) {
        cardBtn.addEventListener('click', () => setView('cards'));
        tableBtn.addEventListener('click', () => setView('table'));
        setView(localStorage.getItem('store_list_view') || 'cards');
    }

    const searchInput = document.getElementById('store_search_input');
    const radioFilter = document.getElementById('store_radio_filter');
    const noMatches = document.getElementById('no_store_matches');

    function filterStores() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const radio = radioFilter ? radioFilter.value : 'all';
        let visibleCards = 0;

        document.querySelectorAll('.store-item').forEach(function (item) {
            const name = item.getAttribute('data-name') || '';
            const slug = item.getAttribute('data-slug') || '';
            const r = item.getAttribute('data-radio') || '';
            const matchesText = !q || name.includes(q) || slug.includes(q);
            const matchesRadio = radio === 'all' || r === radio;
            const visible = matchesText && matchesRadio;
            item.classList.toggle('d-none', !visible);
            if (visible && item.closest('#stores_card_view')) {
                visibleCards++;
            }
        });

        if (noMatches) {
            noMatches.classList.toggle('d-none', visibleCards > 0);
        }
    }

    if (searchInput) searchInput.addEventListener('input', filterStores);
    if (radioFilter) radioFilter.addEventListener('change', filterStores);

    document.querySelectorAll('.copy-url-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = btn.getAttribute('data-url');
            navigator.clipboard.writeText(url).then(function () {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i>';
                setTimeout(() => btn.innerHTML = orig, 1500);
            });
        });
    });

    document.querySelectorAll('.delete-store-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('delete_store_name').textContent = btn.getAttribute('data-store-name');
            document.getElementById('confirm_delete_store_link').href = btn.getAttribute('data-delete-url');
        });
    });
});

function downloadQR(idSuffix, slug) {
    const qelem = document.querySelector(`#qrcode_${idSuffix} img`);
    if (!qelem) return;
    const dlink = document.querySelector('#qrdl');
    dlink.setAttribute('href', qelem.getAttribute('src'));
    dlink.setAttribute('download', `${slug}.png`);
    dlink.click();
}
</script>
@endsection
