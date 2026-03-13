<div>

    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1" style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Campion Party' : 'Create Campion Party' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="form-label">Code<sup class="text-danger">*</sup></label>
                                    <input type="number" wire:model="code" class="form-control"
                                        placeholder="Enter Code ..." value="">

                                </div>
                                @error('code')<span class="text-danger error">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="form-label">Party Name<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="partyname" class="form-control"
                                        placeholder="Enter Party Name ..." value="">

                                </div>
                                @error('partyname')<span class="text-danger error">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="form-label">Mobile No.<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="mobileno" class="form-control"
                                        placeholder="Enter Mobile No. ..." value="">

                                </div>
                                @error('mobileno')<span class="text-danger error">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label class="form-label">Alternate No.<sup class="text-danger">*</sup></label>
                                    <input type="text" wire:model="alternateno" class="form-control"
                                        placeholder="Enter Alternate No. ..." value="">

                                </div>
                                @error('alternateno')<span class="text-danger error">{{ $message }}</span> @enderror
                            </div>

                        </div>
                    </div>



                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }} <i
                                class="st_loader spinner-border spinner-border-sm"
                                style="display:none;"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

        {{-- Import model --}}

    <div class="modal @if ($showImportModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showImportModal) block @else none @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="importPartyData">
                    <div class="modal-header">
                        <h4 class="modal-title">Import Campion Party</h4>
                        <button type="button" class="btn-close" wire:click="closeImportModal" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group text-center">
                                    <h2 class="form-label">Sample File</h2>
                                    <a href="{{ asset('assets/campion/sample/campion_party.xlsx') }}" rel="Sempal File"
                                        download>Download Sample File</a>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Import Party<sup class="text-danger">*</sup></label>
                                    <input type="file" wire:model="importFile" class="form-control">
                                    @error('importFile')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @if (session()->has('message'))
                            <div class="alert alert-success mt-3">
                                {{ session('message') }}
                            </div>
                        @endif
                        @if (session()->has('error'))
                            <div class="alert alert-danger mt-3">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeImportModal"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                            Import
                            <span wire:loading wire:target="importPartyData" class="spinner-border spinner-border-sm"
                                role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    


    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-map"></i> Campion Party</div>
            <div class="">
               <a href="javascript:;" class="btn btn-primary radius-30" wire:click="importPary()"><i
                        class="lni lni-exit-up"></i>Import</a>
                    @if(getRoleAccessRoute(['route' => 'erp.campion_party.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                        @endif
            </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body ">
              <div class="row justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="col-auto">
                    <div class="dataTables_length text-left" id="datatable_length">

                    </div>
                </div>
                <div class="col-md-4 col-sm-5 col-10">
                    <div class="d-flex justify-content-sm-end align-items-center">Search&nbsp;
                        <input type="text" class="form-control w-50" placeholder="Search"
                            wire:model.live="search">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Party Name</th>
                            <th>Mobile No.</th>
                            <th>Alternate No.</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td>{{ $item->code }}</td>
                            <td>{{ $item->party_name }}</td>
                            <td>{{ $item->mobile_no }}</td>
                            <td>{{ $item->alternate_no }}</td>
                            <td>
                                 @if(getRoleAccessRoute(['route' => 'erp.campion_party.edit']))
                                <a wire:click="edit({{ $item->id }})" class="btn btn-sm p-0"><i
                                        class="bx bxs-edit"></i> <span class="small"></span></a>
                                @endif     
                                 @if(getRoleAccessRoute(['route' => 'erp.campion_party.delete']))
                                <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm p-0"><i
                                        class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a>
                                @endif        
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
                <div class="pagination-wrapper">
                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>

</div>