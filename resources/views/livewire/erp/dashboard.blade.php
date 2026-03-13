<div>
    <!--Admin  Dashboard-->

    <!--{{ Auth::guard('erp')->user()->name }}-->
    <!--<a href="{{route('erp.logout')}}">Logout</a>-->

 <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <div class="card radius-10 w-100  mt-3">
        <div class="card-body">
            <div class="row">
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10  newOrder mb-0">
                        <div class="card-body">
                            <a href="#" wire:click.prevent="$set('status', 1)" class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white">Unassign</p>
                                    <h4 class="my-1 text-white">{{ $unassign }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/unassigned_order.png') }}"
                                        class="iconimages" alt="Unassigned Order">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10 dispatchOrder mb-0">
                        <div class="card-body">
                            <a href="#" wire:click.prevent="$set('status', 2)" class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white">Approved</p>
                                    <h4 class="my-1 text-white">{{ $appproved }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/order_dispatched.png') }}"
                                        class="iconimages dispatch" alt="Dispatch Orders">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10 holdOrder mb-0">
                        <div class="card-body">
                            <a href="#" wire:click.prevent="$set('status', 3)" class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white">Pending</p>
                                    <h4 class="text-white my-1">{{ $pending }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/pending_order.png') }}" class="iconimages"
                                        alt="Pending Orders">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10 deliverOrder mb-0">
                        <div class="card-body ">
                            <a href="#" wire:click.prevent="$set('status', 5)" class="d-flex align-items-center ">
                                <div>
                                    <p class="mb-0 text-white">Deliver</p>
                                    <h4 class="my-1 text-white">{{ $deliver }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/order_deliver.png') }}"
                                        class="iconimages deliver" alt="Deliver Orders">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10 cancelOrder mb-0">
                        <div class="card-body ">
                            <a href="#" wire:click.prevent="$set('status', 4)" class="d-flex align-items-center ">
                                <div>
                                    <p class="mb-0 text-white">Cancel</p>
                                    <h4 class="my-1 text-white">{{ $cancel }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/cancel_order.png') }}" class="iconimages"
                                        alt="Cancel Orders" style="height:40px">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-sm-4 mb-sm-3 mb-2">
                    <div class="card radius-10 bg-primary mb-0">
                        <div class="card-body ">
                            <a href="{{route('erp.orders')}}" class="d-flex align-items-center ">
                                <div>
                                    <p class="mb-0 text-white">Total</p>
                                    <h4 class="my-1 text-white">{{ $total }}</h4>
                                </div>
                                <div class="text-white ms-auto font-35 icon">
                                    <img src="{{ asset('assets/images/icons/orders.png') }}" class="iconimages"
                                        alt="Orders">
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <div class="card mt-4">
        <div class="card-body ">
        @if (!empty($orders) && $orders->count())
        
            <div class="table-responsive table-container">
                <table class="table table-bordered data-table order-table table-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Party</th>
                            <th>Payment Terms</th>
                            <th>Dispatched Details</th>
                            <th>Sales Person</th>
                            <th>Distributor</th>
                            <th>Status</th>
                            <th>Item Count</th>
                            <th>Create Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $index => $order)
                        @php
                        $status_data = getOrderStatus($order);
                        @endphp
                        <tr class="{{ $status_data['row_class'] }} text-white" style="cursor: pointer;"
                            wire:click="redirectToDetail({{ $order->id }})"
                            onmouseover="this.classList.add('dt-highlight')"
                            onmouseout="this.classList.remove('dt-highlight')">
                            <td>{{ $orders->firstItem() + $index }}</td>
                            <td>

                                {{$order->party_name}} <br> <i class="fa fa-phone" aria-hidden="true"></i>
                                {{$order->number}} <br><i class="fa-solid fa-city"></i> {{
                                @$order->city_name->city_name}}

                            </td>
                            <td>{{ $order->payment_term }}</td>
                            <td>{{ !empty($order->dispached)? $order->dispached : 'NA' }}</td>
                            <td>{{ !empty($order->salesPerson)? $order->salesPerson->full_name : 'NA' }}</td>
                            <td>{{ !empty($order->distributor)? $order->distributor->full_name : 'NA' }}</td>
                            <td>
                                <span class=" "><b>{{ $status_data['status_label'] }}</b></span>
                            </td>
                            <td class="text-center">{{ !empty($order->order_item)?
                                App\Models\OrderItem::where('order_code',$order->code)->count() : 'NA' }}</td>
                            <td>{{ formatDate($order->created_at) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <div class="pagination-wrapper">
                {{ $orders->links() }} <!-- Correct pagination links -->
            </div>
        
        @else
        <div class="my-2">
            <div class="alert alert-info">No Orders found!</div>
        </div>
        @endif
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.addEventListener('new-order-received', (event) => {
            const order = event.detail[0].order;
            const audio = new Audio('/audio/Iphone Notification Tone.mp3');
            audio.play();
            setTimeout(() => {
                alert('A new order has been received from\n \nParty: ' + order.party_name + '\nContact Number: ' + order.number + '\n\nPlease review the details in the order management system.');
            }, 100);
        });

    });
</script>