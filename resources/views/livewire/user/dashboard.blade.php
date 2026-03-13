<div>
  <h6 class="mb-0 text-uppercase">Welcome, {{ ucwords(Auth::guard('web')->user()->name) }}</h6>
  <hr/>
 
  <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
    <div class="col">
        <a href="jobcard-product-stock">
      <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Job Card</p>
                      <h4 class="my-1 text-info">{{ $this->count_jobcard}}</h4>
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
                        <h4 class="my-1 text-info">{{$this->countin_transit}}</h4>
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
                      <h4 class="my-1 text-info">{{$this->count_deliver}}</h4>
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
    <a href="jobcard-product-stock-history">
    <div class="card radius-10 border-start border-0 border-3 border-info">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <p class="mb-0 text-secondary">Stocks</p>
                    <h4 class="my-1 text-info">{{$this->count_product_stocks}}</h4>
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

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
  <div class="col">
    <a href="complaint?status=2">
     <div class="card radius-10 border-start border-0 border-3 border-info">
          <div class="card-body">
              <div class="d-flex align-items-center">
                  <div>
                      <p class="mb-0 text-secondary">Complaints </p>
                      <h4 class="my-1 text-info">{{ $this->count_complaints}}</h4>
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
    <a href="pending-complaint">
    <div class="card radius-10 border-start border-0 border-3 border-info">
         <div class="card-body">
             <div class="d-flex align-items-center">
                 <div>
                     <p class="mb-0 text-secondary">Pending Dispatch</p>
                     <h4 class="my-1 text-info">{{ $this->complaintdispatch}}</h4>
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
    <a href="completed-complaint">
  <div class="card radius-10 border-start border-0 border-3 border-info">
       <div class="card-body">
           <div class="d-flex align-items-center">
               <div>
                   <p class="mb-0 text-secondary">Pending Complaint</p>
                   <h4 class="my-1 text-info">{{ $this->completedcomplaint}}</h4>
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

