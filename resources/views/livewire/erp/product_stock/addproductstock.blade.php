<div>
    <!-- Create / Edit Form (Modal) -->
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
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity: 1; background-color: #0606068c; display: @if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'storeSerialNumber' }}">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $isEdit ? 'Update' : 'Add' }}</h4>
                    {{-- <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal" aria-label="Close"></button> --}}
                        <button type="button" class="btn-close" wire:click="resetModelForm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    
                    @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Name<sup class="text-danger">*</sup></label>
                                <select class="form-select select2" id="product_id" wire:model="product_id">
                                    <option value="">-- Select Product --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Material Code<sup class="text-danger">*</sup></label>
                                <input type="text" name="materialCode" class="form-control"
                                    wire:model="materialCode" readonly value="{{ $materialCode }}">
                               
                                @error('materialCode')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quantity<sup class="text-danger">*</sup></label>
                                    <input type="text" name="quantity" class="form-control" wire:model.lazy="quantity">
                                    @error('quantity')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>     
                             @if($unknownsSerialNumber === 0)
                             <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label d-block">Type</label>
                                    
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               id="typeManual" 
                                               value="manual" 
                                               wire:model.change="type">
                                        <label class="form-check-label" for="typeManual">Manual</label>
                                    </div>
                            
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               id="typeExcel" 
                                               value="excel" 
                                               wire:model.change="type">
                                        <label class="form-check-label" for="typeExcel">Excel</label>
                                    </div>
                                </div>
                            </div>

                            @if($this->type == 'excel')
                             <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="file" class="form-label">Choose Excel file</label>
                                <input type="file" id="file" wire:model="file" class="form-control">
                                @error('file') <span class="error text-danger">{{ $message }}</span> @enderror
                                 <div wire:loading wire:target="file">
                                    <small class="text-primary"><i class="spinner-border spinner-border-sm"></i> Uploading...</small>
                                </div>
                            </div>
                            </div>
                            @elseif($this->type == 'manual')
                            <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="file" class="form-label">Serial Numbers</label>
                                <div id="tags-input" aria-label="tags input container"></div>
                                  <input type="hidden" id="tag-hidden" wire:model="tags" name="tags" value="{{ $tags }}">
                                @error('tags') <span class="error text-danger">{{ $message }}</span> @enderror
                               
                            </div>
                            </div>
                            @endif
                            @endif
                          
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="resetModelForm"
                        data-bs-dismiss="modal">Cancel</button>
                        {{-- <button type="button" class="btn-close" wire:click="resetModelForm" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="storeSerialNumber">
                            {{ $isEdit ? 'Update' : 'Create' }}
                            
                            <span wire:loading wire:target="storeSerialNumber">
                                <i class="spinner-border spinner-border-sm"></i>
                            </span>
                        </button>
                        
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container--fluid">
    <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0">Add Job Card</h5>
                <a href="{{route('erp.job_card')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
        </div>
    </div>
    </div>
</div>


    <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
        @csrf
        <div class="form-body" style="max-height: 80vh; overflow-y: auto;">
            <div class="container--fluid">
                <!--<div class="row">-->
                <!--    <div class="col-lg-12">-->
                        <div class="card">
                            <div class="card-body">
  <!--                               <div id="tags-input" aria-label="tags input container"></div>-->
  <!-- If backend wants to preload tags, put comma-separated values in value -->
  <!--<input type="hidden" id="tag-hidden" name="tags" value="apple,banana,grapes">-->
                                <div class="row">
                                   
                                    <div class="mb-3 col-lg-4">
                                        <label for="date" class="form-label">Date</label>
                                        <div class="input-group">
                                            <input type="date" class="form-control" wire:model="date" readonly>
                                        </div>
                                        @error('date')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                   
                                    <div class="mb-3 col-lg-4">
                                        <label for="plant" class="form-label">From Plant</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" wire:model="plant" readonly>
                                        </div>
                                        @error('plant')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-lg-4">
                                        <label for="admin_id" class="form-label">To Admin</label>
                                        <div class="input-group">
                                            <select class="form-select select2" wire:model="admin_id">
                                                <option value="1">Admin</option>
                                                {{-- @foreach ($admins as $admin)
                                                    <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                                                @endforeach --}}
                                            </select>
                                        </div>
                                        @error('admin_id')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 col-lg-12">
                                        <label for="remark" class="form-label">Remark</label>
                                        <div class="input-group">
                                            <textarea  class="form-control" wire:model="remark"></textarea>
                                        </div>
                                        @error('remark')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="text-sm-end col-lg-12">
                                            <a wire:click="addItems"
                                                class="btn btn-primary radius-30"> <i class="bx bxs-plus-square mx-auto"></i> Add
                                                <i class="spinner-border spinner-border-sm" wire:loading wire:target="addItems"></i></a>
                                    </div>
                                    
                                    <div class="col-12">
                                    <div class="row mt-2">
                                        <div class="col-md-12 table-responsive">
                                            @if(!empty($productStocks) && $productStocks->count())
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Material Name</th>
                                                        <th>Material Code</th>
                                                        <th>Serial Number</th>
                                                        <th>Model Number</th>
                                                        <th>QTY</th>
                                                        <th>Price</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    @foreach($productStocks as $productStock)
                                                    <tr>
                                                          <td>{{$productStock->Product->product_name}}</td>
                                                          <td>{{$productStock->Product->hsn_number}}</td>
                                                            <td class="text-wrap">
                                                                <span class="" style="width:200px; display: block;">
                                                                @php
                                                                    $seriaNumber = $productStock->jobcard_serial_numbers;
                                                                     $formate = convertSerialNumber($seriaNumber,$productStock);
                                                                @endphp
                                                                {{ $formate }}
                                                                </span>
                                                              </td>
                                                          <td>{{$productStock->Product->model_num ?? 0}}</td>
                                                          <td>{{$productStock->quantity ?? 0}}</td>
                                                          <td>{{$productStock->Product->price ?? 0}}</td>
                                                          <td>
                                                            <a wire:click="confirmDelete({{ $productStock->id }})" class="btn btn-sm p-0"><i
                                                            class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                                        </td>
                                                        </tr>
                                                        @endforeach
                                                </tbody>
                                            </table>
                                            @else
                                            <div class="my-2">
                                                <div class="alert alert-info text-center">No Job Card Product found!</div>
                                            </div>
                                        @endif
                                        </div>
                                    </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">
                                            {{ $isEdit ? 'Update' : 'Create' }}
                                            <i class="spinner-border spinner-border-sm" wire:loading wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </form>
</div>

@section('footerscript')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">

<!-- Tagify JS -->
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script>
    // document.addEventListener('livewire:load', function () {
    //     $('.select2').select2();
    //     $('.select2').on('change', function () {
    //         @this.set('product_id', $(this).val());
    //     });
    // });

    // document.addEventListener('livewire:update', function () {
    //     $('.select2').select2();
    // });
</script>
    <script>
        document.addEventListener('livewire:init', () => {
            // Initialize Select2
            $('#serailnumber').select2({ placeholder: "Select Serail Number"
            }).on('change', function() { 
                @this.set('serailNumber', $(this).val());
            });
            $('#product_id').select2({ placeholder: "Select Product"
            }).on('change', function() { @this.set('product_id', $(this).val());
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
      '&':'&amp;',
      '<':'&lt;',
      '>':'&gt;',
      '"':'&quot;',
      "'":'&#39;'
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

