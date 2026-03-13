<div>

    <div class="content-header">
        <div class="row">
            <div class="col-lg-12">
                <div class="container-fluid px-2">
                    <div class="card mt-2">
                        <div class="card-body d-flex justify-content-between">
                            <div class="d-flex">
                                <h4 class="mb-0">User Detail- #{{$id}}</h4>
                            </div>
                            <a href="{{route('erp.claim_user')}}"
                                class="btn btn-primary btn-sm d-flex align-items-center"><i
                                    class="bx bx-arrow-back "></i> Back</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card mt-2">
                                <div class="card-body">
                                    <table class="table table-bordered mt-2 datecreate">
                                        <tbody>
                                            <tr>
                                                <td colspan="2" class="text-start py-3">
                                                    <b class="bg-primary text-white p-1 px-2 rounded-3">
                                                        Created Date: {{$claim->created_at}}
                                                    </b>
                                                </td>
                                                <td class="text-start py-3 w-25">
                                                   <a wire:click='store'
                                                      class="mx-2 btn @if($claim->is_verify == 0) btn-primary @else btn-danger @endif btn-sm d-flex align-items-center w-50">
                                                      <i class="bx bx-user"></i> @if($claim->is_verify == 0) Verify @else UnVerify @endif
                                             </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Full Name</th>
                                                <td>{{$claim->full_name?? 'NA'}}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Phone Number</th>
                                                <td>{{$claim->phone?? 'NA'}}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Email</th>
                                                <td>{{ $claim->email ?? 'NA' }}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">City</th>
                                                <td>{{ $claim->cityName->city_name ?? 'NA' }}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">State</th>
                                                <td>{{ $claim->stateName->state_title ?? 'NA' }}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Address</th>
                                                <td>{{ $claim->address ?? 'NA' }}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Banifaciery Name</th>
                                                <td>{{$claim->banifaciery_name ?? 'NA'}}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Account No</th>
                                                <td>{{$claim->account_no ?? 'NA'}}</td>
                                            </tr>
                                            <tr>
                                                <th style="text-align:left;">Ifsc Code</th>
                                                <td>{{$claim->ifsc_code ?? 'NA'}}</td>
                                            </tr>
                                            
                                             <tr>
                                                <th style="text-align:left;">Shop Image</th>
                                                <td>
                                                    <a href="{{ asset('uploads/users/'.$claim->chaqueImage->file)}}" download>
                                                    <img class="img-fluid w-25" src="{{ asset('uploads/users/'.$claim->shopImage->file)}}" />
                                                    </a>
                                                    </td>
                                            </tr>
                                            
                                             <tr>
                                                <th style="text-align:left;">Chaque Image</th>
                                                <td>
                                                    <a href="{{ asset('uploads/users/'.$claim->chaqueImage->file)}}" download>
                                                        <img class="img-fluid w-25" src="{{ asset('uploads/users/'.$claim->chaqueImage->file)}}" />
                                                    </a>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>