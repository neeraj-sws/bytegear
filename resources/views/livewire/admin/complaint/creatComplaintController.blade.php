<div>
    <div class="container">
        <div class="card">
            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'store' }}">
                <div class="card-body  position-relative">
                    <div class="row mb-3">
                        <div class="col-md-4 my-2">
                            <label for="ServiceCenter" class="form-label">Service Center</label>
                            <select class="form-select"  wire:model="serviceCenter_id">
                                <option value=""> Select Service Center </option>
                                @foreach($serviceCenters  as $serviceCenter)
                                <option value="{{$serviceCenter->id}}"> {{$serviceCenter->name}} </option>
                                @endforeach
                            </select> 
                            @error('serviceCenter_id')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="jobSheetDate" class="form-label">JobSheet Date</label>
                            <input type="date" class="form-control" id="jobSheetDate" name="jobSheetDate"
                                value="" wire:model="jobSheetDate">
                            @error('jobSheetDate')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="serialNo" class="form-label">Serial No</label>
                            <input type="text" class="form-control" id="serialNo" name="serialNo"
                                wire:model="serialNo">
                            @error('serialNo')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="modelAsPerInvoice" class="form-label">Model As Per Invoice</label>
                            <input type="text" class="form-control" id="modelAsPerInvoice" name="modelAsPerInvoice"
                                wire:model="modelAsPerInvoice">
                            @error('modelAsPerInvoice')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="invoiceNo" class="form-label">Invoice No</label>
                            <input type="text" class="form-control" id="invoiceNo" name="invoiceNo"
                                wire:model="invoiceNo">
                            @error('invoiceNo')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="invoiceDate" class="form-label">Invoice Date</label>
                            <input type="date" class="form-control" id="invoiceDate" name="invoiceDate"
                                wire:model="invoiceDate">
                            @error('invoiceDate')
                                <span class="text-danger error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="inWarranty" class="form-label">In Warranty</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="inWarrantyYes" name="inWarranty"
                                        value="yes" wire:model="inWarranty">
                                    <label class="form-check-label" for="inWarrantyYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="inWarrantyNo" name="inWarranty"
                                        value="no" wire:model="inWarranty">
                                    <label class="form-check-label" for="inWarrantyNo">No</label>
                                </div>
                                @error('inWarranty')
                                    <span class="text-danger error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="manualJobSheet" class="form-label">Manual JobSheet</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="manualJobSheetYes"
                                        name="manualJobSheet" value="yes" wire:model="manualJobSheet">
                                    <label class="form-check-label" for="manualJobSheetYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="manualJobSheetNo"
                                        name="manualJobSheet" value="no" wire:model="manualJobSheet">
                                    <label class="form-check-label" for="manualJobSheetNo">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <label class="form-label">Condition</label>
                            <div class="d-flex">
                                <div class="form-check mx-2">
                                    <input class="form-check-input" type="radio" id="condition1" name="condition"
                                        onclick="chageDamagedProduct(this,'repair')" value="repair"
                                        wire:model="condition">
                                    <label class="form-check-label" for="condition1">Repair</label>
                                </div>
                                <div class="form-check mx-2">
                                    <input class="form-check-input" type="radio" id="condition2" name="condition"
                                        onclick="chageDamagedProduct(this,'td')" value="td"
                                        wire:model="condition">
                                    <label class="form-check-label" for="condition2">TD</label>
                                </div>
                                <div class="form-check mx-2">
                                    <input class="form-check-input" type="radio" id="condition3" name="condition"
                                        onclick="chageDamagedProduct(this,'doa')" value="doa"
                                        wire:model="condition">
                                    <label class="form-check-label" for="condition3">DOA</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="reason" class="form-label">Product Name</label>
                            <input type="text" class="product_name text-success form-control" value=""
                                wire:model="productName">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="reason" class="form-label">Product Code</label>
                            <input type="text" class="product_code text-success form-control" value=""
                                wire:model="productCode">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="reason" class="form-label">As Per System Warranty exp. Date</label>
                            <input type="month" class="expireDate text-danger form-control" value=""
                                wire:model="expDate">
                        </div>
                        <div class="col-md-6 resonTD my-2 d-none">
                            <label for="reason" class="form-label">Reason</label>
                            <select class="form-select" id="reason" name="reason" wire:model="reason">
                                <option value="product_damaged">Product Damaged</option>
                            </select>
                        </div>
                        <div class="col-md-6 reasonDoa my-2 d-none">
                            <label for="reason" class="form-label">Reason</label>
                            <select class="form-select" id="reason" name="reason" wire:model="reason">
                                <option value="product_damaged">Product Damaged</option>
                                <option value="equipment_completely_dead" class="pro">Equipment Completely Dead
                                </option>
                                <option value="product_damaged" class="pro">Some function not working properly
                                </option>
                                <option value="product_damaged" class="pro">Performance not upto standard</option>
                                <option value="product_damaged" class="pro">Some component / part Not Working
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6 my-2">
                            <label for="stickerDate" class="form-label">Sticker Date</label>
                            <input type="month" class="form-control" id="stickerDate" name="stickerDate"
                                wire:model="stickerDate">
                        </div>
                        <div class="col-md-6 my-2">
                            <label for="warrantyRemark" class="form-label">Warr Remark</label>
                            <input type="text" class="form-control" id="warrantyRemark" name="warrantyRemark"
                                wire:model="warrantyRemark">
                        </div>
                        {{-- <div class="col-md-12 my-2">
                        <label for="customerApproved" class="form-label">Customer Approved</label>
                        <input type="checkbox" class="form-check-input" id="customerApproved"
                            name="customerApproved">
                    </div> --}}
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p class="text-primary bg-white rounded mb-0">Problem Details</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 my-2">
                            <label for="tableReplacement" class="form-label">Table Replacement</label>
                            <select class="form-select" id="tableReplacement" name="tableReplacement"
                                wire:model="tableReplacement">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-none my-2">
                            <label for="productCondition" class="form-label">Product</label>
                            <select class="form-select" id="productCondition" name="productCondition"
                                wire:model="productCondition">
                                <option value="4">HARD DISK</option>
                            </select>
                        </div>

                        <div class="col-md-4 my-2">
                            <label for="printRemark" class="form-label">Print Remark</label>
                            <input type="text" class="form-control" id="printRemark" name="printRemark"
                                wire:model="printRemark">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="internalRemark" class="form-label">Internal Remark</label>
                            <input type="text" class="form-control" id="internalRemark" name="internalRemark"
                                wire:model="internalRemark">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <p class="text-primary bg-white mb-0 rounded" style="margin-top: 30px !important;">
                                Customer
                                Details</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 my-2">
                            <label for="customerDetails" class="form-label">Search Customer</label>
                            <input type="text" class="form-control" id="searchCustomer" name="searchCustomer"
                                wire:model="searchCustomer">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="customerDetails" class="form-label">Enter Search String</label>
                            <input type="text" class="form-control" id="enterSearchString"
                                name="enterSearchString" wire:model="enterSearchString">
                        </div>

                        <div class="col-md-4 my-2">
                            <label for="customerType" class="form-label">Customer Type</label>
                            <select class="form-select" id="customerType" name="customerType"
                                wire:model="customerType">
                                <option value="customer">Customer</option>
                                <option value="distributor">Distributor</option>
                                <option value="dealer">Dealer</option>
                            </select>
                        </div>
                        <div class="col-md-3 my-2">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                wire:model="name">
                        </div>
                        <div class="col-md-3 my-2">
                            <label for="mobile" class="form-label">Mobile</label>
                            <input type="text" class="form-control" id="mobile" name="mobile"
                                wire:model="mobile">
                        </div>
                        <div class="col-md-3 my-2">
                            <label for="address" class="form-label">Landline/Alternate No.</label>
                            <input type="text" class="form-control" id="altltdno" name="altltdno"
                                wire:model="altltdno">
                        </div>

                        <div class="col-md-3 my-2">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address"
                                wire:model="address">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="address" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email"
                                wire:model="email">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="receiveType" class="form-label">Receive Type</label>
                            <select class="form-select" id="receiveType" name="receiveType"
                                wire:model="receiveType">
                                <option value="walkin">Walkin</option>
                                <option value="courier">Courier</option>
                            </select>
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="pinCode" class="form-label">PinCode</label>
                            <input type="text" class="form-control" id="pinCode" name="pinCode"
                                wire:model="pinCode">
                        </div>

                        <div class="col-md-4 my-2">
                            <label for="selectEngineer" class="form-label">Select Engineer</label>
                            <input type="text" class="form-control" id="selectEngineer" name="selectEngineer"
                                wire:model="selectEngineer">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="engMobileNo" class="form-label">Eng. Mobile No</label>
                            <input type="text" class="form-control" id="engMobileNo" name="engMobileNo"
                                wire:model="engMobileNo">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="remark" class="form-label">Remark</label>
                            <input type="text" class="form-control" id="remark" name="remark"
                                wire:model="remark">
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="software" class="form-label">Software</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="softwareYes" name="software"
                                        value="yes" wire:model="software">
                                    <label class="form-check-label" for="softwareYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="softwareNo" name="software"
                                        value="no" wire:model="software">
                                    <label class="form-check-label" for="softwareNo">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 my-2">
                            <label for="adjustment" class="form-label">Adjustment</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="adjustmentYes"
                                        name="adjustment" value="yes" wire:model="adjustment">
                                    <label class="form-check-label" for="adjustmentYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="adjustmentNo"
                                        name="adjustment" value="no" wire:model="adjustment">
                                    <label class="form-check-label" for="adjustmentNo">No</label>
                                </div>
                            </div>
                        </div>


                    </div>
                    {{-- <div class="row mt-2 mb-3">
                    <div class="col-6">
                        <div class="row">
                            <div class="col-md-9" id="product_image">
                                <label for="Outletname" class="form-label">Product Image</label>
                                <div class="custom-file">
                                    <input type="hidden" name="image_path" value="uploads/complaints/">
                                    <input type="hidden" name="image_name" value="image">
                                    <input type="file" class="custom-file form-control" name="image"
                                        onchange="upload_image($(form),'http://127.0.0.1:8000/imagesave','image','product_file_id');return false;"
                                        accept=".jpg,.jpeg,.png">
                                    <input type="hidden" name="product_file_id" id="product_file_id"
                                        value="">
                                    <i class="image_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                        style="display:none;"></i>
                                    <label id="lblErrorMessageBannerImage" style="color:red"></label>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3" id="product_image_view">
                                <img src="" id="image_prev" class="img-thumbnail h-50" alt=""
                                    width="100" style="display:none">
                                <label id="lblErrorMessageBannerImage" style="color:red"></label>
                            </div>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="row">
                            <div class="col-md-9" id="product_bill_image">
                                <label for="Outletname" class="form-label">Product Bill Image</label>
                                <div class="custom-file">
                                    <input type="hidden" name="imageBill_path" value="uploads/complaints/">
                                    <input type="hidden" name="imageBill_name" value="imageBill">
                                    <input type="file" class="custom-file form-control" name="imageBill"
                                        onchange="upload_image($(form),'http://127.0.0.1:8000/imagesave','imageBill','product_bill_file_id');return false;"
                                        accept=".jpg,.jpeg,.png">
                                    <input type="hidden" name="product_bill_file_id" id="product_bill_file_id"
                                        value="">
                                    <i class="image_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                        style="display:none;"></i>
                                    <label id="lblErrorMessageBannerImage" style="color:red"></label>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3" id="product_image_bill_view">
                                <img src="" id="imageBill_prev" class="img-thumbnail h-50" alt=""
                                    width="100" style="display:none">
                                <label id="lblErrorMessageBannerImage" style="color:red"></label>
                            </div>
                        </div>
                    </div>
                    <div class="col-6  d-none" id="defect_image">
                        <div class="row">
                            <div class="col-md-9 mt-3">
                                <label for="Outletname" class="form-label">Defect Image</label>
                                <div class="custom-file">
                                    <input type="hidden" name="imageDefect_path" value="uploads/complaints/">
                                    <input type="hidden" name="imageDefect_name" value="imageDefect">
                                    <input type="file" class="custom-file form-control" name="imageDefect"
                                        onchange="upload_image($(form),'http://127.0.0.1:8000/imagesave','imageDefect','product_defect_file_id');return false;"
                                        accept=".jpg,.jpeg,.png">
                                    <input type="hidden" name="product_defect_file_id" id="product_defect_file_id"
                                        value="">
                                    <i class="image_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                        style="display:none;"></i>
                                    <label id="lblErrorMessageBannerImage" style="color:red"></label>
                                </div>
                            </div>
                            <div class="col-md-3 mt-3">
                                <img src="" id="imageDefect_prev" class="img-thumbnail h-50" alt=""
                                    width="100" style="display:none">
                                <label id="lblErrorMessageBannerImage" style="color:red"></label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3 d-none" id="defect_video">
                        <label for="Outletname" class="form-label">Defect Video</label>
                        <div class="custom-file">
                            <input type="hidden" name="videoDefect_path" value="uploads/complaints/videos/">
                            <input type="hidden" name="videoDefect_name" value="videoDefect">
                            <input type="file" class="custom-file form-control" name="videoDefect"
                                onchange="upload_video($(form),'http://127.0.0.1:8000/videosave','videoDefect','product_defect_video_id');return false;"
                                accept=".mp4,.avi,.mov,.mkv">
                            <input type="hidden" name="product_defect_video_id" id="product_defect_video_id"
                                value="">
                            <i class="video_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw"
                                style="display:none;"></i>
                            <label id="lblErrorMessageVideo" style="color:red"></label>
                        </div>
                    </div>
                </div> --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="finalOutcome" class="form-label">Final Outcome</label>
                            <select class="form-select" id="finalOutcome" name="finalOutcome" wire:model="finalOutcome">
                                <option value="repaired">Repaired</option>
                                <option value="returnWithoutRepair">Return Without Repair (RWR)</option>
                                <option value="pendingForReplacement">Pending For Replacement</option>
                            </select>
                        </div>
                    </div>
                    <div class="row my-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <button type="submit" class="btn btn-primary ">
                                        {{ $isEdit ? 'Update' : 'Create' }}
                                        <i class="spinner-border spinner-border-sm" wire:loading></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
