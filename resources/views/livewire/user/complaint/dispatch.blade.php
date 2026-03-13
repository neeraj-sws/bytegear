
   <div class="modal @if ($showModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showModal) block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="store">
                    <div class="modal-header">
                        <h4 class="modal-title">Dispatch</h4>
                        <button type="button" class="btn-close" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        @csrf
                        <div class="row">
                            <!-- Tranject Id -->
                            <div class="mb-3 col-lg-6">
                                <label for="tranjectDetails" class="form-label">Transit Id</label>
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
                                <label for="dateOfDispach" class="form-label">Date Of Dispatch</label>
                                <div class="input-group">
                                    <input type="date" class="form-control" id="dateOfDispach"
                                        placeholder="Date Of Dispatch" wire:model.defer="dateOfDispach">
                                </div>
                                @error('dateOfDispach')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Bill No. Of Dispatch -->
                            <div class="mb-3 col-lg-6">
                                <label for="billNoDispach" class="form-label">Bill No. Of Dispatch</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="billNoDispach"
                                        placeholder="Bill No. Of Dispatch" wire:model.defer="billNoDispach">
                                </div>
                                @error('billNoDispach')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Courier Name -->
                            <div class="mb-3 col-lg-6">
                                <label for="currierName" class="form-label">Courier Name</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="currierName"
                                        placeholder="Courier Name" wire:model.defer="currierName">
                                </div>
                                @error('currierName')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-8 mt-3">
                                <div class="form-group">    
                                <label class="form-label">Choose File</label>             
                                <input type="file"  class="form-control" id="icon"  wire:model="icon"   accept="image/*"  /> 
                                </div>
                            </div>
                            <div class="col-4 mt-3"> 
                                @if(!empty($iconName))
                                    <img class="img-fluid mt-4" src="{{ asset($iconName) }}" width="100px" height="100px">
                                @endif
                            </div>
                                @error('icon') <span class="text-danger error">{{ $message }}</span> @enderror
                            </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                    </div>
            </div>
            </form>
        </div>
    </div>
