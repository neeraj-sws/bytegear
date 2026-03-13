<div>

    <!-- Create / Edit Form (Modal) -->
     <div class="modal @if ($showModal) show @endif" tabindex="-1" style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $isEdit ? 'Edit Campion' : 'Create Campion' }}</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf

                        <div class="row g-3">
                            
                            <div class="col-md-12">
                                <div class="form-group text-center">
                                    <h5 class="form-label">Sample File</h5>
                                    <a href="{{ asset('assets/campion/sample/campion.xlsx') }}" rel="Sempal File"
                                        download>Download Sample File</a>
                                </div>
                            </div>
                    
                            <div class="col-md-6">
                                <label for="title">Title</label>
            <input type="text" id="title" class='form-control' wire:model="title">
            @error('title') <span class="error text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6">
                                            <label for="file">Choose File</label>
            <input class='form-control' type="file" id="file" wire:model="file" accept=".xlsx,.xls">
            @error('file') <span class="error text-danger">{{ $message }}</span> @enderror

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





    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-category"></i> Campion</div>
            <div class="">
                @if(getRoleAccessRoute(['route' => 'erp.campion.create']))
                <a href="javascript:;" wire:click="create" class="btn btn-primary radius-30"><i
                        class="bx bxs-plus-square"></i>Add</a>
                        @endif
            </div> 
            
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            <div class="row justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="col-auto">
                    <div class="dataTables_length text-left" id="datatable_length">

                    </div>
                </div>
                <div class="col-md-4 col-sm-5 col-10">
                    <div class="d-flex justify-content-sm-end align-items-center">Search&nbsp;
                        <input type="text" class="form-control w-50" placeholder="Search title"
                            wire:model.live="search">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Total</th>
                            <th>Success</th>
                            <th>Failed</th>
                            <th>Pending</th>
                            <th>Send</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td>{{ $item?->title ? $item?->title : 'NA' }}</td>
                            <td>{{ $item->total }}</td>
                            <td>{{ $item->status_1_count }}</td>
                            <td>{{ $item->status_0_count }}</td>
                            <td>{{ $item->is_send_0_count }}</td>
                            <td>{{ $item->is_send_1_count }}</td>
                            <td>
                                <!-- <a wire:click="edit({{ $item->id }})" class="btn btn-sm p-0"><i
                                        class="bx bxs-edit"></i> <span class="small"></span></a>
                                <a wire:click="confirmDelete({{ $item->id }})" class="btn btn-sm p-0"><i
                                        class="fadeIn animated bx bx-trash"></i> <span class="small"></span></a> -->
                                <a href="{{route('erp.campion_detail')}}?id={{ $item->id }}" class="btn btn-primary btn-sm">Detail</a>
                                                                   <a href="javascript:void(0)" wire:click="startCampion({{ $item->id }})"
                                        id="campion{{ $item->id }}" wire:loading.attr="disabled"
                                        wire:target="startCampion({{ $item->id }})"
                                        class="btn btn-success btn-xs position-relative ms-2">
                                        <span wire:loading.remove wire:target="startCampion({{ $item->id }})">
                                            Campion Started
                                        </span>
                                        <span wire:loading wire:target="startCampion({{ $item->id }})">
                                            Loading...
                                        </span>
                                    </a>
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