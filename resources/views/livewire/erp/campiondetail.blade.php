<div>
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    <!-- Create / Edit Form (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="store">
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Campion Party</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Code<sup class="text-danger">*</sup></label>
                                    <input type="text" name="code_tittel" wire:model="code_tittel"
                                        class="form-control" placeholder="Enter Code ..." value="">
                                    @error('code_tittel')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Party Name<sup class="text-danger">*</sup></label>
                                    <input type="text" name="part_name" class="form-control" wire:model="part_name"
                                        placeholder="Enter Party Name ..." value="">
                                    @error('part_name')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Mobile<sup class="text-danger">*</sup></label>
                                    <input type="text" name="mobile" class="form-control" wire:model="mobile"
                                        placeholder="Enter Mobile Number ..." value="">
                                    @error('mobile')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Alternate No</label>
                                    <input type="text" name="al_mobile" class="form-control" wire:model="al_mobile"
                                        placeholder="Enter Alternate Mobile Number ..." value="">
                                </div>
                            </div>


                        </div>

                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Change Info <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal ends here  / --}}

    <div class="breadcrumb-title pe-2 mb-3" style="border: none;">Campion Details</div>
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold">Campion Name:</h6>
                    <h6 class="mb-0">{{ $item->title ?? 'N/A' }}
                    </h6>
                </div>
                <div class=" d-flex flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold">Created Date:</h6>
                    <h6 class="mb-0">{{ $item->created_at }}</h6>
                </div>
                <div class="">
                    <h5 class="mb-0 text-success">Campion Started</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5">
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Total</p>
                            <h4 class="my-1 text-info">{{ $item->total }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i
                                class="bx bxs-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Pending</p>
                            <h4 class="my-1 text-danger">{{ $item->is_send_0_count }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i
                                class="bx bxs-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Send</p>
                            <h4 class="my-1 text-success">{{ $item->is_send_1_count }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i
                                class="bx bxs-bar-chart-alt-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Not Available Party</p>
                            <h4 class="my-1 text-warning">{{ $item->status_0_count }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i
                                class="bx bxs-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 border-start border-0 border-4 border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <p class="mb-0 text-secondary">Available Party</p>
                            <h4 class="my-1 text-success">{{ $item->status_1_count }}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i
                                class="bx bxs-bar-chart-alt-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="card radius-10">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-2">
                    <div class="form-group">
                        <select class="form-select" id='status' wire:model.change="status"
                            data-property="status">
                            <option value="">Select Party</option>
                            <option value="1">Available Party</option>
                            <option value="0">Not Available Party</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <div class="form-group">
                        <select class="form-select" id='send' wire:model.change="send">
                            <option value="">Select Status</option>
                            <option value="1">Send</option>
                            <option value="0">Not Send</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <div class="form-group ">
                        <input type="text" class="form-control" placeholder="Search Code" value=""
                            wire:model.live="code">
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-2">
                    <div class="form-group ">
                        <input type="text" class="form-control" placeholder="Search Party Name" value=""
                            wire:model.live="partyname">
                    </div>
                </div>
                <div class="col-12 text-sm-end mt-2">
                    <a wire:click='clearfilter' class="btn btn-primary px-5">Clear</a>
                </div>
            </div>
        </div>
    </div>
    @php
        $groupedTitles = [];
        foreach ($campion_titles as $campionTitle) {
            $groupedTitles[$campionTitle->CampionParty?->party_name][] = $campionTitle;
        }
    @endphp

    @if (count($groupedTitles) > 0)
        @foreach ($groupedTitles as $partyName => $campions)
            <div class="card mt-4" id="{{ $partyName }}">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped data-table">
                            <thead style="background-color: #ffff00;">
                                <tr>
                                    <th>#</th>
                                    <th>Party Name</th>
                                    <th>CDC/PDC</th>
                                    <th>Invoice Date</th>
                                    <th>Invoice No.</th>
                                    <th>Due Days</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $counter = 1; @endphp
                                @foreach ($campions as $campiondetail)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td><?php if ($counter == 2) {
                                            echo $campiondetail->CampionParty?->party_name;
                                        } ?>
                                        </td>
                                        <td>{{ $campiondetail->cdc_pdc }}</td>
                                        <td>{{ $campiondetail->invoice_date }}</td>
                                        <td>{{ $campiondetail->invoice_no }}</td>
                                        <td>{{ $campiondetail->due_days }}</td>
                                        <td>{{ $campiondetail->amount }}</td>
                                    </tr>
                                @endforeach
                                <?php
                                $is_send = $campiondetail->is_send;
                                ?>
                            </tbody>
                            <tfoot style="background-color: #c0d6ee;">
                                <tr>
                                    <td colspan="6" class="text-end"><b>{{ $partyName }} Total</b></td>
                                    <td>
                                        @php
                                            $totalAmount = array_sum(array_column($campions, 'amount'));
                                        @endphp
                                        {{ '₹' . $totalAmount }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto mb-2">
                            <div class="d-flex justify-content-between align-items-center gap-3">
                                @if ($campiondetail->file)
                                    <a href="{{ asset($campiondetail->file) }}"
                                        download="invoice_{{ $campiondetail->id }}.png" class="mb-0 fs-6">
                                        <b><i class="fa-solid fa-download"></i> Invoice</b>
                                    </a>
                                @else
                                 <a  wire:click="download({{ $campiondetail->campion_id }},{{ $campiondetail->CampionParty?->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="download({{ $campiondetail->campion_id }},{{ $campiondetail->CampionParty?->id }})"
                                    class="mb-0 fs-6">
                                    <span wire:loading
                                          wire:target="download({{ $campiondetail->campion_id }},{{ $campiondetail->CampionParty?->id }})"
                                          class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true">
                                    </span>
                                    <b><i class="fa-solid fa-download"></i> Invoice</b>
                                </a>

                                    {{--     <a href="{{ asset($campiondetail->file) }}"
                                        download="invoice_{{ $campiondetail->id }}.png" class="mb-0 fs-6">
                                        <b><i class="fa-solid fa-download"></i> Invoice</b>
                                    </a> --}}
                                @endif
                                <span class="badge text-white" style="background-color: #23c6c8;">
                                    <?php
                                    if ($is_send == 0) {
                                        echo 'Pending';
                                    } else {
                                        echo 'Sent';
                                    }
                                    ?>
                                </span>

                            </div>
                        </div>
                        <div class="col-xl-10 col-md-9 col-sm-8 col-12">
                            <div class="d-flex justify-content-between align-items-center gap-3">
                                <div class="">
                                   <a class="btn btn-sm bg-primary text-white position-relative"
                                       wire:click="sendInvoice({{ $campiondetail->campion_id }}, {{ $campiondetail->CampionParty?->id }})"
                                       wire:target="sendInvoice({{ $campiondetail->campion_id }}, {{ $campiondetail->CampionParty?->id }})"
                                       wire:loading.attr="disabled">
                                       
                                       <span wire:loading
                                             wire:target="sendInvoice({{ $campiondetail->campion_id }}, {{ $campiondetail->CampionParty?->id }})"
                                             class="spinner-border spinner-border-sm me-1"
                                             role="status" aria-hidden="true">
                                       </span>
                                    
                                       Send Invoice
                                    </a>

                                </div>
                                @if (getRoleAccessRoute(['route' => 'erp.campion.edit']))
                                    <div class="">
                                        <a wire:click='create({{ $campiondetail->CampionParty?->id }})'
                                            class="btn btn-sm bg-primary text-white">Change Info</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <p class='text-center my-4'>No Campion found.</p>
        </div>
    @endif

</div>
