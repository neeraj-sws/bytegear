<div>
    <!-- (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">

                    <button type="button" class="btn-close" wire:click="$set('showModal', false)" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <td>label</td>
                                    <td>
                                        Value
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>State</td>
                                    <td>{{$state_id}}</td>
                                </tr>
                                <tr>
                                    <td>City</td>
                                    <td>{{$city_id}}</td>
                                </tr>
                                <tr>
                                    <td>Name</td>
                                    <td>{{$name}}</td>
                                </tr>
                                <tr>
                                    <td>Date</td>
                                    <td>{{$date}}</td>
                                </tr>
                                <tr>
                                    <td>Request Type</td>
                                    <td>{{$request_type}}</td>
                                </tr>
                                <tr>
                                    <td>Request By</td>
                                    <td>{{$request_by}}</td>
                                </tr>
                                <tr>
                                    <td>ICP Email Id</td>
                                    <td>{{$icpEmailID}}</td>
                                </tr>
                                <tr>
                                    <td>AMS Email Id</td>
                                    <td>{{$amsEmailId}}</td>
                                </tr>
                                <tr>
                                    <td><label for="requisitionNumber">Requisition Number</label></td>
                                    <td>{{$requisitionNumber}}</td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="requestDate">Request Date</label></td>
                                    <td>{{$requestDate}}</td>
                                </tr> --}}
                                <tr>
                                    <td><label for="aspName">ASP Name</label></td>
                                    <td>{{$aspName}}</td>
                                </tr>
                                <tr>
                                    <td><label for="proprietorName">Proprietor Name</label></td>
                                    <td>{{$proprietorName}}</td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="fatherHusbandName">Father/Husband Name</label></td>
                                    <td>{{$fatherHusbandName}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="partnerName">Partner Name (In case of Partnership)</label></td>
                                    <td>{{$partnerName }}</td>
                                </tr> --}}
                                <tr>
                                    <td><label for="registrationAddress">Registration Address of Company</label></td>
                                    <td>{{$registrationAddress}}</td>
                                </tr>
                                <tr>
                                    <td><label for="pinCode">Pin Code</label></td>
                                    <td>{{$pinCode}}</td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="telephoneNo">Telephone No.</label></td>
                                    <td>{{$telephoneNo}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="referBy">Refer By</label></td>
                                    <td>{{$referBy}}</td>
                                </tr> --}}
                                <tr>
                                    <td><label for="icpEmailID">ICP E-mail ID</label></td>
                                    <td>{{$icpEmailID}}</td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="asmEmailID">ASM E-mail ID</label></td>
                                    <td>{{$asmEmailID}}</td>
                                </tr> --}}
                                <tr>
                                    <td><label for="panNo">PAN No.</label></td>
                                    <td>{{$panNo}}</td>
                                </tr>
                                <tr>
                                    <td><label for="aadharNo">Aadhar No.</label></td>
                                    <td>{{$aadharNo}}</td>
                                </tr>
                                <tr>
                                    <td><label for="landlordName">Landlord Name</label></td>
                                    <td>{{$landlordName}}</td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="landlordAddress">Landlord Residence/Address</label></td>
                                    <td>{{$landlordAddress}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="gstNo">GST No</label></td>
                                    <td>{{$gstNo}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="compositeGSTIN">Composite GSTIN</label></td>
                                    <td>{{$compositeGSTIN}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="gstCertificate">GST Certificate</label></td>
                                    <td>{{$gstCertificate}}</td>
                                </tr> --}}
                                <tr>
                                    <td colspan="2"><h3 class="my-2 fw-bold mt-3">Business Details</h3></td>
                                </tr>
                                {{-- <tr>
                                    <td><label for="companyType">Company Type</label></td>
                                    <td>{{$companyType}}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <td><label for="yearsSinceEstablishment">No. of Years Since Establishment</label></td>
                                    <td>{{$yearsSinceEstablishment}}</td>
                                </tr> --}}
                                <tr>
                                    <td><label for="bankName">Bank Name</label></td>
                                    <td>{{$bankName}}</td>
                                </tr>
                                <tr>
                                    <td><label for="bankAcNo">Bank A/C No</label></td>
                                    <td>{{$bankAcNo}}</td>
                                </tr>
                                <tr>
                                    <td><label for="bankAccHolderName">Bank A/C Holder Name</label></td>
                                    <td>{{$bankAccHolderName}}</td>
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">IFSC Code</label></td>
                                    <td>{{$ifscCode}}</td>
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">Attachment Agreement Image</label></td>
                                <td>
                                    
                                    @if ($agreementImage) 
                                        <a href="{{ asset($agreementImage) }}" download>  
                                                <i class="lni lni-download" ></i>
                                        </a> 
                                    @endif
                                </td>
                                    
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">Pan Card Image</label></td>
                                <td>
                                    
                                    @if ($pancardImage) 
                                        <a href="{{ asset($pancardImage) }}" download>  
                                                <i class="lni lni-download" ></i>
                                        </a> 
                                    @endif
                                </td>
                                    
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">GST Image</label></td>
                                <td>
                                    
                                    @if ($gstImage) 
                                        <a href="{{ asset($gstImage) }}" download>  
                                                <i class="lni lni-download" ></i>
                                        </a> 
                                    @endif
                                </td>
                                    
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">Adhar Image</label></td>
                                <td>
                                    
                                    @if ($adharImage) 
                                        <a href="{{ asset($adharImage) }}" download>  
                                                <i class="lni lni-download" ></i>
                                        </a> 
                                    @endif
                                </td>
                                    
                                </tr>
                                <tr>
                                    <td><label for="ifscCode">Landlord Adhar Image</label></td>
                                <td>
                                    
                                    @if ($landlordAdharImage) 
                                        <a href="{{ asset($landlordAdharImage) }}" download>  
                                                <i class="lni lni-download" ></i>
                                        </a> 
                                    @endif
                                </td>
                                    
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                        data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    @if ($isEdit)
        <livewire:admin.service-center.creat-service-center-controller :type="$isEdit ? 1 : 0" :edit-id="$editId" />
    @else
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"> Service Center In-Active</div>
        </div>
    </div>
        <div class="card">
            <div class="card-body ">
                @if (!empty($servicecenters) && $servicecenters->count())
                        <div class="table-responsive">
                            <table class="table table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Registration Number</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th> City </th>
                                        <th> Resend Email </th>
                                        <th> Status </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($servicecenters as $index => $servicecenter)
                                        <tr>
                                            <td>{{ $servicecenters->firstItem() + $index }}</td>
                                            <td>{{ $servicecenter->CsProfile?->unique_id }}</td>
                                            <td>{{ $servicecenter->name }}</td>
                                            <td> {{ $servicecenter->email }} </td>
                                            <td> {{ $servicecenter->City?->city_name }} </td>
                                            <td class="text-center">
                                                <span wire:loading.remove wire:target="resindEmail({{ $servicecenter->id }})" >
                                                    <a wire:click="resindEmail({{ $servicecenter->id }})" class="btn btn-sm p-0">
                                                        <i class="fadeIn animated bx bx-mail-send"></i>
                                                    </a>
                                                </span> <span wire:loading wire:target="resindEmail({{ $servicecenter->id }})" class="spinner-border spinner-border-sm"></span>
                                            </td>
                                            <td>
                                                @if($servicecenter->status == 1)
                                                    <a wire:loading.remove wire:click="changeStatus({{ $servicecenter->id }},3)"  
                                                       wire:target="changeStatus({{ $servicecenter->id }},3)"
                                                       class="btn btn-outline-danger rounded-0">
                                                       Reject
                                                    </a>
                                            
                                                    <span wire:loading wire:target="changeStatus({{ $servicecenter->id }},3)" 
                                                          class="spinner-border spinner-border-sm"></span>
                                                    
                                                    <a wire:loading.remove wire:click="changeStatus({{ $servicecenter->id }},2)" 
    
                                                       wire:target="changeStatus({{ $servicecenter->id }},2)"
                                                       class="btn btn-outline-primary rounded-0">
                                                       Accept
                                                    </a>
                                            
                                                    <span wire:loading wire:target="changeStatus({{ $servicecenter->id }},2)" 
                                                          class="spinner-border spinner-border-sm"></span>
                                            
                                                @elseif($servicecenter->status == 3)
                                                    <span class="badge bg-danger text-white">Rejected</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a wire:click="edit({{ $servicecenter->id }})" class="btn btn-sm p-0"><i
                                                        class="bx bxs-edit"></i> <span class="small"></span></a>
                                                <a wire:click="showData({{ $servicecenter->id }})" class="btn btn-sm p-0"><i
                                                        class="lni lni-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="pagination-wrapper">
                                {{ $servicecenters->links() }}
                            </div>
                        </div>
                @else
                    <div class="my-2">
                        <div class="alert alert-info">No In-Actice Service Center found!</div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
