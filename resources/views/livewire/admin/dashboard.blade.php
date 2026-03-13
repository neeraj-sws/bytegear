<div>
  @if (session()->has('message'))
  <div class="alert alert-success">{{ session('message') }}</div>
@endif
  <h6 class="mb-0 text-uppercase">Welcome, {{ ucwords(Auth::guard('admin')->user()->name) }}</h6>
  <hr/>
  <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
    <div class="col">
      <a href="jobcard-product-stock">
      <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Job Card</p>
                      <h4 class="my-1 text-info">{{ $count_jobcard}}</h4>
                      <p class="mb-0 font-13"></p>
                  </div>
                  <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                  </div>
              </div>
          </div>
      </div>
    </a>
  </div>
    <div class="col">
      <a href="In-transit-jobcard-product-stock-history">
        <div class="card radius-10 border-start border-0 border-3 border-info">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">In-Transit</p>
                        <h4 class="my-1 text-info">{{$countin_transit}}</h4>
                        <p class="mb-0 font-13"></p>
                    </div>
                    <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                    </div>
                </div>
            </div>
        </div>
      </a>
    </div>
    <div class="col">
      <a href="deliver-jobcard-product-stock-history">
      <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Deliver</p>
                      <h4 class="my-1 text-info">{{$count_deliver}}</h4>
                      <p class="mb-0 font-13"></p>
                  </div>
                  <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                  </div>
              </div>
          </div>
      </div>
    </a>
  </div>

<div class="col d-none">
  <a href="{{route('admin.all.jobcard.history')}}">
  <div class="card radius-10 border-start border-0 border-3 border-info">
      <div class="card-body">
          <div class="d-flex align-items-center">
              <div>
                  <p class="mb-0 text-secondary">Stock History Fresh</p>
                  <h4 class="my-1 text-info">{{$product_stock_fresh}}</h4>
                  <p class="mb-0 font-13"></p>
              </div>
              <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
              </div>
          </div>
      </div>
  </div>
</a>
</div>
<div class="col d-none">
  <a href="{{route('admin.all.jobcard.history')}}">
  <div class="card radius-10 border-start border-0 border-3 border-info">
      <div class="card-body">
          <div class="d-flex align-items-center">
              <div>
                  <p class="mb-0 text-secondary">Stock History Damage</p>
                  <h4 class="my-1 text-info">{{$product_stocks_Damage}}</h4>
                  <p class="mb-0 font-13"></p>
              </div>
              <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
              </div>
          </div>
      </div>
  </div>
</a>
</div>
</div>

<h6 class="mb-0 text-uppercase">Service Center</h6>
<hr/>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
  <div class="col">
    <a href="service-center">
     <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Enrollment Pending</p>
                      <h4 class="my-1 text-info">{{ $count_servicecenter}}</h4>
                      <p class="mb-0 font-13"></p>
                  </div>
                  <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                  </div>
              </div>
          </div>
      </div>
    </a>
  </div>
  
  <div class="col d-none">
    <a href="active-service-center">
    <div class="card radius-10 border-start border-0 border-3 border-info">
         <div class="card-body">
             <div class="d-flex align-items-center">
                 <div>
                     <p class="mb-0 text-secondary">Active Service Center</p>
                     <h4 class="my-1 text-info">{{ $servicecenter_active}}</h4>
                     <p class="mb-0 font-13"></p>
                 </div>
                 <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                 </div>
             </div>
         </div>
     </div>
    </a>
 </div>
 
 <div class="col d-none">
  <a href="In-active-service-center">
  <div class="card radius-10 border-start border-0 border-3 border-info">
       <div class="card-body">
           <div class="d-flex align-items-center">
               <div>
                   <p class="mb-0 text-secondary">In-Active Service Center</p>
                   <h4 class="my-1 text-info">{{ $servicecenter_inactive}}</h4>
                   <p class="mb-0 font-13"></p>
               </div>
               <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
               </div>
           </div>
       </div>
   </div>
  </a>
</div>
</div>

<h6 class="mb-0 text-uppercase">Complaint</h6>
<hr/>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
  <div class="col">
    <a href="complaints?status=2">
     <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Complaint</p>
                      <h4 class="my-1 text-info">{{ $count_complaints}}</h4>
                      <p class="mb-0 font-13"></p>
                  </div>
                  <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                  </div>
              </div>
          </div>
      </div>
    </a>
  </div>
  
  <div class="col d-none">
    <a href="td-doa-complaints">
    <div class="card radius-10 border-start border-0 border-3 border-info">
         <div class="card-body">
             <div class="d-flex align-items-center">
                 <div>
                     <p class="mb-0 text-secondary">Td/Doa Complaint</p>
                     <h4 class="my-1 text-info">{{ $count_complainttd}}</h4>
                     <p class="mb-0 font-13"></p>
                 </div>
                 <div class="widgets-icons-2 rounded-circle bg-gradient-scooter text-white ms-auto"><i class="bx bxs-cart"></i>
                 </div>
             </div>
         </div>
     </div>
    </a>
 </div>
 
 
</div>
 
 
</div>

