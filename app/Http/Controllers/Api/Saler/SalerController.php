<?php

namespace App\Http\Controllers\Api\Saler;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Category;
use App\Models\City;
use App\Models\Customer;
use App\Models\Distributor;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RegionalZone;
use App\Models\SiteSetting;
use App\Models\SalesTarget;
use App\Models\Target;
use App\Models\Tour;
use App\Models\TourCity;
use App\Models\Activity;
use App\Models\TourDetail;
use App\Models\UploadImage;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;



class SalerController extends Controller
{

    public function getOrder(Request $request)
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
        $type = $request->input('type');
        $search = $request->input('search');
        $last_id = $request->input('last_id');

        $distributor = Distributor::find($user_id);
        if (!$distributor) {
            return response()->json(['status' => 401, 'message' => 'Access denied']);
        }
        
        $where = '';
    if ($type) {
        $typeStatus = strtolower($type);
        
        // switch ($typeStatus) {
        //     case 'pending':
        //         $where = 'AND orders.is_hold = 1 AND orders.status = 0';
        //         break;
        //     case 'unassigned':
        //         $where = 'AND orders.is_new = 1 AND orders.status = 0';
        //         break;
        //     case 'dispatched':
        //         $where = 'AND orders.is_dispatch = 1 AND orders.status = 0';
        //         break;
        //     case 'delivery':
        //         $where = 'AND orders.status = 1';
        //         break;
        //     case 'cancel':
        //         $where = 'AND orders.is_cancel = 1';
        //         break;
        //     default:
        //         $where = '';
        //         break;
        // }
        switch ($typeStatus) {
            case 'pending':
                $where = 'orders.is_hold';
                break;
            case 'unassign':
                $where = 'orders.is_new';
                break;
            case 'dispatch':
                $where = 'orders.is_dispatch';
                break;
            case 'delivery':
                $where = 'orders.status';
                break;
            case 'cancel':
                $where = 'orders.is_cancel';
                break;
                case 'assign':
                $where = 'orders.is_approve';
                break;
            default:
                $where = '';
                break;
        }
    }
    $searchCondition = $search ? "AND orders.party_name LIKE '%$search%'" : '';
        $orders = Order::with('items')
            // ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->select('orders.*', 'distributor.full_name as distributorName')
            ->when($type && $where, fn($query) => $query->where($where, 1))
              ->when($type === 'assign', fn($query) => $query
                    ->where('orders.is_dispatch', 0)
                    ->where('orders.is_cancel', 0)
                    ->where('orders.is_new', 0)
                    ->where('orders.is_hold', 0)
                )
            ->when($search, fn($query) => $query->where('orders.party_name', 'like', "%$search%"))
            ->where('orders.user_id', $user_id)
            ->when($last_id, fn($query) => $query->where('orders.id', '<', $last_id))
            ->orderByDesc('orders.id')
            ->limit(10)
            ->get();


        $order_data = $orders->map(function ($order) {
            $qty = $order->items->isEmpty() ? 0 : $order->items->sum(fn($item) => $item->price * $item->quantity);

            $items = $order->items->map(function ($item) {
                return [
                    'itemName' => $item->item_name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'totalPrice' => $item->total_price,
                ];
            });

           $twoHoursFlag = Carbon::parse($order->created_at)->addHours(2)->isPast() ? 1 : 0;

            return [
                'orderId' => $order->id,
                'partyName' => $order->party_name,
                'paymentTerm' => $order->payment_term,
                'dispachedDetails' => $order->dispached,
                'deliveryRemark' => $order->delivery_remark,
                'remark' => $order->remark,
                'items' => count($items),
                'amount' => $qty,
                'createdDate' => $order->created_at->toDateTimeString(),
                'city' => $order->city,
                'distributorName' => $order->distributorName,
                'orderStatus' => $this->getOrderStatus($order),
                'showForcedApproved' =>$twoHoursFlag
            ];
        });

