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
                                    <td>Security</td>
                                    <td>{{$security}}</td>
                                </tr>
                                <tr>
                                    <td>MG Applicable</td>
                                    <td>{{$mgApplicable}}</td>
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
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"> Service Center Active</div>
        </div>
    </div>
    <div class="card">
        <div class="card-body orderPage">
            <ul class="nav nav-pills nav-pills-success mb-3 text-white navpillbagdes" role="tablist">
                <li class="nav-item holdOrder me-2 mb-2 mobilewidth"  role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 1) active @endif" wire:click="updateStatus(1)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                           <div class="tab-title">Pending
                            </div>
                                <span class="badge bg-dark">{{ $pending }}</span>
                        </div>
                    </a>
                </li>

                <li class="nav-item cancelOrder   me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link statusFilter @if($status == 2) active @endif" wire:click="updateStatus(2)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">In Active
                            </div>
                                <span class="badge bg-dark">{{ $inactive }}</span>
                        </div>
                    </a>
                </li>
                <li class="nav-item   deliverOrder me-2 mb-2 mobilewidth" role="presentation">
                    <a href="javascript:;" class="text-white nav-link @if($status == 3) active @endif" wire:click="updateStatus(3)">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="tab-title">Active
                            </div>
                                <span class="badge bg-dark">{{ $active }}</span>
                        </div>
                    </a>
                </li>
              
            </ul>
            @if (!empty($servicecenters) && $servicecenters->count())
                    <div class="table-responsive">
                        <table class="table table-bordered data-table order-table table-custom">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th> City </th>
                                    @if($status == 3) <th> Login Permission </th> @endif
                                    <th> Status </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($servicecenters as $index => $servicecenter)
                                    <tr class="@if($servicecenter->status == 0) holdOrder  @elseif($servicecenter->status == 2) deliverOrder @else cancelOrder  @endif text-white" 
                            style="cursor: pointer;" 
                           
                            onmouseover="this.classList.add('dt-highlight')" 
                            onmouseout="this.classList.remove('dt-highlight')">
                                        <td  wire:click="redirectToDetail({{ $servicecenter->id }})" >{{ $servicecenters->firstItem() + $index }}</td>
                                        <td  wire:click="redirectToDetail({{ $servicecenter->id }})" >{{ $servicecenter->name }}</td>
                                        <td  wire:click="redirectToDetail({{ $servicecenter->id }})" > {{ $servicecenter->email }} </td>
                                        <td  wire:click="redirectToDetail({{ $servicecenter->id }})" > {{ $servicecenter->City?->city_name }} </td>
                                        @if($status == 3) 
                                        <td class="text-center">
                                            <div class="form-check form-switch">
                                        <input class="form-check-input toggle-status" type="checkbox" 
                                               wire:change="toggleLogin({{ $servicecenter->id }}, {{ $servicecenter->login_on == 1 ? 0 : 1 }})" 
                                               {{ $servicecenter->login_on ? 'checked' : '' }}>
                                        <label class="form-check-label">
                                           
                                        </label>
                                    </div>
                                        </td>
                                        @endif
                                        <td>
                                        @if($servicecenter->status == '2')
                                            <span class="badge bg-success text-white">Accepted</span>
                                        @elseif($servicecenter->status == '0')
                                           <span class="badge bg-warning text-white">Pending</span>
                                        @else
                                           <span class="badge bg-danger text-white">Rejected</span>
                                        @endif
                                         
                                        <!--<a wire:click="showData({{ $servicecenter->id }})" class="btn btn-sm p-0"><i-->
                                        <!--    class="bx bx-show fs-4"></i></a>-->
                                        
                                        @if($status == 3)
                                            @if(!empty($servicecenter->ServiceJobcardProductStocks->servicecenter_id))
                                        <a href="{{ url('admin/service-center-product-history/' . $servicecenter->id) }}" class="text-white px-1">
                                                <i class="fa-solid fa-history fs-6"></i>
                                            </a>
                                            @endif
                                            <a href="javascript:void(0);" class="fs-6 text-white px-1"
                                                    wire:click="GeneratePassword({{ $servicecenter->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="GeneratePassword({{ $servicecenter->id }})">

                                                    <span class="" wire:loading.remove
                                                        wire:target="GeneratePassword({{ $servicecenter->id }})">
                                                       <i class="fadeIn animated bx bx-lock-alt"></i>
                                                    </span>

                                                    <span wire:loading wire:target="GeneratePassword({{ $servicecenter->id }})">
                                                        <i class="fas fa-spinner fa-spin"></i> Generating...
                                                    </span>
                                            </a>
                                            @endif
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
</div>
@section('footerscript')
    <script>
        console.log(window.Livewire);
        document.addEventListener('livewire:init', function() {
            // Initialize Select2
            $('.select2').select2();

            // Reinitialize Select2 when Livewire updates the component
        });


        Livewire.hook('morphed', (message, component) => {
            $('.select2').select2().on('change', function(e) {
                //console.log(e.target.value);
                const selectedValues = $(this).val();
                @this.set(e.target.dataset.property, selectedValues);
            });
        });
        
        
      
    </script>
@endsection
