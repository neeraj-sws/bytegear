<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Controller;
use App\Models\Edm;
use App\Models\EdmCategory;
use App\Models\Product;
use App\Models\Scheme;
use App\Models\SchemeItems;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
class CommonController extends Controller
{
    public function getDistSchemes(): JsonResponse
    {
        $schemesData = Scheme::where('status', 1)->get();
        return response()->json([
            'status' => 200,
            'message' => 'Schemes Data.',
            'data' => $schemesData
        ]);
    }

    public function getEdmCategory(): JsonResponse
    {
        $catData = EdmCategory::where('status', 1)->get();
        return response()->json([
            'status' => 200,
            'message' => 'Category Data.',
            'data' => $catData
        ]);
    }

    public function schemeProducts(Request $request)
    {
        $schemeId = $request->input('scheme_id');

        if (!empty($schemeId)) {
            $schemesData = SchemeItems::join('add_products', 'add_products.id', '=', 'scheme_items.product_id')
                ->where('scheme_items.schemes_id', $schemeId)
                ->select('scheme_items.*', 'add_products.product_name')
                ->get();

            return response()->json([
                'status' => 200,
                'message' => 'Schemes Data.',
                'data' => $schemesData
            ]);
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Scheme ID is required',
                'data' => []
            ]);
        }
    }

    public function getEdms($id)
    {
        $edmData = Edm::join('upload_images', 'upload_images.id', '=', 'edms.file_id')
            ->where('edms.edm_category_id', $id)
            ->select('upload_images.file')
            ->get();

        if ($edmData->isNotEmpty()) {
            $edmData = $edmData->map(function ($edm) {
                $edm->file = asset('assets/uploads/edm_images/'.$edm->file);
                return $edm;
            });

            return response()->json($edmData, 200);
        } else {
            return response()->json(['error' => 'No EDM found'], 404);
        }
    }

    public function allCity(Request $request)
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
            $allCity = DB::table('regional_zones')
                ->join('all_cities', 'all_cities.id', '=', 'regional_zones.city_id', 'left')
                ->select('all_cities.id', 'all_cities.city_name')
                ->where('regional_zones.distributor_id', $user)
                ->get();

            if ($allCity->isNotEmpty()) {
                return response()->json([
                    'status' => 200,
                    'message' => 'All cities.',
                    'data' => $allCity
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'No cities found for the specified distributor.',
                    'data' => []
                ], 404);
            }
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied.',
            'data' => []
        ], 401);
    }

    public function productItemlist(): JsonResponse
    {
        $productList = Product::all();
        if ($productList->isEmpty()) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $filteredProductList = $productList->map(function ($product) {
            return [
                'id' => $product->id,
                'product_name' => $product->model_num . '|' . $product->product_name . '| MC' . $product->master_cartoon,
                'price' => (int)$product->price,
                'quantity' => $product->quantity
            ];
        });
        return response()->json($filteredProductList);
    }
    
    public function secondaryOrderStatus(Request $request)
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

        $orderData = Order::find($orderId);

        if (!$orderData) {
            return response()->json([
                'status' => 200,
                'message' => 'Order not found',
                'data' => []
            ]);
        }

        if ($request->input('status') == 1) {
            if ($orderData->is_assign == 0) {
                $orderData->update([
                    'is_approve' => 1,
                    'is_assign' => 1,
                    'is_forsed_approve'=> 1,
                    'is_new' => 0,
                    'is_cancel' => 0,
                    'is_reminder' => 1
                ]);
                activity($orderData->id, $orderData->user_id, '15', $orderData->sales_person_id);
                $order = DB::table('orders')
                    ->select('orders.*', 'distributor.phone as disti_phone', 'distributor.full_name', 'sales.full_name as sale_name')
                    ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                    ->leftJoin('distributor as sales', 'sales.id', '=', 'orders.user_id')
                    ->where('orders.id', $orderId)
                    ->first();

                $phone = '91' . $order->disti_phone;
                $templateId = 'secondary_approved_status_for_distributor_newbty';
                $templateArgs = [ucfirst($order->full_name), ucfirst($order->sale_name), $order->id, $order->amount];

                // $this->send_whatsapp_notification($phone, $templateId, $templateArgs);

                return response()->json([
                    'status' => 200,
                    'message' => 'Status updated successfully',
                    'data' => []
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                    'message' => 'Status already updated',
                    'data' => []
                ]);
            }
        } elseif ($request->input('status') == 0) {
        
            if ($orderData->is_cancel == 0 && $orderData->is_assign == 0) {
                $orderData->update([
                    'is_approve' => 0,
                    'is_assign' => 0,
                    'is_new' => 0,
                    'is_cancel' => 1,
                    'checked_status' => 1
                ]);
 activity($orderData->id, $orderData->user_id, '14', $orderData->sales_person_id);
                $order = DB::table('orders')
                    ->select('orders.*', 'distributor.phone as disti_phone', 'distributor.full_name', 'sales.full_name as sale_name')
                    ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                    ->leftJoin('distributor as sales', 'sales.id', '=', 'orders.user_id')
                    ->where('orders.id', $orderId)
                    ->first();

                $phone = '91' . $order->disti_phone;
                $templateId = 'secondary_order_reject_from_distributor_newbty';
                $templateArgs = [ucfirst($order->sale_name), ucfirst($order->full_name), $order->id, $order->amount];

                // $this->send_whatsapp_notification($phone, $templateId, $templateArgs);

                return response()->json([
                    'status' => 200,
                    'message' => 'Status updated successfully',
                    'data' => []
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                    'message' => 'Status already updated',
                    'data' => []
                ]);
            }
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Status not match',
                'data' => []
            ]);
        }
    }
}
