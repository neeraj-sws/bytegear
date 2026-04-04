<?php

namespace App\Http\Controllers\Api\Distributer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\Distributor;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PrimaryActivity;
use App\Models\PrimaryOrder;
use App\Models\PrimaryOrderItem;
use App\Models\Product;
use App\Models\Scheme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UploadImage;
use Illuminate\Support\Facades\Log;

class DistributerController extends Controller
{
    public function cityName(): JsonResponse
    {
        $cities = City::all();
        if ($cities->isEmpty()) {
            return response()->json(['error' => 'No cities found'], 404);
        }
        return response()->json($cities);
    }

    public function userList(): JsonResponse
    {
 
        $userList = Customer::where('is_claim_user', 1)
            ->get(['id', 'full_name', 'phone']);

        if ($userList->isEmpty()) {
            return response()->json(['error' => 'No User found'], 404);
        }
        $filteredUserList = $userList->map(function ($user) {
            return [
                'id' => $user->id,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
            ];
        });

        return response()->json($filteredUserList);
    }

    public function productList($id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        return response()->json([
            'id' => $product->id,
            'product_name' => $product->product_name,
            'price' => $product->price,
            'quantity' => $product->quantity
        ]);
    }


    public function getDistributorDashboardData(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData instanceof \Illuminate\Http\JsonResponse) {
            $decodedData = $decodedData->getData(true); 
        }
        if (!isset($decodedData['status']) || $decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user_id = $decodedData['data']->data->id;

        // Get distributor data
        $distributor = Distributor::find($user_id);

        if (!$distributor) {
            return response()->json([
                "status" => 404,
                "message" => "Distributor not found",
                "data" => []
            ]);
        }

        $category = Category::find($distributor->category);

        if (!$category) {
            return response()->json([
                "status" => 404,
                "message" => "Category not found",
                "data" => []
            ]);
        }

        // Define the common conditions for orders
        $conditions = [
            'sales_person_id' => $distributor->id,
            'is_new' => 0,
            'is_assign' => 1,
            'is_approve' => 1,
        ];

        // Initialize variables
        $dispatchedOrderCount = $pendingOrderCount = $totalOrderCount = $holdOrderCount = $newOrderCount = 0;

        // Logic based on admin status
        if ($distributor->is_admin == 0) {
            $dispatchedOrderCount = Order::where('is_dispatch', 1)
                ->where('status', 0)
                ->where($conditions)
                ->count();

            $pendingOrderCount = Order::where('is_hold', 1)
                ->where('status', 0)
                ->where($conditions)
                ->count();

            $totalOrderCount = Order::where($conditions)->count();

            $holdOrderCount = Order::where('is_hold', 1)
                ->where('status', 0)
                ->where($conditions)
                ->count();

            $newOrderCount = Order::where('is_hold', 0)
                ->where('is_dispatch', 0)
                ->where('status', 0)
                ->where($conditions)
                ->count();
        } elseif ($distributor->is_admin == 1) {
            $dispatchedOrderCount = Order::where('is_dispatch', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();

            $holdOrderCount = Order::where('is_hold', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();

            $totalOrderCount = Order::where('sales_person_id', $distributor->id)->when($distributor->role == 0, function ($query) {
                                return $query->where('is_new', 0);
                            })
                            ->where($conditions)
                            ->count();

            $newOrderCount = Order::where('is_new', 0)
                ->where('is_dispatch', 0)
                ->where('is_hold', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();
        } else {
            $selected_admin = $distributor->selected_admin;

            $dispatchedOrderCount = Order::where('is_dispatch', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();

            $pendingOrderCount = Order::where('is_hold', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();

            $totalOrderCount = Order::where('sales_person_id', $distributor->id)
                ->where('is_new', '!=', 0)
                 ->where($conditions)
                ->count();

            $holdOrderCount = Order::where('is_hold', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                 ->where($conditions)
                ->count();

            $newOrderCount = Order::where('is_new', 0)
                ->where('is_assign', 1)
                ->where('status', 0)
                // ->where('sales_person_id', $distributor->id)
                ->where($conditions)
                ->count();
        }
        $order_data = [
            'totalOrder' => $totalOrderCount,
            'pendingOrder' => $holdOrderCount,
            'newOrder' => $newOrderCount,
            'dispatchedOrder' => $dispatchedOrderCount,
        ];

        return response()->json([
            'status' => 200,
            'message' => 'Data found.',
            'order' => [$order_data]
        ]);
    }
    
     



    // public function distributorZone_get(Request $request)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }

    //     $distributor_id = $decodedData['data']->data->id;

    //     $zones = DB::table('regional_zones')
    //         ->join('zone', 'zone.id', '=', 'regional_zones.zone_id')
    //         ->join('all_states', 'all_states.id', '=', 'regional_zones.state_id')
    //         ->join('all_cities', 'all_cities.id', '=', 'regional_zones.city_id')
    //         ->select(
    //             'regional_zones.*',
    //             'zone.title as zone_title',
    //             'all_states.state_title',
    //             'all_states.id as state_id',
    //             'all_cities.city_name',
    //             'all_cities.id as city_id',
    //             'zone.id as zone_id'
    //         )
    //         ->where('regional_zones.distributor_id', $distributor_id)
    //         ->get();

    //     if ($zones->isNotEmpty()) {
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Data is found.',
    //             'data' => $zones
    //         ]);
    //     } else {
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Data not found.',
    //             'zone' => null
    //         ]);
    //     }
    // }
    
      public function distributorZone_get(Request $request)
    {
        $user = getTokenInfo($request);
        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ], 401);
        }
        
        $distributor_id = $user['data']->data->id;

        $zone = DB::table('regional_zones')
            ->leftJoin('zone', 'zone.id', '=', 'regional_zones.zone_id')
            ->leftJoin('zone_city', 'zone_city.id', '=', 'regional_zones.city_id')
            ->leftJoin('all_states', 'all_states.id', '=', 'regional_zones.state_id')
            ->leftJoin('all_cities', 'all_cities.id', '=', 'regional_zones.city_id')
            ->select(
                'regional_zones.*',
                'zone.title',
                'all_states.state_title',
                'all_states.id as state_id',
                'all_cities.city_name',
                'all_cities.id as city_id',
                'zone.id as zone_id'
            )
            ->where('regional_zones.distributor_id', $distributor_id)
            ->get();

        if ($zone->isNotEmpty()) {
            return response()->json([
                'status' => 200,
                'message' => 'Data is found.',
                'data' => $zone
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Data not found.',
                'zone' => null
            ]);
        }
    }


    public function getdistschemes_get(Request $request)
    {
        $schemesData = Scheme::where('status', 1)->get();

        return response()->json([
            'status' => 200,
            'message' => 'Schemes Data.',
            'data' => $schemesData
        ]);
    }


    public function editPrimaryOrder_post(Request $request)
    {

        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $id = $request->input('order_id');
        $status = $request->input('status');

        if (empty($id) || empty($status)) {
            return response()->json([
                'status' => 401,
                'message' => 'Order id / Status is required',
                'data' => []
            ]);
        }

        $order = PrimaryOrder::find($id);
        if (!$order) {
            return response()->json([
                'status' => 404,
                'message' => 'Order not found',
                'data' => []
            ]);
        }

        $order->status = $status;
        $order->save();

 PrimaryActivity::create([
            'message' => $order->status == 1 ? 13 : 14,
            'date' => date('d-m-y H:i:s'),
            'order_id' => $id,
            'distributor_id' => $decodedData['data']->data->id ?? 0,
        ]);
        
        return response()->json([
            'status' => 200,
            'message' => 'Primary order updated successfully.',
            'data' => []
        ]);
    }

    // 2nd Phase 

    public function primaryOrder(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }

        $user_id = $decodedData['data']->data->id;

        $columns = [
            'distrbutor_orders.*',
            'distributor.full_name as distributorName',
            'distributor.phone',
            DB::raw('COUNT(distributor_order_item.id) as items'),
        ];

        // Fetch orders with joins
        $primaryOrder = PrimaryOrder::select($columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_order_item', 'distributor_order_item.order_code', '=', 'distrbutor_orders.code')
            ->where('distrbutor_orders.party_name', $user_id)
            ->groupBy('distrbutor_orders.id')
            ->orderBy('distrbutor_orders.date', 'ASC')
            ->get();

        //  echo '<pre>';print_R($primaryOrder);die;

        return response()->json([
            'status' => 200,
            'message' => 'data is found.',
            'order' => $primaryOrder

        ]);
    }


    public function primaryOrderItem(Request $request)
    {

        $code = request()->code;

        $primaryOrder = PrimaryOrder::with(['distributor', 'distributor'])
            ->where('code', $code)
            ->first();

        if ($primaryOrder) {
            // Map status to its corresponding name
            $statusNames = [
                0 => 'Unapproved',
                1 => 'Approved',
                2 => 'Pending',
                3 => 'Reject',
                5 => 'Completed',
            ];

            // Add status name to the order
            $primaryOrder->statusName = $statusNames[$primaryOrder->status] ?? 'Unknown';

            // Fetch order items along with products
            $orderItems = PrimaryOrderItem::with('product')
                ->where('order_code', $code)
                ->get();

            $items = $orderItems->map(function ($item) {
                return [
                    'item_id' => $item->id,
                    'order_code' => $item->order_code,
                    'item_name' => $item->product->model_num . ' | ' . $item->product->product_name . ' | MC' . $item->product->master_cartoon,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'tax' => $item->tex,
                ];
            });

            // Add items to primary order
            $primaryOrderArray = $primaryOrder->toArray();
            
            $order_data = [
                        'id' => $primaryOrder->id,
                        'distributorName' => $primaryOrder->distributor->full_name,
                        'paymentTerm' => $primaryOrder->payment_term,
                        'remark' => $primaryOrder->remark,
                        'dispachedDetails' => $primaryOrder->remark,
                        'items' => $items,
                        'phone' => $primaryOrder->distributor->phone,
                        'po_number' => $primaryOrder->po_number,
                        'amount' => $primaryOrder->amount,
                        'credit_days' => $primaryOrder->credit_days,
                        'created_at' => $primaryOrder->created_at->toDateTimeString(),
                        'status' => $primaryOrder->status ?? '',
                    ];
                    
            $primaryOrderArray['items'] = $items;

            // Return the response
            return response()->json([
                'status' => 200,
                'message' => 'Data found successfully.',
                'order' => $order_data,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Order not found.',
                'data' => [],
            ]);
        }
    }



    public function getDistributorOrder(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }

        $user_id = $decodedData['data']->data->id;
        $type = strtolower(trim($request->input('type')));
        $search = trim($request->input('search'));
        $last_id = trim($request->input('last_id'));


        // Retrieve distributor and category
        $distributor = Distributor::find($user_id);

        $category = Category::find($distributor->category);



        if (!$distributor || !$category) {
            return response()->json([
                'status' => 200,
                'message' => 'No data found',
                'order' => []
            ]);
        }

        // Define base conditions
        $query = Order::where('is_cancel', 0);

        // Add category-specific filters (if necessary)
        if ($distributor->role == 0) {
             $query->where('sales_person_id', $user_id)->where('is_new',0);
        } elseif ($distributor->role == 1) {
            $query->where('user_id', $user_id);
        }

        // Apply type-based filters
        $statusConditions = [
            'new-order' => ['is_dispatch' => 0, 'status' => 0, 'is_hold' => 0],
            'pending' => ['is_hold' => 1, 'status' => 0],
            'unassigned' => ['is_new' => 1, 'status' => 0],
            'dispatched' => ['is_dispatch' => 1, 'status' => 0],
            'delivery' => ['status' => 1]
        ];

        if (isset($statusConditions[$type])) {
            $query->where($statusConditions[$type]);
        }

        // Apply search filter
        if ($search) {
            $query->where('party_name', 'LIKE', "%$search%");
        }

        // Apply last ID condition (pagination)
        if ($last_id) {
            $query->where('id', '<', $last_id);
        }

        // Join related tables
        $orders = $query->with([
            // 'uploadImages',
            'distributor',
            // 'distributorAttachment'
        ])
            ->orderByDesc('id')
            ->get();

        //echo '<pre>';print_R($orders);die; 

        // Format order data
        $orderData = $this->formatOrderData($orders);



        // Return response
        return response()->json([
            'status' => 200,
            'message' => empty($orderData) ? 'No data found' : 'Data found',
            'order' => $orderData
        ]);
    }

    private function formatOrderData($orders)
    {
        $orderData = [];
        foreach ($orders as $order) {
            $items = OrderItem::where('order_code', $order->code)->get();
            $totalAmount = $items->sum(function ($item) {
                return $item->price * $item->quantity;
            });

            // Prepare file URLs
            $images = $this->prepareFiles($order->file, 'uploads/order/');
            $distributorFiles = $this->prepareFiles($order->distributorFile, 'uploads/order/');

            // Determine order status
            $orderStatus = $this->determineOrderStatus($order,true);

            // Add formatted order data
            $orderData[] = [
                'orderId' => $order->id,
                'partyName' => $order->party_name,
                'paymentTerm' => $order->payment_term,
                'dispatchedDetails' => $order->dispached,
                'deliveryRemark' => $order->delivery_remark,
                'remark' => $order->remark,
                'items' => $items->count(),
                'amount' => $totalAmount,
                'createdDate' => $order->created_at->format('Y-m-d H:i:s'),
                'city' => $order->city,
                'deliveryBoyName' => $order->deliveryBoy->full_name ?? '',
                'distributorName' => $order->distributor->full_name,
                'file' => $images,
                'pod' => $distributorFiles,
                'orderStatus' => $orderStatus
            ];
        }

        return $orderData;
    }

    private function prepareFiles($file, $path)
    {
        return $file ? url($path . $file) : null;
    }

    // private function determineOrderStatus($order)
    // {
    //     // Logic to determine order status
    //     $status = '';
    //     switch ($order->status) {
    //         case 0:
    //             $status = 'new-order';
    //             break;
    //         case 1:
    //             $status = 'completed';
    //             break;
    //         case 2:
    //             $status = 'pending';
    //             break;
    //         default:
    //             $status = 'Unknown';
    //             break;
    //     }
    //     return $status;
    // }

private function determineOrderStatus($order,$change)
    {
       if ($order->is_hold) return 'pending';
            if ($order->is_new) return 'unassigned';
            if ($order->is_dispatch) return $change ? 'dispatched' :'dispatch';
            if ($order->is_cancel) return 'cancelled';
            if ($order->status == 1) return 'delivered';
            if ($order->is_assign) return 'new-order';
            return '';
    }

    public function orderDetailForDistributor(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }

        $user_id = $decodedData['data']->data->id;
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return response()->json([
                "status" => 200,
                "message" => "Order ID is invalid",
                "data" => []
            ], 200);
        }

        $distributor = Distributor::find($user_id);

        if (!$distributor) {
            return response()->json([
                "status" => 200,
                "message" => "Distributor not found",
                "data" => []
            ], 200);
        }

        // Build query for orders
        $query = Order::query()
            ->select([
                'orders.*',
                'upload_images.file as orderFile',
                'distributor.full_name as salespersonName',
                'delivery_file.file as deliveryFile',
                'distuser.full_name as distributorName',
                'all_cities.city_name as cityName'
            ])
            ->leftJoin('upload_images', 'upload_images.id', '=', 'orders.file_id')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.distributor_id')
            ->leftJoin('distributor as distuser', 'distuser.id', '=', 'orders.sales_person_id')
            ->leftJoin('upload_images as delivery_file', 'delivery_file.id', '=', 'orders.delivery_file')
            ->leftJoin('all_cities', 'all_cities.id', '=', 'orders.city')
            ->where('orders.id', $orderId);

        if ($distributor->is_admin == 0) {
            $query->where('orders.sales_person_id', $user_id);
        }

        $order = $query->first();

        if (!$order) {
            return response()->json([
                "status" => 200,
                "message" => "Order ID is invalid",
                "data" => []
            ], 200);
        }

        // Fetch order items
        $items = OrderItem::with('product:id,product_name')
            ->where('order_code', $order->code)
            ->get();

        // Calculate total amount
        $totalAmount = $items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Prepare file URLs
        $orderFiles = $this->prepareFilesData($order->orderFile, 'uploads/order/');
        $deliveryFiles = $this->prepareFilesData($order->deliveryFile, 'uploads/order/');

        // Determine order status
        $orderStatus = $this->determineOrderStatus($order,false);

        // Get remark and reason
        $remark = $order->remark;
        // if ($order->is_hold == 1 || $order->is_cancel) {
        //     $orderReason = OrderReason::where('order_id', $order->id)->first();
        //     if ($orderReason) {
        //         $remark = $orderReason->reason;
        //     }
        // }

         $distributor_files = []; // Initialize an empty array

if (!empty($order->delivery_file)) {
    $fileIds = explode(',', $order->delivery_file); // Split file IDs if multiple
    $files = UploadImage::whereIn('id', $fileIds)->get(); // Fetch all files

    foreach ($files as $file) {
        $distributor_files[] = asset('uploads/order/' . $file->file);
    }
}

        $orderData = [
            'orderId' => $order->id,
            'partyName' => $order->party_name,
            'paymentTerm' => $order->payment_term,
            'dispachedDetails' => $remark,
            'deliveryRemark' => $order->delivery_remark,
            'remark' => $remark,
            'items' => $items->map(function ($item) {
                return [
                    'item_id' => $item->id,
                    'order_code' => $item->order_code,
                    'item_name' => $item->product->product_name ?? '',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ];
            }),
            'amount' => $totalAmount,
            'createdDate' => $order->created_at->format('Y-m-d H:i:s'),
            'city' => $order->city_name->city_name ?? '',
            'salespersonName' => $order->salespersonName,
            'file' => $orderFiles,
            'pod' => $distributor_files,
            'orderStatus' => $orderStatus,
            'phone' => $order->number,
            'distributorName' => $order->distributorName,
        ];

        return response()->json([
            'status' => 200,
            'message' => 'Data found.',
            'order' => $orderData
        ]);
    }

