<div>
    <div class="breadcrumb-title pe-2 mb-3" style="border: none;">Campion Details</div>
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex gap-2 justify-content-between align-items-center">
                <div class="d-flex gap-2">
                    <h6 class="mb-0 fw-bold">Campion Name:</h6>
                    <h6 class="mb-0">{{ $item->title ?? 'N/A' }}
                    </h6>
                </div>
                <div class=" d-flex gap-2">
                    <h6 class="mb-0 fw-bold">Created Date:</h6>
                    <h6 class="mb-0">{{$item->created_at}}</h6>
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
                            <h4 class="my-1 text-info">{{$item->total}}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class="bx bxs-cart"></i>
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
                            <h4 class="my-1 text-danger">{{$item->is_send_0_count}}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class="bx bxs-wallet"></i>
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
                            <h4 class="my-1 text-success">{{$item->is_send_1_count}}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class="bx bxs-bar-chart-alt-2"></i>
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
                            <h4 class="my-1 text-warning">{{$item->status_0_count}}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto"><i class="bx bxs-group"></i>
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
                            <h4 class="my-1 text-success">{{$item->status_1_count}}</h4>
                        </div>
                        <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class="bx bxs-bar-chart-alt-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card radius-10">
        <div class="card-body">
            <form action="" method="" wire:submit.prevent="searchfilter">
                <div class="row row-col-4">
                    <div class="col">
                        <div class="form-group">
                            <select class="form-select" wire:model="status">
                                <option value="1">Available Party</option>
                                <option value="0">Not Available Party</option>
                            </select>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <select class="form-select" wire:model="send">
                                <option value="1">Send</option>
                                <option value="0">Not Send</option>
                            </select>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group ">
                            <input type="text" class="form-control"
                                placeholder="Search Code" value="" wire:model="code">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group ">
                            <input type="text" class="form-control"
                                placeholder="Search Party Name" value="" wire:model="partyname">
                        </div>
                    </div>
                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary px-5">Apply</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @php
    $groupedTitles = [];
    foreach ($campion_titles as $campionTitle) {
    $groupedTitles[$campionTitle->CampionParty->party_name][] = $campionTitle;
    }
    @endphp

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
                            <td>{{$counter++}}</td>
                            <td><?php if ($counter == 2) {
                                    echo $campiondetail->CampionParty->party_name;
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
            <div class="row align-items-center">
                <div class="col-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a class="mb-0 fs-6"><b><i class="fa-solid fa-download"></i> Invoice</b></a>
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
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="">
                            <a href="" class="btn btn-sm bg-primary text-white">Send Invoice</a>
                        </div>
                        <div class="">
                            <a href="" class="btn btn-sm bg-primary text-white">Change Info</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

</div>