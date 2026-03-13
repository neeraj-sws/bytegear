<div>
   <!-- (Modal) -->
    <div class="modal @if ($showModal) show @endif" tabindex="-1"
    style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Serial Number</h4>
                <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3 table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Fresh Product Serial No</th>
                            <th>Damage Product Serial No</th>
                            <th>In-transit Fresh Serial No</th>
                            <th>In-transit Damage Serial No</th>
                        </tr>
                    </thead>
                    <tbody>
                            @if(!empty($totalSerailNumbers))
                            @php
                                $rows = max(
                                    count($totalSerailNumbers['fresh_serials'] ?? []),
                                    count($totalSerailNumbers['damage_serials'] ?? []),
                                    count($totalSerailNumbers['intransacte_fresh_serials'] ?? []),
                                    count($totalSerailNumbers['intransacte_damage_serials'] ?? [])
                                );
                            @endphp
                        
                            @for ($i = 0; $i < $rows; $i++)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $totalSerailNumbers['fresh_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['damage_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['intransacte_fresh_serials'][$i] ?? '' }}</td>
                                    <td>{{ $totalSerailNumbers['intransacte_damage_serials'][$i] ?? '' }}</td>
                                </tr>
                            @endfor
                        @else
                            <tr>
                                <td colspan="4" class="text-center">No data found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>  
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
         <div class="breadcrumb-title" style="border: none;"> Service Center Detail</div>
      </div>
   </div>
   <div class="card shadow-none border radius-7">
      <div class="card-body">
         <div class="d-flex align-items-top justify-content-between flex-wrap">
            <div class="d-flex align-items-center mb-2">
               <div class="avatar avatar-xxl avatar-rounded border bg-light-primary text-primary border-primary me-3 flex-shrink-0">
                  <h6 class="mb-0 text-primary">{{ substr(strtoupper($serviceCenter->name), 0, 2) }}</h6>
               </div>
               <div>
                  <h5 class="mb-1">{{ $serviceCenter->name }}</h5>
                  <p class="mb-1"><i class="lni lni-phone me-1"></i>{{ $serviceCenter->phone }}</p>
                  <p class="mb-1"><i class="lni lni-envelope me-1"></i>{{ $serviceCenter->email }}</p>
                  <p class="mb-0"><i class="bx bx-map-alt me-1"></i>{{ $serviceCenter->City->city_name }}, {{ $serviceCenter->State->state_title }}
                  </p>
               </div>
            </div>
            <div class="d-flex  flex-column align-items-end justify-content-between">
               <a href="{{ route('admin.active.servicecenter') }}" class="btn btn-primary btn-sm" style="font-size:13px;"><i class="bx bx-arrow-back"></i> Back</a>
               @if($serviceCenter->status == '2')
               <span class="badge bg-success text-white fw-normal">Accepted</span>
               @elseif($serviceCenter->status == '0')
               <span class="badge bg-warning text-white fw-normal">Pending</span>
               @elseif($serviceCenter->status == 3)
               <span class="badge bg-danger text-white fw-normal">Rejected</span>
               @endif
               
                @if($serviceCenter->status == 1)
                <div class="d-flex gap-2">
                    <a wire:loading.remove wire:click="changeStatus({{ $serviceCenter->id }},3)"  
                       wire:target="changeStatus({{ $serviceCenter->id }},3)"
                       class="btn btn-outline-danger rounded-0 btn-sm">
                       Reject
                    </a>
            
                    <span wire:loading wire:target="changeStatus({{ $serviceCenter->id }},3)" 
                          class="spinner-border spinner-border-sm"></span>
                    
                    <a wire:loading.remove wire:click="changeStatus({{ $serviceCenter->id }},2)" 

                       wire:target="changeStatus({{ $serviceCenter->id }},2)"
                       class="btn btn-outline-primary rounded-0 btn-sm">
                       Accept
                    </a>
            
                    <span wire:loading wire:target="changeStatus({{ $serviceCenter->id }},2)" 
                          class="spinner-border spinner-border-sm"></span>
                          </div>
            @endif
            </div>
         </div>
      </div>
   </div>
   <div class="row">
      <div class="col-lg-4">
         <div class="card shadow-none border radius-7">
            <div class="card-body">
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Request Details
               </h6>
               <div class="border-bottom mb-3 pb-2">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Date</p>
                     <p class="mb-0 text-dark"> 
                        {{ \Carbon\Carbon::parse($serviceCenter->date)->format('d M Y h:i A') }}
                     </p>
                  </div>
                  @if($serviceCenter->request_type)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Request Type	</p>
                     <p class="mb-0 text-dark"> 
                        {{ $serviceCenter->request_type }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->request_by)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Request By	</p>
                     <p class="mb-0 text-dark"> 
                        {{ $serviceCenter->request_by }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->amsEmailId)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">AMS Email Id	</p>
                     <p class="mb-0 text-dark"> 
                        {{ $serviceCenter->amsEmailId }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->security)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Security</p>
                     <p class="mb-0 text-dark"> 
                        {{ $serviceCenter->security }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->mgApplicable)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">MG Applicable</p>
                     <p class="mb-0 text-dark"> 
                        {{ $serviceCenter->mgApplicable }}
                     </p>
                  </div>
                  @endif
               </div>
               @if($serviceCenter->requisitionNumber || $serviceCenter->aspName || $serviceCenter->proprietorName || $serviceCenter->pinCode)
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Company Information 
               </h6>
               <div class="border-bottom mb-3 pb-2">
                  @if($serviceCenter->requisitionNumber)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Requisition Number</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->requisitionNumber }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->aspName)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">ASP Name</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->aspName }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->proprietorName)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Proprietor Name</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->proprietorName }}
                     </p>
                  </div>
                  @endif
                  @if($serviceCenter->pinCode)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Pin Code</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->pinCode }}
                     </p>
                  </div>
                  @endif
               </div>
               @endif
               @if($registrationProfile->registrationAddress)
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Registration Address of Company
               </h6>
               <div class="border-bottom mb-3 pb-2">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->registrationAddress }}
                     </p>
                  </div>
               </div>
               @endif
               @if($registrationProfile->icpEmailID)
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Contact Information
               </h6>
               <div class="mb-3 pb-2">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">ICP E-mail ID</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->icpEmailID }}
                     </p>
                  </div>
               </div>
               @endif
            </div>
         </div>
         <!--[if BLOCK]><![endif]--><!--[if ENDBLOCK]><![endif]-->
      </div>
      <div class="col-lg-8">
         <div class="card shadow-none border radius-7">
            <div class="card-body">
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Bank Information
               </h6>
               <div class="border-bottom mb-3 pb-2">
                @if($registrationProfile->bankName)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Bank Name</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->bankName }}
                     </p>
                  </div>
                  @endif
                  @if($registrationProfile->bankAcNo)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Bank A/C No</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->bankAcNo }}
                     </p>
                  </div>
                    @endif
                  @if($registrationProfile->bankAccHolderName)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Bank A/C Holder Name</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->bankAccHolderName }}
                     </p>
                  </div>
                    @endif
                  @if($registrationProfile->ifscCode)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">IFSC Code</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->ifscCode }}
                     </p>
                  </div>
                  @endif
                  @if ($registrationProfile->gstImage?->file)
                  @php
                  $fileUrl = asset($registrationProfile->gstImage->file);
                  $extension = strtolower(pathinfo($registrationProfile->gstImage->file, PATHINFO_EXTENSION));
                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                  $pdfExtensions = ['pdf'];
                  @endphp
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-1 text-secondary">GST File</p>
                     @if (in_array($extension, $imageExtensions))
                     <a href="{{ $fileUrl }}" class="position-relative" download>
                     <i class="lni lni-download donloadIcon"></i>
                     <img src="{{ $fileUrl }}" alt="GST Document" style="max-width: 100px; max-height: 100px; display:block; margin-bottom: 5px;">
                     </a>
                     @else
                     <!-- Other files -->
                     <a href="{{ $fileUrl }}" download class="text-dark btn btn-outline-dark btn-sm">
                     <i class="lni lni-download"></i> Download File
                     </a>
                     @endif
                  </div>
                  @endif
               </div>
               @if($registrationProfile->aadharNo || $registrationProfile->panNo)
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Identification Details
               </h6>
               <div class="border-bottom mb-3 pb-2">
                   @if ($registrationProfile->panNo)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">PAN No.</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->panNo }}
                     </p>
                  </div>
                  @endif
                  @if ($registrationProfile->fileImage?->file)
                  @php
                  $fileUrl = asset($registrationProfile->fileImage->file);
                  $extension = strtolower(pathinfo($registrationProfile->fileImage->file, PATHINFO_EXTENSION));
                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                  $pdfExtensions = ['pdf'];
                  @endphp
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-1 text-secondary">Pan Card File</p>
                     @if (in_array($extension, $imageExtensions))
                     <a href="{{ $fileUrl }}" class="position-relative" download>
                     <i class="lni lni-download donloadIcon"></i>
                     <img src="{{ $fileUrl }}" alt="Pan Card" style="max-width: 100px; max-height: 100px; display:block; margin-bottom: 5px;">
                     </a>
                     @else
                     <!-- Other files -->
                     <a href="{{ $fileUrl }}" download class="text-dark btn btn-outline-dark btn-sm">
                     <i class="lni lni-download"></i> Download File
                     </a>
                     @endif
                  </div>
                  @endif
                  @if($registrationProfile->aadharNo)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Aadhar No.</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->aadharNo }}
                     </p>
                  </div>
                  @endif
                  @if ($registrationProfile->adharImage?->file)
                  @php
                  $fileUrl = asset($registrationProfile->adharImage->file);
                  $extension = strtolower(pathinfo($registrationProfile->adharImage->file, PATHINFO_EXTENSION));
                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                  $pdfExtensions = ['pdf'];
                  @endphp
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-1 text-secondary">Adhar File</p>
                     @if (in_array($extension, $imageExtensions))
                     <a href="{{ $fileUrl }}" class="position-relative" download>
                     <i class="lni lni-download donloadIcon"></i>
                     <img src="{{ $fileUrl }}" alt="Adhar Card" style="max-width: 100px; max-height: 100px; display:block; margin-bottom: 5px;">
                     </a>
                     @else
                     <!-- Other files -->
                     <a href="{{ $fileUrl }}" download class="text-dark btn btn-outline-dark btn-sm">
                     <i class="lni lni-download"></i> Download File
                     </a>
                     @endif
                  </div>
                  @endif
               </div>
               @endif
               @if($registrationProfile->landlordName || $registrationProfile->landlordAdharImage?->file)
               <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Property Details
               </h6>
               <div class="pb-2">
                   @if($registrationProfile->landlordName)
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-0 text-secondary">Landlord Name</p>
                     <p class="mb-0 text-dark"> 
                        {{ $registrationProfile->landlordName }}
                     </p>
                  </div>
                  @endif
                  @if ($registrationProfile->landlordAdharImage?->file)
                  @php
                  $fileUrl = asset($registrationProfile->landlordAdharImage->file);
                  $extension = strtolower(pathinfo($registrationProfile->landlordAdharImage->file, PATHINFO_EXTENSION));
                  $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                  $pdfExtensions = ['pdf'];
                  @endphp
                  <div class="d-flex align-items-center justify-content-between mb-2">
                     <p class="mb-1 text-secondary">Landlord Adhar File</p>
                     @if (in_array($extension, $imageExtensions))
                     <a href="{{ $fileUrl }}" class="position-relative" download>
                     <i class="lni lni-download donloadIcon"></i>
                     <img src="{{ $fileUrl }}" alt="Landlord Adhar" style="max-width: 100px; max-height: 100px; display:block; margin-bottom: 5px;">
                     </a>
                     @else
                     <!-- Other files -->
                     <a href="{{ $fileUrl }}" download class="text-dark btn btn-outline-dark btn-sm">
                     <i class="lni lni-download"></i> Download File
                     </a>
                     @endif
                  </div>
                  @endif
               </div>
               @endif
            </div>
         </div>
      </div>
      @if (!empty($productstocks) && $productstocks->count())
      <div class="card">
      <div class="card-body">
       <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-4 mt-1">Stocks Report</h5>
      <a href="javascript:void(0);" wire:click="exportData" class="btn btn-success px-2 rounded-2 fs-14"><i class="fa-solid fa-file-excel"></i> Export Excel
                  <i class="spinner-border spinner-border-sm" wire:loading="" wire:target="exportData"></i>
                  </a>
                 </div>
      <div class="table-responsive">
         <table class="table table-bordered data-table">
            <thead>
               <tr>
                  <th rowspan="2">#</th>
                  <th rowspan="2">Product</th>
                  <th rowspan="2">Total Quantity</th>
                  <th colspan="2">Current Stock</th>
                  <th colspan="2">In Transit</th>
                  <th rowspan="2">Serial Number</th>
               </tr>
               <tr>
                  <th>Fresh</th>
                  <th>Damage</th>
                  <th>Fresh</th>
                  <th>Damage</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($productstocks as $index => $productstock)
               <tr>
                  <td>{{$loop->iteration}}</td>
                  <td> 
                     {{$productstock['product_name']}}  
                  </td>
                  <td>    
                     @php
                     $total = $productstock['admin_fresh'] + $productstock['admin_damage'] + $productstock['intransacte_fresh'] + $productstock['intransacte_damage'];
                     echo $total;
                     @endphp
                  </td>
                  <td>  {{ $productstock['admin_fresh'] }} </td>
                  <td> {{ $productstock['admin_damage'] }} </td>
                  <td>  {{ $productstock['intransacte_fresh'] }} </td>
                  <td> {{ $productstock['intransacte_damage'] }} </td>
                  <td>
                     @if ($productstock['unknown_serial_number'] == 0)
                     <a href="javascript:void(0)" class="btn btn-sm btn-info text-white px-2" wire:click="showSerialNumber({{$productstock['product_id']}})" ><i class="fa-solid fa-eye"></i></a>
                     @else
                     <span class="badge bg-primary">No Serial Number</span>
                     @endif
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
      </div>
      @endif
   </div>
   </div>
   
   </div>
   
</div>
</div>