        return response()->json([
            'status' => 200,
            'message' => $order_data->isNotEmpty() ? 'Data found.' : 'Data not found.',
            'order' => $order_data
        ]);
    }
    



    public function orderDetailPost(Request $request)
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
        $order_id = $request->input('order_id');

        if ($order_id) {
            $user_id = (int)$user_id;
            $order_id = (int)$order_id;

            $distributor = Distributor::find($user_id);

            if ($distributor) {
                $category = Category::find($distributor->category);
                $where1 = '';

                if ($distributor->is_admin == 0) {
                    
                    if ($distributor->category == $category->id && $category->title == 'in_house') {
                        $where1 = "(orders.distributor_other = $user_id OR orders.distributor_id = $user_id) AND";
                    } elseif ($distributor->category == $category->id && $category->title == 'third_party') {
                        $where1 = "orders.distributor_third_party = $user_id AND";
                    }
// echo $where1;die;
                    $order = Order::with(['items', 'distributor', 'salesPerson', 'city_name'])
                        ->whereRaw($where1 . " orders.id = ?", [$order_id])
                        ->first();
                } elseif ($distributor->is_admin == 1) {
                    
                    $order = Order::with(['items', 'distributor', 'salesPerson', 'city_name'])
                        ->where('orders.id', $order_id)
                        ->first();
                } else {
                    
                    $selected_admin = $distributor->selected_admin;
                    $where1 = "(orders.distributor_other = $user_id OR orders.distributor_id IN ($selected_admin) OR orders.distributor_third_party IN ($selected_admin)) AND";

                    $order = Order::with(['items', 'distributor', 'salesPerson', 'city_name'])
                        ->whereRaw($where1 . " orders.id = ?", [$order_id])
                        ->first();
                }

                if ($order) {
                    $total = $order->items->sum(function ($item) {
                        return $item->price * $item->quantity;
                    });
                    
                    $distributor_files = []; // Initialize an empty array

if (!empty($order->delivery_file)) {
    $fileIds = explode(',', $order->delivery_file); // Split file IDs if multiple
    $files = UploadImage::whereIn('id', $fileIds)->get(); // Fetch all files

    foreach ($files as $file) {
        $distributor_files[] = asset('uploads/order/' . $file->file);
    }
}

                    $orderStatus = $this->getOrderStatus($order);
                    $order_data = [
                        'orderId' => $order->id,
                        'partyName' => $order->party_name,
                        'paymentTerm' => $order->payment_term,
                        'dispachedDetails' => $order->remark,
                        'deliveryRemark' => $order->delivery_remark,
                        'remark' => $order->remark,
                        'items' => $order->items->count(),
                        'amount' => $total,
                        'createdDate' => $order->created_at->toDateTimeString(),
                        'city' => $order->city_name->city_name ?? '',
                        'deliveryBoyName' => $order->deliveryBoy->full_name ?? '',
                        'salespersonName' => $order->salesPerson->full_name ?? '',
                        'remark' => $order->remark,
                        'pod' => $distributor_files,
                        'orderStatus' => $orderStatus,
                        'phone' => $order->number,
                        'distributorName' => $order->distributor->full_name ?? '',
                    ];
                    
                    // echo '<pre>';print_r($order->toArray());die;

                    $item_array = $order->items->map(function ($item) {
                        return [
                            'item_id' => $item->id,
                            'order_code' => $item->order_code,
                            'item_name' => $item->product->product_name,
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                        ];
                    });

                    $order_data['items'] = $item_array;

                    return response()->json([
                        'status' => 200,
                        'message' => 'Data found.',
                        'order' => $order_data
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                        'message' => 'Order Id is Invalid',
                        'data' => []
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 200,
                    'message' => 'Distributor not found',
                    'data' => []
                ]);
            }
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Order Id is Invalid',
                'data' => []
            ]);
        }
    }

    public function getDashboardData(Request $request)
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

        $distributor = Distributor::find($user_id);

        if (!$distributor) {
            return response()->json([
                'status' => 401,
                'message' => 'Distributor not found.',
            ]);
        }

        $category = Category::find($distributor->category);

        $currentMonthSalesCount = 0;
        $totalSalesCount = 0;

        $where1 = $distributor->role == 0 ? ['sales_person_id' => $user_id] : ['user_id' => $user_id];

        $unassignOrderCount = Order::where($where1)->where('status', 0)->where('is_new', 1)->where('is_dispatch', 0)->count();
        $assignOrderCount = Order::where($where1)->where('status', 0)->where('is_assign', 1)->where('is_dispatch', 0)->where('is_hold', 0)->count();
        $dispatchedOrderCount = Order::where($where1)->where('status', 0)->where('is_dispatch', 1)->count();
        $cancelOrderCount = Order::where($where1)->where('status', 0)->where('is_cancel', 1)->count();
        $pendingOrderCount = Order::where($where1)->where('status', 0)->where('is_hold', 1)->count();
        $deliverdOrderCount = Order::where($where1)->where('status', 1)->count();
        $totalOrderCount = Order::where($where1)->count();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $currentMonthSales = Order::where($where1)
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->where('is_cancel', 0)
            ->where('is_dispatch', 1)
            ->get();

        foreach ($currentMonthSales as $order) {
            foreach ($order->items as $item) {
                $currentMonthSalesCount += $item->price * $item->quantity;
            }
        }

        $todaySales = Order::where($where1)
            ->whereDate('created_at', Carbon::today())
            ->where('is_cancel', 0)
            ->with('items')
            ->get();

        foreach ($todaySales as $order) {
            foreach ($order->items as $item) {
                $totalSalesCount += $item->price * $item->quantity;
            }
        }

        $order_item = [
            'unassignOrder' => $unassignOrderCount,
            'assignOrder' => $assignOrderCount,
            'dispatchedOrder' => $dispatchedOrderCount,
            'cancelOrder' => $cancelOrderCount,
            'pendingOrder' => $pendingOrderCount,
            'deliveryOrder' => $deliverdOrderCount,
            'totalOrder' => $totalOrderCount,
            'currentMonthSalesCount' => $currentMonthSalesCount,
            'totalSalesCount' => $totalSalesCount,
        ];

        return response()->json([
            'status' => 200,
            'message' => !empty($order_item) ? 'Data found' : 'Data not found',
            'order' => [$order_item],
        ]);
    }


    // public function salesMonthlyTarget(Request $request)
    // {

    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $userId = $decodedData['data']->data->id;

    //     $salesPersonTarget = DB::table('sales_targets')
    //         ->join('distributor', 'distributor.id', '=', 'sales_targets.sales_man_id')
    //         ->select('sales_targets.*', 'distributor.full_name')
    //         ->where('sales_targets.sales_man_id', $userId)
    //         ->whereMonth('sales_targets.start_date', Carbon::now()->month)
    //         ->first();

    //     if (!$salesPersonTarget) {
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Sales person has no target.',
    //             'data' => [],
    //         ]);
    //     }

    //     $categoryIds = DB::table('sales_targets_categories')
    //         ->where('sales_target_id', $salesPersonTarget->id)
    //         ->pluck('category_id')
    //         ->toArray();

    //     $ordersData = DB::table('order_item')
    //         ->join('orders', 'orders.code', '=', 'order_item.order_code')
    //         ->join('add_products', 'add_products.id', '=', 'order_item.item_name')
    //         ->join('product_categories', 'product_categories.id', '=', 'add_products.product_category_id')
    //         ->selectRaw('product_categories.title AS category_name, SUM(order_item.total_price) AS total_price_sum')
    //         ->where('orders.user_id', $userId)
    //         ->whereMonth('orders.created_at', Carbon::now()->month)
    //         ->where('orders.is_dispatch', 1)
    //         ->whereIn('product_categories.id', $categoryIds)
    //         ->groupBy('product_categories.title')
    //         ->get();

    //     $formattedData = [];
    //     foreach ($ordersData as $row) {
    //         $formattedData[$row->category_name] = $row->total_price_sum;
    //     }

    //     $totalAchievement = 0;
    //     $salesCategories = DB::table('sales_targets_categories')
    //         ->join('product_categories', 'product_categories.id', '=', 'sales_targets_categories.category_id')
    //         ->select('sales_targets_categories.amount', 'product_categories.title as category_name')
    //         ->where('sales_targets_categories.sales_target_id', $salesPersonTarget->id)
    //         ->get();

    //     foreach ($salesCategories as $salesCategory) {
    //         $categoryName = $salesCategory->category_name;

    //         if (isset($formattedData[$categoryName])) {
    //             $totalForCategory = min($formattedData[$categoryName], $salesCategory->amount);
    //             $totalAchievement += $totalForCategory;
    //             $salesCategory->total_target_sum = $totalForCategory;
    //         } else {
    //             $salesCategory->total_target_sum = 0;
    //         }
    //     }

    //     $salesPersonTarget->totalachievement = $totalAchievement;
    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Sales person target successfully fetched.',
    //         'data' => $salesPersonTarget,
    //     ]);
    // }
    
    public function salesMonthlyTarget(Request $request)
{
    
     
    $decodeData = getTokenInfo($request);;
    if (!$decodeData) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid token.',
        ]);
    }

    $id = $decodeData['data']->data->id;
    if (empty($id)) {
        return response()->json([
            'status' => 200,
            'message' => 'Sales have no target.',
            'data' => [],
        ]);
    }

    $currentMonth = now()->month;
    
    $SalesPersonTarget = DB::table('sales_targets')
        ->leftJoin('distributor', 'distributor.id', '=', 'sales_targets.sales_man_id')
        ->select('sales_targets.*', 'distributor.full_name')
        ->where('sales_targets.sales_man_id', $id)
        ->whereMonth('sales_targets.start_date', $currentMonth)
        ->first();

    if (!$SalesPersonTarget) {
        return response()->json([
            'status' => 200,
            'message' => 'Sales have no target.',
            'data' => [],
        ]);
    }

    $SalesPersonCategories = DB::table('sales_targets_categories')
        ->leftJoin('product_categories', 'product_categories.id', '=', 'sales_targets_categories.category_id')
        ->select('sales_targets_categories.*', 'product_categories.title as category_name')
        ->where('sales_targets_categories.sales_target_id', $SalesPersonTarget->id)
        ->get();

    $catId = $SalesPersonCategories->pluck('category_id');
    $SalesPersonTarget->SalesPersonCategories = $SalesPersonCategories;

    $ordersData = DB::table('order_item')
        ->leftJoin('orders', 'orders.code', '=', 'order_item.order_code')
        ->leftJoin('add_products', 'add_products.id', '=', 'order_item.item_name')
        ->leftJoin('product_categories', 'product_categories.id', '=', 'add_products.product_category_id')
        ->selectRaw('product_categories.title AS category_name, SUM(order_item.total_price) AS total_price_sum')
        ->where('orders.user_id', $id)
        ->whereMonth('orders.created_at', $currentMonth)
        ->where('orders.is_dispatch', 1)
        ->whereIn('product_categories.id', $catId)
        ->groupBy('product_categories.title')
        ->get();

    $formattedData = $ordersData->pluck('total_price_sum', 'category_name');
    
    $totalAchievement = 0;
    foreach ($SalesPersonCategories as $salesCategory) {
        $tsum = $formattedData[$salesCategory->category_name] ?? 0;
        if ($tsum > $salesCategory->amount) {
            $tsum = $salesCategory->amount;
        }
        $totalAchievement += $tsum;
        $salesCategory->total_target_sum = $tsum;
    }

    $SalesPersonTarget->totalachievement = $totalAchievement;

    return response()->json([
        'status' => 200,
        'message' => 'Sales person target successfully.',
        'data' => $SalesPersonTarget,
    ]);
}





    public function distributorSales(Request $request)
    {
            
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {

            $zones = RegionalZone::where('distributor_id', $user)->get();

            $selectedZoneIds = $zones->pluck('zone_id')->unique()->values()->toArray();
            

            $distributors = Distributor::join('regional_zones', 'distributor.id', '=', 'regional_zones.distributor_id')
                ->where('distributor.role', 0)
                ->where('distributor.status', 1)
                ->where('distributor.type', 't1')
                ->whereIn('regional_zones.zone_id', $selectedZoneIds)
                ->select('distributor.full_name', 'regional_zones.zone_id', 'distributor.id')
                ->get()->unique('id')->values();

            if ($distributors->isEmpty()) {
                return response()->json([
                    'status' => 200,
                    'message' => 'No distributor found',
                    'data' => []
                ]);
            }

            $filteredDistributors = $distributors->map(function ($distributor) {
                return [
                    'id' => $distributor->id,
                    'name' => $distributor->full_name,
                    'zone_id' => $distributor->zone_id
                ];
            });

            return response()->json($filteredDistributors);
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Please check, you are not a sales person.',
                'data' => []
            ], 401);
        }
    }


    public function distributorOrder(Request $request, $id)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            if ($id == 0) {
                return response()->json([
                    'message' => 'Data not found'
                ], 404);
            }

            $distributor = Distributor::find($id);

            if (!$distributor) {
                return response()->json([
                    'message' => 'Distributor not found'
                ], 404);
            }

            $unassignOrderCount = Order::where('is_new', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $assignOrderCount = Order::where('is_new', 0)
                ->where('is_assign', 1)
                ->where('is_approve', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $approvedOrderCount = Order::where('is_approve', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $dispatchedOrderCount = Order::where('is_dispatch', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $cancelOrderCount = Order::where('is_cancel', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $pendingOrderCount = Order::where('is_hold', 1)
                ->where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $totalOrderCount = Order::where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->count();

            $currentMonthSalesCount = 0;
            $firstDayOfMonth = Carbon::now()->startOfMonth();
            $lastDayOfMonth = Carbon::now()->endOfMonth();

            $currentMonthSales = Order::where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->where('is_dispatch', 1)
                ->whereBetween('created_at', [$firstDayOfMonth, $lastDayOfMonth])
                ->get();

            foreach ($currentMonthSales as $order) {
                $items = OrderItem::where('order_code', $order->code)->get();

                foreach ($items as $item) {
                    $total = $item->price * $item->quantity;
                    $currentMonthSalesCount += $total;
                }
            }

            $currentYearSalesCount = 0;
            $firstDayOfYear = Carbon::now()->startOfYear();
            $lastDayOfYear = Carbon::now()->endOfYear();

            $totalYearSales = Order::where('sales_person_id', $id)
                ->where('distributor_other', $user)
                ->whereIn('is_dispatch', [1, 0])
                ->whereBetween('created_at', [$firstDayOfYear, $lastDayOfYear])
                ->get();

            foreach ($totalYearSales as $order) {
                $items = OrderItem::where('order_code', $order->code)->get();

                foreach ($items as $item) {
                    $total = $item->price * $item->quantity;
                    $currentYearSalesCount += $total;
                }
            }

            $orderData = [
                'unassignOrder' => $unassignOrderCount,
                'assignOrder' => $assignOrderCount,
                'approvedOrder' => $approvedOrderCount,
                'dispatchedOrder' => $dispatchedOrderCount,
                'cancelOrder' => $cancelOrderCount,
                'pendingOrder' => $pendingOrderCount,
                'totalOrder' => $totalOrderCount,
                'currentMonthSalesCount' => $currentMonthSalesCount,
                'totalSalesCount' => $currentYearSalesCount,
            ];

            return response()->json([
                'status' => 200,
                'message' => 'Data found.',
                'order' => [$orderData],
            ]);
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ], 401);
    }

    public function addTodayTarget(Request $request)
    { 
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $salerId = $user;
            $city = trim($request->input('city_id'));
            $target = trim($request->input('target'));

            if (empty($city) || empty($target)) {
                return response()->json([
                    'status' => 401,
                    'message' => 'City ID / Target is required',
                    'data' => []
                ]);
            }

            $zoneData = RegionalZone::where('city_id', $city)
                ->where('distributor_id', $salerId)
                ->first();

            if (!$zoneData) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Zone data not found',
                    'data' => []
                ]);
            }

            $distributor = Distributor::find($salerId);

            if (!$distributor) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Distributor not found',
                    'data' => []
                ]);
            }

            $arrivalTime = Carbon::parse($distributor->arrival_time);
            $currentTime = Carbon::now()->format('H:i');

            $data = [
                'saler_id' => $salerId,
                'city_id' => $city,
                'target' => $target,
                'zone_id' => $zoneData->zone_id,
                'target_date' => Carbon::now()->toDateTimeString(),
            ];
            
            $targetRecord = Target::create($data);

            $targetCreateTime = Carbon::parse($targetRecord->created_at);
            $createdTime = $targetCreateTime->format('h:i A');

            $status = ($arrivalTime > $targetCreateTime) ? 2 : 1;
            
            $attendanceData = [
                'seller_id' => $salerId,
                'status' => $status,
                'target_id' => $targetRecord->id,
                'login_time' => Carbon::now()->toDateTimeString(),
            ];

            $tour_id = Tour::where('sales_id', $salerId)->first();
            if($tour_id){
            TourDetail::where('tour_id', $tour_id->id)
                ->where('date', Carbon::now()->format('Y-m-d'))
                ->update(['is_complete' => 1]);
            }    
                
            Attendance::create($attendanceData);

            return response()->json([
                'status' => 200,
                'message' => 'Target inserted successfully.',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ]);
    }


    public function getAllSellerTarget(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $salerId = $user;

            $page = $request->input('page', 1);

            $query = DB::table('targets')
                ->join('all_cities', 'all_cities.id', '=', 'targets.city_id')
                ->join('distributor', 'distributor.id', '=', 'targets.saler_id')
                ->leftJoin('attendances', 'attendances.target_id', '=', 'targets.id')
                ->where('targets.saler_id', $salerId)
                ->select(
                    'targets.*',
                    'all_cities.city_name',
                    'distributor.full_name as seller_name',
                    'attendances.status',
                    'attendances.login_time'
                );

            if ($page == 1) {
                $targets = $query->get();
                $allTarget = $targets;
            } else {
                $targets = $query->get();
                $allTarget = $targets->groupBy('target_date');
            }

            if ($allTarget->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'data' => $allTarget
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found for the specified date and saler_id.'
                ], 404);
            }
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized access.'
        ], 401);
    }

    public function getTodayTarget(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $salerId = $user;
            $date = $request->input('date');

            if ($date) {
                $formattedDate = date('Y-m-d', strtotime($date));
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Date parameter is required.'
                ], 400);
            }

            $targets = DB::table('targets')
                ->join('all_cities', 'all_cities.id', '=', 'targets.city_id')
                ->join('distributor', 'distributor.id', '=', 'targets.saler_id')
                ->select(
                    'targets.*',
                    'all_cities.city_name',
                    'distributor.full_name as seller_name'
                )
                ->where('targets.saler_id', $salerId)
                ->whereDate('targets.target_date', $formattedDate)
                ->get();

            if ($targets->isNotEmpty()) {
                $todayTargets = [
                    $formattedDate => $targets
                ];

                return response()->json([
                    'status' => 'success',
                    'data' => $todayTargets
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found for the specified date and saler_id.'
                ], 404);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access.'
            ], 401);
        }
    }

    public function getExpenseCategory(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $catData = DB::table('expense_categories')
                ->where('status', 1)
                ->get();

            if ($catData->isNotEmpty()) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Category Data.',
                    'data' => $catData
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'No categories found.',
                    'data' => []
                ], 404);
            }
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ], 401);
    }



    // public function saveExpenses(Request $request)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $user = $decodedData['data']->data->id;

    //     $validator = Validator::make($request->all(), [
    //         'category_id' => 'required|exists:expense_categories,id',
    //         'amount' => 'required|numeric',
    //         'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,tiff,webp,svg|max:10240',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => $validator->errors()->toArray(),
    //             'data' => []
    //         ], 401);
    //     }

    //     // $file_id = null;
    //     // if ($request->hasFile('file')) {
    //     //     $path = 'uploads/';

    //     //     $fileName = rand(1000, 9999) . '_' . time() . '.' . $request->file('file')->extension();

    //     //     $filePath = $request->file('file')->storeAs($path, $fileName, 'public');

    //     //     $fileExtension = $request->file('file')->extension();

    //     //     $fileData = UploadImage::create([
    //     //         'file' => $filePath,
    //     //         'ext' => $fileExtension,
    //     //         'img_id'=>0,
    //     //         'created_at' => now(),
    //     //         'updated_at' => now(),
    //     //     ]);

    //     //     $file_id = $fileData->id;
    //     // }


    //     $expense = Expense::create([
    //         'user_id' => $user,
    //         'amount' => $request->input('amount'),
    //         'expense_category_id' => $request->input('category_id'),
    //         'file_id' => 1,
    //     ]);

    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Expense saved successfully',
    //         'data' => [
    //             'expenseId' => $expense->id
    //         ]
    //     ], 200);
    // }
    
