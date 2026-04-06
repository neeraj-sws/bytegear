<div>
    <style>
        #tags-input {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            min-height: 40px;
            border: 1px solid #ccc;
            padding: 5px;
            cursor: text;
        }

        #tags-input input {
            border: none;
            outline: none;
            flex: 1;
            min-width: 100px;
        }

        .badge {
            display: flex;
            align-items: center;
        }

        .remove-tag {
            margin-left: 6px;
            cursor: pointer;
        }

        .serial-chip {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 14px;
            background: #eef4ff;
            border: 1px solid #d8e5ff;
            color: #1d3b70;
            font-size: 12px;
            margin: 2px;
            font-weight: 500;
        }

        .serial-chip-muted {
            background: #f3f4f6;
            border-color: #e5e7eb;
            color: #4b5563;
        }

        .serial-wrap {
            text-align: left;
            max-width: 340px;
        }

        .serial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 8px;
        }

        .serial-card {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px 10px;
            background: #fafafa;
            font-size: 13px;
            font-weight: 600;
            color: #111827;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        .serial-card .serial-delete-btn {
            flex-shrink: 0;
            background: none;
            border: none;
            padding: 0;
            color: #dc3545;
            opacity: 0.5;
            cursor: pointer;
            font-size: 13px;
            line-height: 1;
        }

        .serial-card .serial-delete-btn:hover {
            opacity: 1;
        }

        .block-serial-table thead th {
            white-space: nowrap;
            vertical-align: middle;
            text-align: center;
        }

        .block-serial-table tbody td {
            vertical-align: middle;
            text-align: center;
        }

        .block-serial-table .product-cell {
            text-align: center;
            min-width: 230px;
        }

        .block-serial-actions {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }
    </style>
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bx bx-block"></i> Block Serial Numbers</h5>

            <button type="button" wire:click.prevent="create" class="btn btn-primary radius-30"> <i
                    class="bx bxs-plus-square mx-auto"></i> Add
                <i class="spinner-border spinner-border-sm" wire:loading wire:target="addItems"></i></button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row g-2 mb-3 align-items-end">
                <div class="col-md-3">
                    <select class="form-select select2" id="bsn_filter_product_id" data-property="filterProductId">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" @selected((string) $filterProductId === (string) $p->id)>
                                {{ $p->product_name }}{{ $p->model_num ? ' - ' . $p->model_num : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm w-100"
                        onclick="$('#bsn_filter_product_id').val('').trigger('change');">
                        Clear
                    </button>
                </div>
            </div>

            @if($items->count())
            <div class="table-responsive">
                <table class="table table-bordered data-table order-table table-custom block-serial-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Total Serials</th>
                            {{-- <th>Serial Preview</th> --}}
                            {{-- <th>Status</th> --}}
                            <th>Source</th>
                            <th>Added By</th>
                            <th>Reason</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $index => $row)
                        <tr wire:key="block-serial-row-{{ $row->id }}">
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td class="product-cell">
                                {{ $row->product?->product_name ?? '-' }}
                                @if($row->product?->model_num)
                                <div class="small text-muted">{{ $row->product->model_num }}</div>
                                @endif
                            </td>
                            <td>{{ $row->serial_numbers_count ?? 0 }}</td>
                            {{-- <td>
                                <div class="serial-wrap">
                                    @php
                                        $previewSerials = $row->serialNumbers->pluck('seral_number')->filter()->take(4);
                                        $extraCount = max(0, (int) ($row->serial_numbers_count ?? 0) - $previewSerials->count());
                                    @endphp

                                    @forelse($previewSerials as $sn)
                                        <span class="serial-chip">{{ $sn }}</span>
                                    @empty
                                        <span class="text-muted small">No serial</span>
                                    @endforelse

                                    @if($extraCount > 0)
                                        <span class="serial-chip serial-chip-muted">+{{ $extraCount }} more</span>
                                    @endif
                                </div>
                            </td> --}}
                           {{-- <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center">
                                    <div class="form-check form-switch m-0">
                                        <input
                                            class="form-check-input"
                                            id="checkbox-{{ $row->id }}"
                                            type="checkbox"
                                            wire:change="toggleStatus({{ $row->id }}, {{ $row->is_active == 1 ? 0 : 1 }})"
                                            {{ $row->is_active == 1 ? 'checked' : '' }}
                                        >
                                    </div>
                                </div>
                            </td> --}}
                            <td>{{ strtoupper($row->source ?? '-') }}</td>
                            <td>{{ $row->added_by_guard ?? '-' }} #{{ $row->added_by_id ?? 0 }}</td>
                            <td>{{ $row->reason ?? '-' }}</td>
                            <td>
                                <div class="block-serial-actions text-center">
                                    <button type="button" wire:click="viewSerials({{ $row->id }})" class="btn btn-sm btn-info text-white">
                                        View
                                    </button>
                                    {{-- <button type="button" wire:click="edit({{ $row->id }})" class="btn btn-sm p-0"><i
                                        class="bx bxs-edit"></i></button> --}}
                                    <button type="button" wire:click="confirmDelete({{ $row->id }})" class="btn btn-sm btn-outline-danger">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $items->links() }}
            </div>
            @else
            <div class="alert alert-info">No blocked serial numbers found.</div>
            @endif
        </div>
    </div>

    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity: 1; background-color: #0606068c; display: @if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Update' : 'Add' }} Block Serial Number</h4>
                        <button type="button" class="btn-close" wire:click="resetModelForm" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Product<sup class="text-danger">*</sup></label>
                                    <select class="form-select" id="product_id" wire:model="product_id"
                                        @if($isEdit) disabled @endif>
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}">{{ $product->product_name }}
                                                {{ $product->model_num ? ('- ' . $product->model_num) : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('product_id')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            @if($isEdit)
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Total Serial Numbers</label>
                                        <input type="text" class="form-control" value="{{ $serial_count }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Status<sup class="text-danger">*</sup></label>
                                        <select class="form-select" wire:model="is_active">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        @error('is_active')
                                            <span class="text-danger error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @else
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label d-block">Type<sup class="text-danger">*</sup></label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="typeManual" value="manual"
                                                wire:model.change="type">
                                            <label class="form-check-label" for="typeManual">Manual</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" id="typeExcel" value="excel"
                                                wire:model.change="type">
                                            <label class="form-check-label" for="typeExcel">Excel</label>
                                        </div>
                                    </div>
                                </div>

                                @if($type === 'excel')
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="file" class="form-label">Choose Excel File</label>
                                            <input type="file" id="file" wire:model="file" class="form-control">
                                            @error('file')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                            <div wire:loading wire:target="file">
                                                <small class="text-primary">
                                                    <i class="spinner-border spinner-border-sm"></i> Uploading...
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($type === 'manual')
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label">Serial Numbers<sup class="text-danger">*</sup></label>
                                            <div id="tags-input" aria-label="tags input container"></div>
                                            <input type="hidden" id="tag-hidden" wire:model="tags" name="tags" value="">
                                            @error('tags')
                                                <span class="error text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Reason</label>
                                    <textarea class="form-control" wire:model="reason" rows="2"
                                        placeholder="Optional reason"></textarea>
                                    @error('reason')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="resetModelForm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                            wire:target="store,update">
                            {{ $isEdit ? 'Update' : 'Create' }}
                            <span wire:loading wire:target="store,update">
                                <i class="spinner-border spinner-border-sm"></i>
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal @if ($showSerialModal) show @endif" tabindex="-1"
        style="opacity: 1; background-color: #0606068c; display: @if ($showSerialModal) block @endif">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Serial Numbers - {{ $viewProductName ?: '-' }}</h4>
                    <button type="button" class="btn-close" wire:click="closeSerialModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(count($viewSerialNumbers))
                        <div class="mb-3">
                            <input type="text" id="serial-search" class="form-control form-control-sm" placeholder="Search serial number..." autocomplete="off">
                        </div>
                        <div class="mb-2 text-muted small">
                            Total serials: <span id="serial-count-visible">{{ count($viewSerialNumbers) }}</span> / {{ count($viewSerialNumbers) }}
                        </div>
                        <div class="serial-grid" id="serial-grid">
                            @foreach($viewSerialNumbers as $serial)
                                <div class="serial-card" data-serial="{{ $serial['seral_number'] }}">
                                    <span>{{ $serial['seral_number'] }}</span>
                                    <button type="button"
                                        class="serial-delete-btn"
                                        wire:click="confirmDeleteSerial({{ $serial['id'] }})"
                                        title="Delete">
                                        <i class="bx bx-x-circle"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        <div id="serial-no-result" class="alert alert-warning mb-0 d-none">No matching serial found.</div>
                    @else
                        <div class="alert alert-info mb-0">No serial numbers found for this record.</div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeSerialModal">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>
@section('footerscript')
    <script>
        document.addEventListener('livewire:init', () => {
            $('#bsn_filter_product_id').select2({ placeholder: "Select Product", allowClear: true })
                .on('change', function () {
                    @this.set('filterProductId', $(this).val());
                });

            $('#product_id').select2({ placeholder: "Select Product" })
                .on('change', function () {
                    @this.set('product_id', $(this).val());
                });

            Livewire.hook('morphed', () => {
                $('#bsn_filter_product_id').select2({ placeholder: "Select Product", allowClear: true })
                    .off('change').on('change', function () {
                        @this.set('filterProductId', $(this).val());
                    });
                $('#product_id').select2({ placeholder: "Select Product" })
                    .off('change').on('change', function () {
                        @this.set('product_id', $(this).val());
                    });

                // Re-bind serial search after Livewire re-render
                bindSerialSearch();
            });

            // Serial search in view modal
            function bindSerialSearch() {
                const input = document.getElementById('serial-search');
                if (!input) return;
                input.removeEventListener('input', onSerialSearch);
                input.addEventListener('input', onSerialSearch);
                input.focus();
            }

            function onSerialSearch() {
                const q = this.value.trim().toUpperCase();
                const cards = document.querySelectorAll('#serial-grid .serial-card');
                let visible = 0;
                cards.forEach(card => {
                    const match = (card.dataset.serial || '').toUpperCase().includes(q);
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                const countEl = document.getElementById('serial-count-visible');
                if (countEl) countEl.textContent = visible;
                const noResult = document.getElementById('serial-no-result');
                if (noResult) noResult.classList.toggle('d-none', visible > 0);
            }
        });

        function initTagsComponent() {
            const container = document.getElementById('tags-input');
            const hidden = document.getElementById('tag-hidden');

            if (!container || !hidden) return;

            let tags = [];
            if (hidden.value && hidden.value.trim() !== '') {
                tags = hidden.value.split(',').map(t => t.trim().toUpperCase()).filter(Boolean);
            }

            function syncHidden() {
                hidden.value = tags.join(',');
                hidden.dispatchEvent(new Event('input', { bubbles: true }));
                hidden.dispatchEvent(new Event('change', { bubbles: true }));
            }

            function render() {
                container.innerHTML = '';
                tags.forEach((t, i) => {
                    const sp = document.createElement('span');
                    sp.className = 'badge bg-primary me-2 mb-2 text-white';
                    sp.style.padding = '6px 10px';
                    sp.innerHTML = `${escapeHtml(t)} <span data-index="${i}" class="remove-tag text-white fw-bold" role="button" aria-label="remove">×</span>`;
                    container.appendChild(sp);
                });

                const inp = document.createElement('input');
                inp.type = 'text';
                inp.placeholder = 'Type here... (Enter / comma / Tab / Space)';
                inp.className = 'tag-input-field';

                inp.addEventListener('input', () => { inp.value = inp.value.toUpperCase(); });

                inp.addEventListener('keydown', (e) => {
                    if (['Enter', ',', 'Tab', ' '].includes(e.key)) {
                        e.preventDefault();
                        const v = inp.value.trim();
                        if (v) { addTag(v); inp.value = ''; }
                    } else if (e.key === 'Backspace' && inp.value === '') {
                        tags.pop(); render(); syncHidden();
                    }
                });

                inp.addEventListener('blur', () => {
                    const v = inp.value.trim();
                    if (v) { addTag(v); inp.value = ''; }
                });

                container.appendChild(inp);
                setTimeout(() => inp.focus(), 10);
                syncHidden();
            }

            function addTag(v) {
                const parts = v.split(',').map(x => x.trim().toUpperCase()).filter(Boolean);
                parts.forEach(p => { if (!tags.includes(p)) tags.push(p); });
                render();
            }

            container.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-tag')) {
                    const idx = Number(e.target.dataset.index);
                    tags.splice(idx, 1); render(); syncHidden();
                    return;
                }
                const i = container.querySelector('input');
                if (i) i.focus();
            });

            const form = container.closest('form');
            if (form) {
                form.addEventListener('submit', () => {
                    const lastInput = container.querySelector('input');
                    if (lastInput && lastInput.value.trim()) {
                        addTag(lastInput.value.trim());
                        lastInput.value = '';
                    }
                    syncHidden();
                });
            }

            function escapeHtml(str) {
                return str.replace(/[&<>"']/g, (m) => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                })[m]);
            }

            render();
        }

        document.addEventListener('DOMContentLoaded', initTagsComponent);

        if (window.Livewire) {
            Livewire.hook('morphed', () => { initTagsComponent(); });
        }
    </script>
@endsection