    private function prepareFilesData($files, $path)
    {
        if (!$files) {
            return [];
        }

        $fileArray = explode(',', $files);
        return array_map(function ($file) use ($path) {
            return url($path . $file);
        }, $fileArray);
    }


    public function getSuggestion(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }


        $user_id = $decodedData['data']->data->id;

        $columns = ['users.*', 'all_cities.city_name'];
        $query = Customer::select($columns)
            ->leftJoin('regional_zones', 'regional_zones.city_id', '=', 'users.city')
            ->leftJoin('all_cities', 'all_cities.id', '=', 'regional_zones.city_id')
            ->whereNotNull('users.full_name')
            ->where('users.is_claim_user', 1)
            ->where('users.status', 1)
            ->where('regional_zones.distributor_id', $user_id)
            ->groupBy('users.id');

        $parties = $query->get();

        if ($parties->count() > 0) {
            $data = [];
            foreach ($parties as $party) {
                $data[] = [
                    'id' => $party->id,
                    'party_name' => $party->full_name . ' - ' . $party->city_name,
                    'phone' => $party->phone,
                ];
            }

            $response = [
                "status" => 200,
                "message" => "Party Successfully",
                "data" => ['parties' => $data],
            ];

            return response()->json($response);
        }

        return response()->json([
            "status" => 404,
            "message" => "No parties found",
            "data" => [],
        ]);
    }
}