public function saveExpenses(Request $request)
{
    $decodedData = getTokenInfo($request);
    if ($decodedData['status'] == 0) {
        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ]);
    }
    $user = $decodedData['data']->data->id;

    $validator = Validator::make($request->all(), [
        'category_id' => 'required|exists:expense_categories,id',
        'amount' => 'required|numeric',
        // 'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,tiff,webp,svg|max:10240',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 401,
            'message' => $validator->errors()->toArray(),
            'data' => []
        ], 401);
    }

    $file_id = null;

    // Check if the file exists in the request
    if ($request->hasFile('file')) {
        $file = $request->file('file');  // Laravel's file() method retrieves the file

        // Generate a unique name for the file
        $fileName = rand(1000, 9999) . '_' . time() . '.' . $file->extension();

        // Store the file in the 'uploads' directory
        $filePath = $file->storeAs('uploads', $fileName, 'public');

        // You can save the file details to your `UploadImage` model (optional)
        $fileData = UploadImage::create([
            'file' => $filePath,
            'ext' => $file->extension(),
            'img_id' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $file_id = $fileData->id;
    }

    // Create the expense record
    $expense = Expense::create([
        'user_id' => $user,
        'amount' => $request->input('amount'),
        'expense_category_id' => $request->input('category_id'),
        'file_id' => $file_id,  // Save the file_id
    ]);

    return response()->json([
        'status' => 200,
        'message' => 'Expense saved successfully',
        'data' => [
            'expenseId' => $expense->id
        ]
    ], 200);
}







    public function getExpenses(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $expenses = DB::table('expenses')
                ->leftJoin('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
                ->leftJoin('upload_images', 'upload_images.id', '=', 'expenses.file_id')
                ->select('expenses.*', 'expense_categories.title as cat_name', 'upload_images.file')
                ->where('expenses.user_id', $user)
                ->get();

            if ($expenses->isNotEmpty()) {
                $expenses = $expenses->map(function ($expense) {
                    if ($expense->file) {
                        $expense->file = url('assets/uploads/products/' . $expense->file);
                    }
                    return $expense;
                });

                return response()->json($expenses);
            } else {
                return response()->json(['error' => 'No expenses found'], 404);
            }
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ], 401);
        }
    }


    public function addCustomer(Request $request)
    {
        
        
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        $validator = Validator::make($request->all(), [
            'party_name' => 'required|string|max:255',
            'phone' => 'required|numeric|digits:10|unique:users,phone',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            // 'zone_id' => 'required|numeric'
        ], [
            'phone.digits' => 'The Phone Number must be exactly 10 digits.',
            'phone.unique' => 'The Phone Number already exists.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => 'Validation errors occurred.',
                'data' => $validator->errors()
            ], 400);
        }

       $zone_id = DB::table('regional_zones')
    ->leftJoin('zone', 'zone.id', '=', 'regional_zones.zone_id')
    ->where('regional_zones.distributor_id', $user)
    ->pluck('zone.id')->first(); 

            
       
            $user = Customer::create([
                'full_name' => $request->input('party_name'),
                'phone' => $request->input('phone'),
                'city' => $request->input('city'),
                'state' => $request->input('state'),
                // 'zone_id' => $request->input('zone_id'),
                'zone_id' => $zone_id,
                'is_verify' => 1,
                'user_type' => 1,
                'is_claim_user' => 1,
            ]);

            return response()->json([
                'status' => 200,
                'message' => 'Customer Created Successfully.',
                'data' => [
                    'user_type' => 1
                ]
            ], 200);
        
       
    }



    public function getSellerTargetData(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $userId = $decodedData['data']->data->id;

        if ($userId) {
            $sellerId = $request->input('seler_id');

            $targets = DB::table('targets')
                ->select('targets.*', 'all_cities.city_name', 'zone.title as zone_name')
                ->leftJoin('all_cities', 'all_cities.id', '=', 'targets.city_id')
                ->leftJoin('zone', 'zone.id', '=', 'targets.zone_id')
                ->where('targets.saler_id', $sellerId)
                ->get();

            foreach ($targets as $target) {
                $attendance = DB::table('attendances')
                    ->where('seller_id', $target->saler_id)
                    ->whereDate('created_at', '=', now()->toDateString())
                    ->first();

                if ($attendance) {
                    $target->attendance_date = $attendance->created_at;
                } else {
                    $target->attendance_date = null;
                }
            }

            if ($targets->isNotEmpty()) {
                return response()->json([
                    'status' => 'success',
                    'data' => $targets
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found for the specified date and saler_id.'
                ], 404);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid token or failed to decode.'
            ], 401);
        }
    }



    public function getTodayTargetDistributer(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $userId = $decodedData['data']->data->id;

        if ($userId) {

            $distributors = Distributor::where('distributor_id', $userId)
                ->where('role', 1)
                ->get();

            if ($distributors->isEmpty()) {
                return response()->json([
                    'status' => 200,
                    'message' => 'Distributor does not have any sales person.',
                    'data' => [],
                ]);
            }

            $salerIds = $distributors->pluck('id')->toArray();

            $date = $request->input('date');
            $formattedDate = date('Y-m-d', strtotime($date));

            $targets = Target::with(['city', 'distributor'])
                ->whereIn('saler_id', $salerIds)
                ->whereDate('target_date', $formattedDate)
                ->get();

            if ($targets->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No data found for the specified date and saler_id.',
                ]);
            }

            return response()->json([
                'status' => 'success',
                'data' => $targets
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid token or failed to decode.'
        ], 401);
    }



    public function changeDistributorInOrder(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'distributor_id' => 'required|exists:distributor,id',
        ]);

        $orderId = $validated['order_id'];
        $distributorId = $validated['distributor_id'];

        $order = Order::find($orderId);

        if ($order) {
            $order->sales_person_id = $distributorId;
             $order->is_assign_new_distributor=1;
             $order->checked_status=0;
            $order->save();

            $orderWithDistributor = DB::table('orders')
                ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                ->select('orders.*', 'distributor.full_name as distributor_name')
                ->where('orders.id', $orderId)
                ->first();
            activity($order->id, $user, '17', $order->sales_person_id);

            return response()->json([
                'status' => 200,
                'message' => 'Distributor changed successfully.',
                'data' => $orderWithDistributor,
            ]);
        }

        // If order is not found
        return response()->json([
            'status' => 400,
            'message' => 'Order not found.',
            'data' => [],
        ], 400);
    }

    public function cancelSecondaryOrder(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $userId = $decodedData['data']->data->id;

        if ($userId) {
            $orderId = $request->input('order_id');

            if (!empty($orderId)) {
                $data = [
                    'is_cancel' => 1,
                    'is_new' => 0,
                    'is_assign' => 0,
                    'status' => 0,
                    'checked_status' => 1
                ];

                $order = Order::find($orderId);
                if ($order) {
                    $order->update($data);

                    $orderDetails = Order::select('orders.*', 'distributor.phone as disti_phone', 'distributor.full_name', 'sales.full_name as sale_name', 'sales.phone as sales_phone')
                        ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                        ->leftJoin('distributor as sales', 'sales.id', '=', 'orders.user_id')
                        ->where('orders.id', $orderId)
                        ->first();
                    activity($order->id, $userId, '3', 0);
                    if ($orderDetails) {
                        $phone = '91' . $orderDetails->disti_phone;

                        $templateId = 'secondary_order_status_pending_reject_newbty';
                        $templateArgs = [
                            ucfirst($orderDetails->party_name),
                            ucfirst($orderDetails->full_name),
                            'Pending',
                            $orderDetails->id
                        ];


                        return response()->json([
                            'status' => 200,
                            'message' => 'Order canceled successfully.',
                            'data' => []
                        ]);
                    } else {
                        return response()->json([
                            'status' => 404,
                            'message' => 'Order details not found.',
                            'data' => []
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Order not found.',
                        'data' => []
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 400,
                    'message' => 'Order ID is required.',
                    'data' => []
                ]);
            }
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid token or failed to decode.',
                'data' => []
            ], 401);
        }
    }

    // public function getItems(Request $request)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $user = $decodedData['data']->data->id;

    //     if ($user) {
    //         $code = $request->input('code');

    //         $items = OrderItem::select('order_item.*', 'add_products.product_name as item_name', 'add_products.id as product_id')
    //             ->leftJoin('add_products', 'add_products.id', '=', 'order_item.item_name')
    //             ->where('order_item.order_code', $code)
    //             ->get();

    //         if ($items->isNotEmpty()) {
    //             return response()->json([
    //                 "status" => 200,
    //                 "message" => "Items found.",
    //                 "data" => $items
    //             ]);
    //         } else {
    //             return response()->json([
    //                 "status" => 200,
    //                 "message" => "Items not found.",
    //                 "data" => []
    //             ]);
    //         }
    //     } else {
    //         return response()->json([
    //             "status" => 401,
    //             "message" => "Access denied",
    //             "data" => []
    //         ], 401);
    //     }
    // }
    public function getItems(Request $request)
{
    // Check if the token is valid
    $decodedData = getTokenInfo($request);
    if (!$decodedData) {
        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ], 401);
    }

    // Get the code from the request
    $code = $request->input('code');

    // Fetch the items using a join query
    $items = DB::table('order_item')
        ->leftJoin('add_products', 'add_products.id', '=', 'order_item.item_name')
        ->select('order_item.*', 'add_products.product_name as item_name', 'add_products.id as product_id')
        ->where('order_item.order_code', '=', $code)
        ->get();
        
            $items = $items->map(function ($item) {
        $item->quantity = (string) $item->quantity; 
        $item->price = (string) $item->price;       
        return $item;
    });

    // Return the response
    if ($items->isNotEmpty()) {
        return response()->json([
            'status' => 200,
            'message' => 'Items found.',
            'data' => $items
        ]);
    } else {
        return response()->json([
            'status' => 200,
            'message' => 'Items not found.',
            'data' => []
        ]);
    }
}


    // public function saveItem(Request $request)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $user = $decodedData['data']->data->id;

    //     if ($user) {
    //         $validator = Validator::make($request->all(), [
    //             'item_name' => 'required',
    //             'quantity' => 'required|numeric',
    //             'price' => 'required|numeric',
    //             'code' => 'required',
    //         ]);
    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'status' => 401,
    //                 'message' => $validator->errors(),
    //                 'data' => [],
    //             ], 401);
    //         }
    //         $data = [
    //             'order_code' => $request->input('code'),
    //             'item_name' => $request->input('item_name'),
    //             'quantity' => $request->input('quantity'),
    //             'price' => $request->input('price'),
    //             'total_price' => $request->input('price') * $request->input('quantity'),
    //             'status' => 1,
    //         ];

    //         $orderItem = OrderItem::create($data);
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Item saved successfully.',
    //             'data' => [
    //                 'id' => $orderItem->id,
    //             ],
    //         ]);
    //     }

    //     return response()->json([
    //         'status' => 401,
    //         'message' => 'Access denied',
    //         'data' => [],
    //     ], 401);
    // }
    
    public function saveItem(Request $request)
{
    // Decode the token and validate
    $decodedData = getTokenInfo($request);
    if (!$decodedData) {
        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => []
        ], 401);
    }

    // Validation rules
    $validated = $request->validate([
        'item_name' => 'required',
        'quantity' => 'required|numeric',
        'price' => 'required|numeric',
    ]);

    $order = Order::where('code', $request->input('code'))->first();
        
        if (!$order) {
            $order = Order::create([
                'code' => $request->input('code'),
            ]);
        }
    $data = [
        'order_id'=>$order->id,
        'order_code' => $request->input('code'),
        'item_name' => $request->input('item_name'),
        'quantity' => $request->input('quantity'),
        'price' => $request->input('price'),
        'total_price' => $request->input('price') * $request->input('quantity'),
        'status' => 1,
    ];

    // Insert the data into the 'order_item' table
    $orderItem = OrderItem::create($data);
    
      

    // Return the response
    return response()->json([
        'status' => 200,
        'message' => 'Item saved successfully.',
        'data' => [
            'id' => $orderItem->id,
        ]
    ]);
}



    public function updateItem(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;
        if ($user) {
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:order_item,id',
                'item_name' => 'required',
                'quantity' => 'required|numeric',
                'price' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 401,
                    'message' => $validator->errors(),
                    'data' => [],
                ], 401);
            }

            $data = [
                'item_name' => $request->input('item_name'),
                'quantity' => $request->input('quantity'),
                'price' => $request->input('price'),
                'status' => 1,
            ];

            $orderItem = OrderItem::find($request->input('id'));

            if ($orderItem) {
                $orderItem->update($data);

                return response()->json([
                    'status' => 200,
                    'message' => 'Item updated successfully.',
                    'data' => [],
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Order item not found.',
                    'data' => [],
                ], 404);
            }
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => [],
        ], 401);
    }



    public function deleteItem(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if ($user) {
            $request->validate([
                'id' => 'required|exists:order_item,id',
            ]);

            $orderItem = OrderItem::find($request->input('id'));

            if ($orderItem) {
                $orderItem->delete();

                return response()->json([
                    'status' => 200,
                    'message' => 'Item deleted successfully.',
                    'data' => [],
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Order item not found.',
                    'data' => [],
                ], 404);
            }
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => [],
        ], 401);
    }


    public function dispendingOrder(Request $request)
    {
        //  Log::info('dispendingOrders');
      
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $userId = $decodedData['data']->data->id;

        $response = [
            "status" => 500,
            "message" => "An unexpected error occurred",
            "data" => []
        ];
        if ($decodedData) {
            $type = $request->input('type');
            $validator = Validator::make($request->all(), [
                'order_id' => 'required|integer',
                'remark' => $type == 2 || $type == 1 ? 'required' : '',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    "status" => 400,
                    "message" => $validator->errors()->first(),
                    "data" => []
                ]);
            }

            if ($type == 1) {
                $order = Order::find($request->input('order_id'));

                if ($order) {
                    $order->update([
                        'remark' => $request->input('remark'),
                        'is_hold' => 1,
                        'is_dispatch' => 0,
                        'is_cancel' => 0,
                        'is_new' => 0,
                    ]);

                    $orderDetails = DB::table('orders')
                        ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                        ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
                        ->select('orders.*', 'distributor.phone as disti_phone', 'distributor.full_name', 'sales.full_name as sale_name', 'sales.phone as sales_phone')
                        ->where('orders.id', $request->input('order_id'))
                        ->first();
                        
                        activity($order->id, $userId, '8', $order->sales_person_id);

                    $response = [
                        "status" => 200,
                        "message" => "Order updated successfully",
                        "data" => []
                    ];
                } else {
                    $response = [
                        "status" => 500,
                        "message" => "Order not found",
                        "data" => []
                    ];
                }
            } elseif ($type == 2) {
                $order = Order::find($request->input('order_id'));

                if ($order) {
                    $order->update([
                        'remark' => $request->input('remark'),
                        'is_cancel' => 0,
                        'is_hold' => 0,
                        'is_dispatch' => 0,
                        'is_new' => 1,
                        'sales_person_id' => 0,
                        'is_assign' => 0,
                        'is_approve' => 0,
                        'is_cancel_by_distributer'=> $order->sales_person_id,
                    ]);
                    activity($order->id, $userId, '16', $order->sales_person_id);
                    $orderDetails = DB::table('orders')
                        ->join('distributor AS distributor1', 'distributor1.id', '=', 'orders.distributor_other')
                        ->join('distributor AS distributor2', 'distributor2.id', '=', 'orders.sales_person_id')
                        ->select('orders.*', 'distributor1.full_name as distributorName', 'distributor2.full_name as salesPersonName', 'distributor1.phone')
                        ->where('orders.id', $request->input('order_id'))
                        ->first();

                    // if ($this->orderReject($orderDetails)) {
                        $response = [
                            "status" => 200,
                            "message" => "Order Rejected successfully",
                            "data" => []
                        ];
                    // } else {
                    //     $response = [
                    //         "status" => 500,
                    //         "message" => "Failed to update order",
                    //         "data" => []
                    //     ];
                    // }
                } else {
                    $response = [
                        "status" => 500,
                        "message" => "Order not found",
                        "data" => []
                    ];
                }
            } elseif ($type == 3) {
                $path = public_path('uploads/order/');
                $files = [];
                $file_error = false;

                    if ($request->hasFile('files')) {
                        $files = $request->file('files'); 
                        
                        $uploadedFiles = []; 
                    
                        foreach ($files as $file) {
                            if ($file->isValid()) {
                                $fileName = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
                                $file->move($path, $fileName);
                                $uploadedFiles[] = $fileName;
                            } else {
                                return response()->json(['status' => 0, 'message' => 'One or more files are not valid']);
                            }
                        }
                    
                        if (count($uploadedFiles) > 0) {
                            $uploadImage = UploadImage::create([
                                'file' => implode(',', $uploadedFiles),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            $file_id = $uploadImage->id;
                        }
                    }



                $order = Order::find($request->input('order_id'));
                
                if ($order) {
                    $order->update([
                        'remark' => $request->input('remark'),
                        'is_cancel' => 0,
                        'is_hold' => 0,
                        'is_dispatch' => 1,
                        'is_new' => 0,
                        'delivery_file' => $file_id ?? null,
                    ]);

                    $orderDetails = DB::table('orders')
                        ->join('upload_images', 'upload_images.id', '=', 'orders.delivery_file')
                        ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                        ->select('orders.*', 'upload_images.file', 'distributor.full_name as distributorName', 'distributor.phone')
                        ->where('orders.id', $order->id)
                        ->first();
                        
                        activity($order->id, $userId, '5', $order->sales_person_id);

                    if ($orderDetails) {
                        $response = [
                            "status" => 200,
                            "message" => "Order Dispatched successfully",
                            "data" => []
                        ];
                    } else {
                        $response = [
                            "status" => 500,
                            "message" => "Failed to update order",
                            "data" => []
                        ];
                    }
                } else {
                    $response = [
                        "status" => 500,
                        "message" => "Order not found",
                        "data" => []
                    ];
                }
            }
        } else {
            $response = [
                "status" => 401,
                "message" => "Unauthorized",
                "data" => []
            ];
        }

        return response()->json($response);
    }


    // public function saveOrder(Request $request)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $user_id = $decodedData['data']->data->id;

    //     if ($decodedData) {

    //         $type = $request->input('type');

    //         $rules = [
    //             'code' => 'required',
    //             'sales_person_id' => 'required|integer',
    //             'party_name' => 'required_if:type,!=,1',
    //             'phone' => 'required_if:type,!=,1',
    //         ];

    //         $validator = Validator::make($request->all(), $rules);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 "status" => 401,
    //                 "message" => $validator->errors(),
    //                 "data" => []
    //             ]);
    //         }

    //         $file_id = null;
    //         $files = [];
    //         if ($request->hasFile('files')) {
    //             $path = 'assets/uploads/order/';
    //             $uploadedFiles = $request->file('files');

    //             foreach ($uploadedFiles as $file) {
    //                 $new_name = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
    //                 $file->move(public_path($path), $new_name);
    //                 $files[] = $new_name;
    //             }

    //             // Save upload image
    //             $uploadImage = new UploadImage();
    //             $uploadImage->file = implode(',', $files);
    //             $uploadImage->created_at = now();
    //             $uploadImage->updated_at = now();
    //             $uploadImage->save();
    //             $file_id = $uploadImage->id;
    //         }

    //         // Get items for the order
    //         $items = OrderItem::where('order_code', $request->input('code'))->get();
    //         if ($items->isEmpty()) {
    //             return response()->json([
    //                 "status" => 401,
    //                 "message" => "Add at least one item in the order.",
    //                 "data" => []
    //             ]);
    //         }

    //         // Calculate total amount
    //         $amount = $items->sum(function ($item) {
    //             return $item->price * $item->quantity;
    //         });

    //         $category = Category::where('title', 'third_party')->first();
    //         $distributor = Distributor::where('id', $user_id)->where('category', $category->id)->first();
    //         $third_party = $distributor ? $distributor->id : 0;
    //         $inHouse = $distributor ? 0 : $user_id;

    //         $partyUser = Customer::select('users.id', 'users.full_name', 'users.city', 'all_cities.city_name')
    //             ->leftJoin('all_cities', 'users.city', '=', 'all_cities.id')
    //             ->where('users.id', $request->input('party_name'))
    //             ->first();

    //         if (!$partyUser) {
    //             return response()->json([
    //                 "status" => 401,
    //                 "message" => "Party user not found.",
    //                 "data" => []
    //             ]);
    //         }

    //         $orderData = [
    //             'party_id' => $partyUser->id,
    //             'party_name' => $partyUser->full_name . ' - ' . $partyUser->city_name,
    //             'city' => $partyUser->city,
    //             'payment_term' => $request->input('payment_term'),
    //             'dispached' => $request->input('dispached'),
    //             'code' => $request->input('code'),
    //             'distributor_id' => 0,
    //             'distributor_other' => $inHouse,
    //             'sales_person_id' => $request->input('sales_person_id'),
    //             'distributor_third_party' => $third_party,
    //             'user_id' => $user_id,
    //             'number' => $request->input('phone'),
    //             'amount' => $amount,
    //             'distributor_attachment' => $file_id,
    //             'created_at' => now(),
    //             'update_at' => now(),
    //             'status' => 0,
    //             'is_api' => 1,
    //             'is_new' => 1,
    //             'is_primary' => $request->input('order_type', 0)
    //         ];


    //         $order = Order::create($orderData);
    //         $oid = $order->id;

    //         $partyUser->update([
    //             'full_name' => $request->input('party_name'),
    //             'phone' => $request->input('phone'),
    //             'updated_at' => now()
    //         ]);

    //         $distributor_id = $partyUser->distributor_id ?? 0;

    //         $order->update([
    //             'user_id' => $user_id,
    //             'distributor_id' => $distributor_id,
    //             'update_at' => now()
    //         ]);

    //         return response()->json([
    //             "status" => 200,
    //             "message" => "Order saved successfully",
    //             "data" => ['orderid' => base64_encode($oid)]
    //         ]);
    //     } else {
    //         return response()->json([
    //             "status" => 401,
    //             "message" => "Access denied",
    //             "data" => []
    //         ]);
    //     }
    // }
    
      public function saveOrder(Request $request)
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

        if ($decodedData) {

            $type = $request->input('type');

            $rules = [
                'code' => 'required',
                'sales_person_id' => 'required|integer',
                'party_name' => 'required_if:type,!=,1',
                'phone' => 'required_if:type,!=,1',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json([
                    "status" => 401,
                    "message" => $validator->errors(),
                    "data" => []
                ]);
            }

            $file_id = 0;
            $files = [];
            if ($request->hasFile('files')) {
                $path = 'assets/uploads/order/';
                $uploadedFiles = $request->file('files');

                foreach ($uploadedFiles as $file) {
                    $new_name = rand(1000, 9999) . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path($path), $new_name);
                    $files[] = $new_name;
                }

                // Save upload image
                $uploadImage = new UploadImage();
                $uploadImage->file = implode(',', $files);
                $uploadImage->created_at = now();
                $uploadImage->updated_at = now();
                $uploadImage->save();
                $file_id = $uploadImage->id;
            }

            // Get items for the order
            $items = OrderItem::where('order_code', $request->input('code'))->get();
            if ($items->isEmpty()) {
                return response()->json([
                    "status" => 401,
                    "message" => "Add at least one item in the order.",
                    "data" => []
                ]);
            }

            $category = Category::where('title', 'third_party')->first();
            $distributor = Distributor::where('id', $user_id)->where('category', $category->id)->first();
            $third_party = $distributor ? $distributor->id : 0;
            $inHouse = $distributor ? 0 : $user_id;

            $partyUser = Customer::select('users.id', 'users.full_name', 'users.city', 'all_cities.city_name')
                ->leftJoin('all_cities', 'users.city', '=', 'all_cities.id')
                ->where('users.id', $request->input('party_name'))
                ->first();
                // echo"<pre>";print_r($partyUser);die;

            if (!$partyUser) {
                return response()->json([
                    "status" => 401,
                    "message" => "Party user not found.",
                    "data" => []
                ]);
            }

            $orderData = [
                'party_id' => $partyUser->id,
                'party_name' => $partyUser->full_name . ' - ' . $partyUser->city_name,
                'city' => $partyUser->city,
                'payment_term' => $request->input('payment_term'),
                'dispached' => $request->input('dispached'),
                'code' => $request->input('code'),
                'distributor_id' => 0,
                'distributor_other' => $inHouse,
                'sales_person_id' => $request->input('sales_person_id'),
                'distributor_third_party' => $third_party,
                'user_id' => $user_id,
                'number' => $request->input('phone'),
                // 'amount' => $amount,
                'distributor_attachment' => $file_id,
                'created_at' => now(),
                'update_at' => now(),
                'status' => 0,
                'is_api' => 1,
                'is_new' => 1,
                'is_primary' => $request->input('order_type', 0),
                'reminder_time' => Carbon::now('Asia/Kolkata')->addHours(2)
            ];
            
            $latestOrderItem = OrderItem::where('order_code', $request->input('code'))
                ->latest('id')
                ->first();

            $order = Order::find($latestOrderItem->order_id);
            
            $order->update($orderData);


            $itemss = OrderItem::where('order_id', $order->id)->get();
            $amount = $itemss->sum(function ($item) {
                return $item->price * $item->quantity;
            });
            
            $order->update(['amount' => $amount]);

            
            $oid = $order->id;

            

            $distributor_id = $partyUser->distributor_id ?? 0;

            $order->update([
                'user_id' => $user_id,
                'distributor_id' => $distributor_id,
                'update_at' => now()
            ]);
            
            // $order = Order::with([
            //     'city_name',
            //     'salesPerson',
            //     'distributor',
            //     'items',
            //     'user'
            // ])->find($oid);
            
               Activity::create([
            'message_type' => 1,
            'date' => date('d-m-y H:i:s'),
            'order_id' => $order->id,
            'user_id'=>$user_id,
            'distributor_id' => $distributor_id,
        ]);


            
            // Mail::send(
            //     'livewire.erp.order.email_templeate.orderemailtemp',
            //     ['order' => $order],
            //     function ($message) use ($order) {
            //         $message->to($order->user->email)
            //             ->subject('BYTEGEAR ORDER: ' . strtoupper($order->party_name) . ' - ' . date('d/m/Y', strtotime($order->created_at)))
            //             ->from('customercare.bytegear@gmail.com', 'BYTEGEAR ORDER');
            //     }
            // );

            return response()->json([
                "status" => 200,
                "message" => "Order saved successfully",
                "data" => ['orderid' => base64_encode($oid)]
            ]);
        } else {
            return response()->json([
                "status" => 401,
                "message" => "Access denied",
                "data" => []
            ]);
        }
    }

    public function tourplaining_post(Request $request)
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

        if ($decodedData) {
            $tour = Tour::find($request->input('tour_id'));
            if ($tour) {
                $tour->update(['status' => 1]);
                return response()->json([
                    'status' => 200,
                    'message' => 'Tour updated successfully.',
                    'data' => []
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Tour not found.',
                    'data' => []
                ]);
            }
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
    }

    public function tourPlainingDetailsPost(Request $request)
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
        
        if ($decodedData) {
            $tourData = Tour::where('sales_id', $user_id)
                ->where('date', $request->input('month'))
                ->first();

            $destinations = explode(',', $request->input('destination'));
            $totalWorkingDays = $this->getWorkingDaysExcludingSundays(date('m'), date('Y'));

            if ($tourData) {
                $tourDetail = TourDetail::create([
                    'tour_id' => $tourData->id,
                    'is_staty' => $request->input('is_staty'),
                    'target' => $request->input('target'),
                    'date' => $request->input('date'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($destinations as $destination) {
                    TourCity::create([
                        'tourdetails_id' => $tourDetail->id,
                        'city_id' => $destination,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $id = $tourData->id;
            } else {
                $tour = Tour::create([
                    'title' => 'Tour Plan for ' . $request->input('month'),
                    'date' => $request->input('month'),
                    'year' => $request->input('year'),
                    'sales_id' => $user_id,  // Replace with actual sales_id
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $tourDetail = TourDetail::create([
                    'tour_id' => $tour->id,
                    'is_staty' => $request->input('is_staty'),
                    'target' => $request->input('target'),
                    'date' => $request->input('date'),
                    'year' => $request->input('year') ?? date('Y'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($destinations as $destination) {
                    TourCity::create([
                        'tourdetails_id' => $tourDetail->id,
                        'city_id' => $destination,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $id = $tour->id;
            }

            $tourDetailsCount = TourDetail::where('tour_id', $id)->count();

            if ($tourDetailsCount >= $totalWorkingDays) {
                $tourData->update(['is_inable' => 1]);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Tour details inserted successfully.',
                'data' => $id,
            ]);
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => [],
            ]);
        }
    }



    private function getWorkingDaysExcludingSundays($month, $year)
    {
        $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $workingDays = 0;

        for ($day = 1; $day <= $totalDays; $day++) {
            // Check if the day is not a Sunday
            if (date('w', strtotime("$year-$month-$day")) != 0) {
                $workingDays++;
            }
        }

        return $workingDays;
    }


    // public function tourDataGet(Request $request,$id = null)
    // {
    //     $decodedData = getTokenInfo($request);
    //     if ($decodedData['status'] == 0) {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'Access denied',
    //             'data' => []
    //         ]);
    //     }
    //     $userId = $decodedData['data']->data->id;

    //     $data = [
    //         'sales_id' => $userId,
    //         'date' => date("m"),
    //         'year' => date("Y"),
    //     ];

    //     if ($id !== 'null') {
    //         $data['id'] = $id;
    //     }

    //     $tourData = Tour::where($data)->first();

    //     if ($tourData) {
    //         $tourDataArray = $tourData->toArray();

    //         $tourdetails = $tourData->tourDetails()->orderBy('date', 'ASC')->get();
    //         // echo '<pre>';print_r($tourdetails->toArray());die;

    //         foreach ($tourdetails as $tourdetail) {
    //             $cityNames = $tourdetail->cities->pluck('city_name')->implode(', ');

    //             $tourdetail->city_name = $cityNames;
    //         }

    //         $tourDataArray['tourdetails'] = $tourdetails;
    //     } else {
    //         $tourDataArray = [];
    //     }

    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Tour Data.',
    //         'data' => $tourDataArray
    //     ]);
    // }
    
    public function tourDataGet(Request $request,$id = null)
    {
        $decodeData = getTokenInfo($request);
        if (!$decodeData) {
            return response()->json(['status' => 401, 'message' => 'Access denied', 'data' => []]);
        }

        $query = DB::table('tour')->where('sales_id', $decodeData['data']->data->id)
        ->orderBy('created_at', 'desc');
        if ($id !== 'null') {
            $query->where('id', $id);
        }
        $tourData = $query->first();

        if ($tourData) {
            $tourDetails = DB::table('tourdetails')
                ->where('tour_id', $tourData->id)
                ->orderBy('date', 'ASC')
                ->get();
            
            foreach ($tourDetails as $detail) {
                if ($detail->is_complete == 1) {
                $detail->is_complete = false; 
            } else {
                $detail->is_complete = true; 
            }
            
                $cities = DB::table('tour_city')
                    ->leftJoin('all_cities', 'all_cities.id', '=', 'tour_city.city_id')
                    ->where('tour_city.tourdetails_id', $detail->id)
                    ->pluck('all_cities.city_name')
                    ->implode(', ');
                
                $detail->city_name = $cities;
            }
            $tourData->tourdetails = $tourDetails;
        }

        return response()->json(['status' => 200, 'message' => 'Tour Data', 'data' => $tourData ?? []]);
    }
    
    public function checkTourPlanEnable(Request $request)
{
    if ($decodeData = getTokenInfo($request)) {
        $tourData = Distributor::where('id', $decodeData['data']->data->id)->value('is_tour_enable');
        $sunday = SiteSetting::first();
        return response()->json([
            'status' => 200,
            'message' => 'Schemes Data.',
             'data' => [
        'status' => $tourData, 
        'sunday' => $sunday->is_sunday_enable
    ]
        ]);
    } else {
        return response()->json([
            'status' => 401,
            'message' => 'Invalid token.',
            'data' => []
        ]);
    }
}


    public function removeTourDetailsPost(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ], 401);
        }

        $validated = $request->validate([
            'tourdetails_id' => 'required|exists:tourdetails,id',
        ]);

        if ($validated) {
            $tourDetail = TourDetail::findOrFail($request->tourdetails_id);
            $tourDetail->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Tour Details Deleted Successfully.',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 400,
            'message' => 'Tour Details ID is required.',
            'data' => []
        ], 400);
    }

public function resenOrder(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user = $decodedData['data']->data->id;

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ], 401);
        }

        $validated = $request->validate([
            'order_id' => 'required',
        ]);

        if ($validated) {
            Order::where('id', $request->order_id)
        ->update(['is_orderplaced_notify' => 0]);
            return response()->json([
                'status' => 200,
                'message' => 'Resend Msg Successfully.',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 400,
            'message' => 'Order ID is required.',
            'data' => []
        ], 400);
    }

private function getOrderStatus($order)
{
    if ($order->status == 0 && $order->is_hold == 1) {
        return 'pending';    // Status 0 and is_hold = 1
    } elseif ($order->status == 0 && $order->is_new == 1) {
        return 'unassign';   // Status 0 and is_new = 1
    } elseif ($order->status == 0 && $order->is_dispatch == 1) {
        return 'dispatch';   // Status 0 and is_dispatch = 1
    } elseif ($order->status == 0 && $order->is_cancel == 1) {
        return 'cancel';     // Status 0 and is_cancel = 1
    } elseif ($order->status == 1) {
        return 'delivered';  // Status 1 (delivered)
    } elseif ($order->status == 0 && $order->is_assign == 1) {
        return 'assign';     // Status 0 and is_assign = 1
    } else {
        return '';           // Default empty status for unrecognized conditions
    }
}

}
