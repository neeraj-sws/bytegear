<div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2">{{ $name }} Detail</div>
            <div class="pe-3">
                <a href='{{route('erp.distributor')}}' class="btn btn-primary radius-30"><i
                        class="bx bx-arrow-to-left"></i>Back to List</a>
            </div>
        </div>
    </div>
    <div class="card mb-3">
    </div>

    <div class="bg-white py-4">
        <ul class="nav nav-tabs nav-justified" role="tablist" style="flex-wrap: nowrap; overflow: auto hidden;">
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(1)"
                    class="nav-link @if ($tab == 1) active text-white font-weight-bold bg-primary @endif"
                    id="justified-tab-0" data-bs-toggle="tab" href="#justified-tabpanel-0" role="tab"
                    aria-controls="justified-tabpanel-0" aria-selected="true">Personal Info</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(2)"
                    class="nav-link @if ($tab == 2) active text-white font-weight-bold bg-primary @endif"
                    id="justified-tab-1" data-bs-toggle="tab" href="#justified-tabpanel-1" role="tab"
                    aria-controls="justified-tabpanel-1" aria-selected="false">Firm Details</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(3)"
                    class="nav-link @if ($tab == 3) active text-white font-weight-bold bg-primary @endif"
                    id="justified-tab-2" data-bs-toggle="tab" href="#justified-tabpanel-2" role="tab"
                    aria-controls="justified-tabpanel-2" aria-selected="false">Bank Details</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(4)"
                    class="nav-link @if ($tab == 4) active text-white font-weight-bold bg-primary @endif"
                    id="justified-tab-2" data-bs-toggle="tab" href="#justified-tabpanel-2" role="tab"
                    aria-controls="justified-tabpanel-2" aria-selected="false">Partner Details</a>
            </li>
        </ul>

        <div>
            @if ($tab == 1)
                <div class="row g-3 px-3">
                <div class="col-12 table-responsive">
                    <table class="table tablecol">
                        <tbody>
                            <tr>
                                <td class="fw-bold">Name</td>
                                <td>
                                    <input type="text" wire:model="name" class="form-control"
                                        placeholder="Enter Name Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Email</td>
                                <td>
                                    <input type="email" wire:model="email" class="form-control"
                                        placeholder="Enter Email Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Phone Number</td>
                                <td>
                                    <input type="text" wire:model="phone" class="form-control"
                                        placeholder="Enter Phone Number Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status</td>
                                <td>
                                    <select class="form-select" wire:model="status" disabled>
                                        <option value="1" @if ($status == 1) selected @endif>Active
                                        </option>
                                        <option value="0" @if ($status == 0) selected @endif>
                                            Inactive
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Type</td>
                                <td>
                                    <select class="form-select" wire:model="type" disabled>
                                        <option value="t1" @if ($type == 't1') selected @endif>T1
                                        </option>
                                        <option value="t2" @if ($type == 't2') selected @endif>T2
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Pin</td>
                                <td>
                                    <input type="text" wire:model="pin" class="form-control"
                                        placeholder="Enter pin Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">State</td>
                                <td>
                                    <select class="form-select" wire:model="state_id"
                                        wire:change="zonesData($event.target.value)" disabled>
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                @if ($state_id == $state->id) selected @endif>
                                                {{ $state->state_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Zone</td>
                                <td>
                                    <select class="form-select" wire:model="zone_id" multiple data-property="zone_id"
                                        disabled>
                                        <option value="">Select Zone</option>
                                        @foreach ($zones as $zone)
                                            <option value="{{ $zone->id }}"
                                                @if (in_array($zone->id, $zone_id)) selected @endif>
                                                {{ $zone->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Admin</td>
                                <td>
                                    <select class="form-select" wire:model="admin" disabled>
                                        <option value="">--Select Admin--</option>
                                        <option value="1" @if ($admin == 1) selected @endif>Yes
                                        </option>
                                        <option value="0" @if ($admin == 0) selected @endif>No
                                        </option>
                                    </select>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                </div>
            @endif
            {{-- 2nd part start  --}}
            @if ($tab == 2)
                <div class="row g-3 px-3">
                    <div class="col-12 table-responsive">
                        <table class="table tablecolunset">
                        <tbody>
                            <tr>
                                <td class="fw-bold">Firm Name</td>
                                <td>
                                    <input type="text" wire:model="firm_name" class="form-control"
                                        placeholder="Enter Firm Name Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">GST Number</td>
                                <td>
                                    <input type="text" wire:model="gst_num" class="form-control"
                                        placeholder="Enter GST Number Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dated</td>
                                <td>
                                    <input type="text" wire:model="dated" class="form-control"
                                        placeholder="Enter Dated Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Pan Number</td>
                                <td>
                                    <input type="text" wire:model="pan_num" class="form-control"
                                        placeholder="Enter Pan Number Here..." readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Select Organization</td>
                                <td>
                                    <select class="form-select" wire:model="orginization" disabled>
                                        <option value="1" @if ($orginization == 1) selected @endif>
                                            Active
                                        </option>
                                        <option value="0" @if ($orginization == 0) selected @endif>
                                            Inactive
                                        </option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Land</td>
                                <td>
                                    <div class="row g-0">
                                        <div class="form-check col-3">
                                            <input type="radio" class="form-check-input" id="own"
                                                name="land" wire:model="land" disabled>
                                            <label class="form-check-label" for="own">Own</label>
                                        </div>
                                        <div class="form-check col-3">
                                            <input type="radio" class="form-check-input" id="ranted"
                                                name="land" wire:model="land" disabled>
                                            <label class="form-check-label" for="ranted">Rented</label>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Shop/Office Address</td>
                                <td>
                                    <textarea type="text" wire:model="office_address" class="form-control"
                                        placeholder="Enter Shop/Office Address Here..." rows="3" readonly></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Delivery Address</td>
                                <td>
                                    <textarea type="text" wire:model="delivery_address" class="form-control"
                                        placeholder="Enter Delivery Address Here..." rows="3" readonly></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Associate Concern (If any)</td>
                                <td>
                                    <textarea type="text" wire:model="associate_concern" class="form-control"
                                        placeholder="Enter Associate Concern Here..." rows="3" readonly></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Business Description</td>
                                <td>
                                    <textarea type="text" wire:model="business_description" class="form-control"
                                        placeholder="Enter Business Description Here..." rows="3" readonly></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Mention Two Existing Companies/Distributors</td>
                                <td>
                                    <textarea class="form-control" id="exampleFormControlTextarea3" name="maximum_business"
                                        wire:model="maximum_business" rows="3" readonly></textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="row px-3">
                    <div class="col-12 table-responsive">
                        <table class="table tablecolunset">
                        <thead>
                            <tr>
                                <th scope="col">Year</th>
                                <th scope="col">Bussiness Turnover </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.0" readonly
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-3 year')); ?> -<?php echo date('Y', strtotime('-2 year')); ?> ">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.0"
                                        placeholder="Fill Bussiness Turnover " readonly></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.1" readonly
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-2 year')); ?> -<?php echo date('Y', strtotime('-1 year')); ?>">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.1"
                                        placeholder="Fill Bussiness Turnover "readonly></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" wire:model="year.2" readonly
                                        placeholder="Fill Bussiness Year <?php echo date('Y', strtotime('-1 year')); ?>-<?php echo date('Y'); ?> ">
                                </td>
                                <td><input type="text" class="form-control" wire:model="bussiness_turnover.2"
                                        placeholder="Fill Bussiness Turnover " readonly></td>
                            </tr>

                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="row px-3">
                    <div class="col-12 table-responsive">
                        <table class="table tablecolunset">
                        <thead>
                            <tr>
                                <th scope="col">Credit Details</th>
                                <th scope="col">Values</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Credit Days</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="credit_days"
                                        placeholder="Enter Credit Days" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">PDC Days</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="pdc_days"
                                        placeholder="Enter PDC Days" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Reason for Credit</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="reson_for_credit"
                                        placeholder="Enter Reason for Credit" readonly>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            @endif
            {{-- 2nd part end  --}}



            {{-- 3rd part  --}}
            @if ($tab == 3)
                <div class="row px-3 ">
                    <div class="col-12 table-responsive">
                        <table class="table tablecol">
                        <thead>
                            <tr>
                                <th scope="col">Bank Details</th>
                                <th scope="col">Values</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Bank Name</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="bank_name"
                                        placeholder="Enter Bank Name" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Branch Name</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="branch_name"
                                        placeholder="Enter Branch Name" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">City Name</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="city_name"
                                        placeholder="Enter City Name" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Bank Account No</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="bank_account_num"
                                        placeholder="Enter Bank Account No" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">IFSC Code</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="ifsc_code"
                                        placeholder="Enter IFSC Code" readonly>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            @endif
            {{-- 3rd part end  --}}
            @if ($tab == 4)
                <div class="row  px-3">
                    <div class="col-12 table-responsive">
                        <table class="table tablecol">
                        <thead>
                            <tr>
                                <th scope="col">Partner Details</th>
                                <th scope="col">Values</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Name</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="partner_name.0"
                                        placeholder="Enter Name" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Designation</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="partner_designation.0"
                                        placeholder="Enter Designation" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Residence Address</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="partner_address.0"
                                        placeholder="Enter Residence Address" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Residence Phone</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="partner_residence_phone.0"
                                        placeholder="Enter Residence Phone" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Mobile</td>
                                <td>
                                    <input type="number" class="form-control" wire:model="partner_mobile.0"
                                        placeholder="Enter Mobile" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Pan No</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="partner_pan_num.0"
                                        placeholder="Enter Pan Number" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Aadhar No</td>
                                <td>
                                    <input type="text" class="form-control" wire:model="partner_adhar_num.0"
                                        placeholder="Enter Aadhar Number" readonly>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Email</td>
                                <td>
                                    <input type="email" class="form-control" wire:model="partner_email.0"
                                        placeholder="Enter Email" readonly>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>
