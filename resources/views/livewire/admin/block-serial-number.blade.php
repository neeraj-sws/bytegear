{{-- This file is intentionally minimal. All markup lives in the shared view. --}}
@include('livewire.shared.block-serial-number')

{{-- DEAD CODE BELOW - kept for reference only, remove when confident --}}
{{-- <div>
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
            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <select class="form-select" wire:model.live="filterProductId">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->product_name }}
                            {{ $p->model_num ? ('- ' . $p->model_num) : '' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="filterActive">
                        <option value="">All</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" placeholder="Search serial number"
                        wire:model.live.debounce.300ms="search">
                </div>
            </div>

            @if($items->count())
            <div class="table-responsive">
                <table class="table table-bordered data-table order-table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Serial Number</th>
                            <th>Status</th>
                            <th>Source</th>
                            <th>Added By</th>
                            <th>Reason</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach($items as $index => $row)
                        <tr wire:key="block-serial-row-{{ $row->id }}">
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td>
                                {{ $row->product?->product_name ?? ('#' . $row->product_id) }}
                                @if($row->product?->model_num)
                                <div class="small text-muted">{{ $row->product->model_num }}</div>
                                @endif
                            </td>
                            <td>{{ $row->seral_number }}</td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" id='checkbox-{{$row->id}}' type="checkbox" wire:change="toggleStatus({{ $row->id }}, {{ $row->is_active == 1 ? 0 : 1 }})" {{ $row->is_active == 1 ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>{{ strtoupper($row->source ?? '-') }}</td>
                            <td>{{ $row->added_by_guard }} #{{ $row->added_by_id }}</td>
                            <td>{{ $row->reason ?? '-' }}</td>
                            <td>
                                <button type="button" wire:click="edit({{ $row->id }})" class="btn btn-sm p-0"><i
                                        class="bx bxs-edit"></i></button>
                                <button type="button" wire:click="confirmDelete({{ $row->id }})" class="btn btn-sm"><i
                                        class="bx bx-trash"></i></button>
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
                                    <select class="form-select" id="product_id" wire:model="product_id" @if($isEdit)
                                    disabled @endif>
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
                                        <label class="form-label">Serial Number</label>
                                        <input type="text" class="form-control" value="{{ $seral_number }}" readonly>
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
                                                <small class="text-primary"><i class="spinner-border spinner-border-sm"></i>
                                                    Uploading...</small>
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


</div>
@section('footerscript')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
    <!-- Tagify JS -->
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            // Initialize Select2
            $('#serailnumber').select2({
                placeholder: "Select Serail Number"
            }).on('change', function () {
                @this.set('serailNumber', $(this).val());
            });
            $('#product_id').select2({
                placeholder: "Select Product"
            }).on('change', function () {
                @this.set('product_id', $(this).val());
            });
            Livewire.hook('morphed', (message, component) => {
                $('#serailnumber').select2({
                    placeholder: "Select Serail Number"
                });
                $('#product_id').select2({
                    placeholder: "Select Product"
                });
            });

        });
        function initTagsComponent() {
            const container = document.getElementById('tags-input');
            const hidden = document.getElementById('tag-hidden'); // <input type="hidden" id="tag-hidden" wire:model="tags">

            if (!container || !hidden) return;

            // init tags from existing hidden value (if any)
            let tags = [];
            if (hidden.value && hidden.value.trim() !== '') {
                tags = hidden.value.split(',').map(t => t.trim().toUpperCase()).filter(Boolean); // ✅ uppercase on load
            }

            // helper: update hidden and notify Livewire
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

                // ✅ force uppercase while typing
                inp.addEventListener('input', () => {
                    inp.value = inp.value.toUpperCase();
                });

                inp.addEventListener('keydown', (e) => {
                    if (['Enter', ',', 'Tab', ' '].includes(e.key)) {
                        e.preventDefault();
                        const v = inp.value.trim();
                        if (v) {
                            addTag(v);
                            inp.value = '';
                        }
                    } else if (e.key === 'Backspace' && inp.value === '') {
                        tags.pop();
                        render();
                        syncHidden();
                    }
                });

                inp.addEventListener('blur', () => {
                    const v = inp.value.trim();
                    if (v) {
                        addTag(v);
                        inp.value = '';
                    }
                });

                container.appendChild(inp);
                setTimeout(() => inp.focus(), 10);

                syncHidden();
            }

            function addTag(v) {
                const parts = v.split(',').map(x => x.trim().toUpperCase()).filter(Boolean); // ✅ uppercase on add
                parts.forEach(p => {
                    if (!tags.includes(p)) tags.push(p); // avoid duplicates
                });
                render();
            }

            // delegate click to remove
            container.addEventListener('click', (e) => {
                if (e.target.classList.contains('remove-tag')) {
                    const idx = Number(e.target.dataset.index);
                    tags.splice(idx, 1);
                    render();
                    syncHidden();
                    return;
                }
                const i = container.querySelector('input');
                if (i) i.focus();
            });

            // Ensure last typed value is flushed on form submit
            const form = container.closest('form');
            if (form) {
                form.addEventListener('submit', (ev) => {
                    const lastInput = container.querySelector('input');
                    if (lastInput && lastInput.value.trim()) {
                        addTag(lastInput.value.trim());
                        lastInput.value = '';
                    }
                    syncHidden();
                });
            }

            // simple escape
            function escapeHtml(str) {
                return str.replace(/[&<>"']/g, (m) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                })[m]);
            }

            render();
        }

        document.addEventListener('DOMContentLoaded', initTagsComponent);

        if (window.Livewire) {
            Livewire.hook('morphed', () => {
                initTagsComponent();
            });
        }

    </script>
@endsection
