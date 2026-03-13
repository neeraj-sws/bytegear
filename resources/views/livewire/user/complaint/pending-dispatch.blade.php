 <div class="modal @if ($showModal) show @endif" tabindex="-1"
     style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <form
                 wire:submit.prevent="@if ($showReplacement) store @elseif($RWR) storeRWR  @elseif($ShowCreditNotes)  storeCreditNotes  @endif">
                 <div class="modal-header">
                     <h4 class="modal-title">
                         @if ($showReplacement)
                         Replacement
                         @elseif($RWR)
                         RWR
                         @elseif($ShowCreditNotes)
                         Credit Notes
                         @endif
                     </h4>
                     <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                         data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body py-3">
                     @csrf
                     <div class="row g-3">
                         @if ($showReplacement)
                         <div class="col-md-6">
                             <div class="form-group">
                                 <label class="form-label">Complaint Number</label>
                                 <input type="text" wire:model="complaintNumber" class="form-control" readonly>
                             </div>
                             @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span> @enderror
                         </div>

                         <div class="col-md-6">
                             <div class="form-group">
                                 <label class="form-label">Product Name<sup class="text-danger">*</sup></label>
                                 <input type="text" wire:model="defectiveproduct" class="form-control" readonly>
                             </div>
                             @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span> @enderror
                         </div>
                         @if ($isSerialNumber)
                         <div class="col-md-12">
                             <div class="form-group">
                                 <label class="form-label">Org Serial Number</label>
                                 <textarea class="form-control" wire:model="defectiveSerialNumber" id="" readonly rows="3">{{$defectiveSerialNumber}}</textarea>
                             </div>
                             @error('defectiveproduct') <span class="text-danger error">{{ $message }}</span> @enderror
                         </div>
                         @else
                         <div class="col-md-12">
                             <input type="text" class="form-control" wire:model="defectiveSerialNumber" readonly>
                         </div>
                         @endif


                         @if ($isSerialNumber)
                         <div class="col-md-12">
                             <div class="form-group mb-3">
                                 <label for="file" class="form-label">Serial Number<sup class="text-danger">*</sup></label>
                                 <!--<input type="file" id="file" wire:model="serialNoFile" class="form-control">-->
                                 <select class="form-select" wire:model="serialNoFile">
                                     <option value="">Select Serial Number </option>
                                     @foreach($selectreplacenos as $productSerialNumber)
                                     <option value="{{ $productSerialNumber->serial_number }}">{{ $productSerialNumber->serial_number }}</option>
                                     @endforeach
                                 </select>
                                 @error('serialNoFile') <span class="error text-danger">{{ $message }}</span> @enderror
                             </div>
                         </div>
                         @else
                         <div class="col-md-12">
                             <div class="form-group mb-3 d-none">
                                 <input type="text" class="form-control" wire:model="unknownSerialQty" placeholder="Enter Unknown Serial Number Qty" value="1">

                             </div>
                         </div>
                         @endif


                         <div class="row">
                             <!-- Tranject Id -->
                             <div class="mb-3 col-lg-6 d-none">
                                 <label for="tranjectDetails" class="form-label">Transit Id<sup class="text-danger">*</sup></label>
                                 <div class="input-group">
                                     <input type="text" class="form-control" id="tranjectDetails"
                                         placeholder="Transit Id" wire:model.defer="tranjectId">
                                 </div>
                                 @error('tranjectId')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                             </div>

                             <!-- Date Of Dispatch -->
                             <div class="mb-3 col-lg-6">
                                 <label for="dateOfDispach" class="form-label">
                                     Date Of Dispatch<sup class="text-danger">*</sup>
                                 </label>
                                 <div class="input-group">
                                     <input type="date"
                                         class="form-control"
                                         id="dateOfDispach"
                                         placeholder="Date Of Dispatch"
                                         wire:model.defer="dateOfDispach"

                                         min="{{ now()->toDateString() }}">
                                 </div>
                                 @error('dateOfDispach')
                                 <span class="text-danger">{{ $message }}</span>
                                 @enderror
                             </div>



                             <div class="col-md-6 mb-3">
                                 <label for="receiveType" class="form-label">Receive Type <sup class="text-danger">*</sup> </label>
                                 <select class="form-select" wire:model.live="receiveType">
                                     <option value="">Select Receive Type</option>
                                     <option value="walkin">Walkin</option>
                                     <option value="courier">Courier</option>
                                 </select>
                                 @error('receiveType')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             <!-- Courier Name -->

                             @if($receiveType == 'walkin')
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label class="form-label">
                                         OTP <sup class="text-danger">*</sup>
                                         <b>
                                             <a href="javascript:void(0)"
                                                 wire:click="resendOTP('{{ $complaintNumber }}')"
                                                 wire:loading.attr="disabled" wire:target="resendOTP"
                                                 class="text-primary">

                                                 <span wire:loading.remove wire:target="resendOTP">
                                                     {{ $OTPText }}
                                                 </span>

                                                 <span wire:loading wire:target="resendOTP">
                                                     Sending...
                                                 </span>
                                             </a>
                                         </b>
                                     </label>
                                     <input type="text" wire:model="otp" class="form-control">
                                     <small>Customer Number - {{ $this->coustomerNumber }}</small>
                                 </div>
                                 @error('otp')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             <div class="col-md-6">
                                 <label for="selectEngineer" class="form-label">Name<sup class="text-danger">*</sup></label>
                                 <input type="text" class="form-control" wire:model="walkinName">
                                 @error('walkinName')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             <div class="col-md-6">
                                 <label class="form-label">Phone Number<sup class="text-danger">*</sup></label>
                                 <input type="text" class="form-control" wire:model="walkinNumber" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)">
                                 @error('walkinNumber')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             @elseif($receiveType == 'courier')
                             <div class="col-md-6">
                                 <label for="selectEngineer" class="form-label">Courier<sup class="text-danger">*</sup></label>
                                 <input type="text" class="form-control" wire:model="courierName">
                                 @error('courierName')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             <div class="col-md-6">
                                 <label class="form-label">Docket Number<sup class="text-danger">*</sup></label>
                                 <input type="text" class="form-control" wire:model="docketNumber">
                                 @error('docketNumber')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                             @endif
                             <!-- Bill No. Of Dispatch -->
                             <div class="mb-3 col-lg-6 d-none">
                                 <label for="billNoDispach" class="form-label">Bill No. Of Dispatch</label>
                                 <div class="input-group">
                                     <input type="text" class="form-control" id="billNoDispach"
                                         placeholder="Bill No. Of Dispatch" wire:model.defer="billNoDispach">
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-8 mt-3">
                                 <div class="form-group">
                                     <label class="form-label">Choose File</label>
                                     <input type="file" class="form-control" id="icon" wire:model="icon" accept="image/*" />
                                 </div>
                             </div>
                             <div class="col-4 mt-3">
                                 @if(!empty($iconName))
                                 <img class="img-fluid mt-4" src="{{ asset($iconName) }}" width="100px" height="100px">
                                 @endif
                             </div>
                             @error('icon') <span class="text-danger error">{{ $message }}</span> @enderror
                         </div>

                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary"
                                 wire:click="$set('showModal', false)" data-bs-dismiss="modal">Cancel</button>
                             <button type="submit" class="btn btn-primary">
                                 {{ $isEdit ? 'Update' : 'Create' }}
                                 <i class="spinner-border spinner-border-sm" wire:loading></i>
                             </button>
                         </div>
                         @elseif($RWR)
                         <div class="{{ $receiveType == "walkin" ? 'col-md-6' :  'col-md-12'}}">
                             <label for="receiveType" class="form-label">Receive Type <sup class="text-danger">*</sup> </label>
                             <select class="form-select" wire:model.live="receiveType">
                                 <option value="">Select Receive Type</option>
                                 <option value="walkin">Walkin</option>
                                 <option value="courier">Courier</option>
                             </select>
                             @error('receiveType')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>

                         @if($receiveType == 'walkin')
                         <div class="col-md-6">
                             <label class="form-label">
                                 OTP <sup class="text-danger">*</sup>
                                 <b>
                                     <a href="javascript:void(0)"
                                         wire:click="resendOTP('{{ $complaintNumber }}')"
                                         wire:loading.attr="disabled" wire:target="resendOTP"
                                         class="text-primary">

                                         <span wire:loading.remove wire:target="resendOTP">
                                             {{ $OTPText }}
                                         </span>

                                         <span wire:loading wire:target="resendOTP">
                                             Sending...
                                         </span>
                                     </a>
                                 </b>
                             </label>
                             <input type="text" class="form-control" wire:model="otp"
                                 oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6)">
                             <small>Customer Number - {{ $this->coustomerNumber }}</small>
                             @error('otp')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>
                         <div class="col-md-6">
                             <label for="selectEngineer" class="form-label">Name<sup class="text-danger">*</sup></label>
                             <input type="text" class="form-control" wire:model="walkinName">
                             @error('walkinName')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>
                         <div class="col-md-6">
                             <label class="form-label">Phone Number<sup class="text-danger">*</sup></label>
                             <input type="text" class="form-control" wire:model="walkinNumber" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)">
                             @error('walkinNumber')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>
                         @elseif($receiveType == 'courier')
                         <div class="col-md-6">
                             <label for="selectEngineer" class="form-label">Courier<sup class="text-danger">*</sup></label>
                             <input type="text" class="form-control" wire:model="courierName">
                             @error('courierName')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>
                         <div class="col-md-6">
                             <label class="form-label">Docket Number<sup class="text-danger">*</sup></label>
                             <input type="text" class="form-control" wire:model="docketNumber">
                             @error('docketNumber')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>
                         @endif
                         <div class="col-md-12">
                             <div class="form-group">
                                 <label class="form-label">Remark<sup class="text-danger">*</sup></label>
                                 <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" wire:model="RwrRemark"></textarea>
                             </div>
                             @error('RwrRemark') <span class="text-danger error">{{ $message }}</span> @enderror
                         </div>

                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary"
                                 wire:click="$set('showModal', false)" data-bs-dismiss="modal">Cancel</button>
                             <button type="submit" class="btn btn-primary">
                                 {{ $isEdit ? 'Update' : 'Create' }}
                                 <i class="spinner-border spinner-border-sm" wire:loading></i>
                             </button>
                         </div>

                         @elseif($ShowCreditNotes)

                         <div class="col-12 my-2">
                             <div class="form-group">
                                 <label class="form-label">
                                     Choose File <sup class="text-danger">*</sup>
                                     <div wire:loading wire:target="creditNoteFile" class="text-sm text-muted mt-1">
                                         Uploading...
                                     </div>
                                     @if ($creditNoteFileUrl)
                                     <a href="{{ asset($creditNoteFileUrl?->file) }}" download target="_blank"
                                         class="text-primary fw-bold">
                                         ⬇ Download Uploaded File
                                     </a>
                                     @endif
                                 </label>
                                 <input type="file" class="form-control" wire:model="creditNoteFile"
                                     accept="image/*,application/pdf" />
                                 @error('creditNoteFile')
                                 <span class="text-danger error">{{ $message }}</span>
                                 @enderror
                             </div>
                         </div>
                         <div class="col-md-12">
                             <div class="form-group">
                                 <label class="form-label">Remark </label>
                                 <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" wire:model="RwrRemark"></textarea>
                             </div>
                             @error('RwrRemark')
                             <span class="text-danger error">{{ $message }}</span>
                             @enderror
                         </div>

                         <div class="modal-footer">
                             <button type="button" class="btn btn-secondary"
                                 wire:click="$set('showModal', false)" data-bs-dismiss="modal">Cancel</button>
                             <button type="submit" class="btn btn-primary">
                                 {{ $isEdit ? 'Update' : 'Create' }}
                                 <i class="spinner-border spinner-border-sm" wire:loading></i>
                             </button>
                         </div>
                         @endif

                     </div>

                 </div>
             </form>
         </div>
     </div>
 </div>