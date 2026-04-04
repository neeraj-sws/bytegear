<?php

namespace App\Http\Controllers\Api\Freight;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Claim;
use App\Models\ClaimProduct;
use App\Models\Customer;
use App\Models\Distributor;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Scheme;
use App\Models\State;
use App\Models\UploadImage;
use App\Models\Zone;
use App\Models\ZoneCity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;


class FreightController extends Controller
{
    public function countStatus(Request $request)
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

        $in_progress = Claim::where('generated_by', $user_id)
            ->where('status', 'in_progress')
            ->count();

        $pending = Claim::where('generated_by', $user_id)
            ->where('status', 'pending')
            ->count();

        $approve = Claim::where('generated_by', $user_id)
            ->where('status', 'approve')
            ->count();

        $reject = Claim::where('generated_by', $user_id)
            ->where('status', 'reject')
            ->count();

        $paid = Claim::where('generated_by', $user_id)
            ->where('status', 'paid')
            ->count();

        $claim_count = Claim::where('generated_by', $user_id)
            ->where('status', '!=', 'reject')
            ->count();

        $freight_amount = Claim::where('generated_by', $user_id)
            ->whereIn('status', ['approve', 'paid'])
            ->sum('approved_freight_amount');

        $pending_claim_amount = Claim::where('generated_by', $user_id)
            ->whereIn('status', ['in_progress', 'pending'])
            ->sum('freight_amount');

        $total_amount = Claim::join('claim_products', 'claim.code', '=', 'claim_products.product_code')
            ->where('claim.generated_by', $user_id)
            ->where('claim.status', '!=', 'reject')
            ->sum(DB::raw('claim_products.price * claim_products.quantity'));

        $response = [
            'user_id' => $user_id,
            'status_counts' => [
                'in_progress' => $in_progress,
                'pending' => $pending,
                'approve' => $approve,
                'reject' => $reject,
                'paid' => $paid,
                'claim_count' => $claim_count,
                'freight_amount' => $freight_amount,
                'billing_amount' => $total_amount,
                'pending_claim_amount' => $pending_claim_amount,
            ],
        ];
        return response()->json($response);
    }

    public function searchStatus(Request $request)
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

        $validator = Validator::make($request->all(), [
            'search' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $search = $request->input('search');

        $claim = Claim::where('search_id', $search)->first();
        if ($claim) {
            return response()->json([
                'status' => 200,
                'message' => 'You have successfully tracked the Claim Status.',
                'claimStatus' => $claim->status,
            ], 200);
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid Search ID.',
                'claimStatus' => [],
            ], 401);
        }
    }

    public function stateList()
    {
        $states = State::all();

        if ($states->isNotEmpty()) {
            $filteredStates = $states->map(function ($state) {
                return [
                    'id' => $state->id,
                    'state' => $state->state_title,
                ];
            });

            return response()->json($filteredStates, 200);
        } else {
            return response()->json([
                'error' => 'No states found'
            ], 404);
        }
    }


    public function zoneCityList(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'state_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $stateId = $request->input('state_id');

        $cityIds = Zone::where('state', $stateId)->pluck('id');

        if ($cityIds->isNotEmpty()) {
            $cityData = ZoneCity::join('all_cities', 'all_cities.id', '=', 'zone_city.city_id')
                ->whereIn('zone_city.zone_id', $cityIds)
                ->select('zone_city.*', 'all_cities.city_name')
                ->get();

            return response()->json([
                'status' => 200,
                'message' => 'City data fetched successfully.',
                'data' => $cityData,
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'No cities found for the provided state.',
                'data' => [],
            ]);
        }
    }

    public function saveProduct(Request $request)
    {
        $rules = [
            'product_code' => 'required|string',
            'product_id' => 'required|exists:add_products,id',
            'quantity' => 'required|numeric|gt:0',
            'price' => 'required|numeric|gt:0',
        ];

        $decodedData = getTokenInfo($request);
        if ($decodedData['status'] == 0) {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => []
            ]);
        }
        $user_id = $decodedData['data']->data->id;

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 401,
                'message' => $validator->errors(),
                'data' => []
            ], 401);
        }

        if ($decodedData) {

            $data = [
                'product_code' => $request->input('product_code'),
                'product_id' => $request->input('product_id'),
                'quantity' => $request->input('quantity'),
                'price' => $request->input('price'),
                'user_id' => $user_id,
            ];

            $claimProduct = ClaimProduct::create($data);

            return response()->json([
                'status' => 200,
                'message' => 'Claim Product saved successfully.',
                'data' => [
                    'id' => $claimProduct->id,
                ]
            ], 200);
        }

        return response()->json([
            'status' => 401,
            'message' => 'Access denied',
            'data' => [],
        ], 401);
    }

    public function getProducts(Request $request)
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

        $product_code = $request->input('product_code');

        if (!$product_code) {
            return response()->json([
                'status' => 400,
                'message' => 'Product code is required.',
                'data' => []
            ], 400);
        }

        $products = ClaimProduct::select('claim_products.*', 'add_products.product_name', 'add_products.id as product_id')
            ->leftJoin('add_products', 'claim_products.product_id', '=', 'add_products.id')
            ->where('claim_products.product_code', $product_code)
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'status' => 400,
                'message' => 'Products not found.',
                'data' => []
            ], 400);
        }

        $product_items = $products->map(function ($item) {
            $total_price = $item->price * $item->quantity;
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'product_code' => $item->product_code,
                'product_id' => $item->product_id,
                'product_name' => $item->product_name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
                'total_price' => $total_price,
            ];
        });

        return response()->json([
            'status' => 200,
            'message' => 'Products found.',
            'data' => $product_items
        ], 200);
    }

    public function updateItemUser(Request $request)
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

            $validator = Validator::make($request->all(), [
                'item_name' => 'required|exists:add_products,id',
                'quantity' => 'required|numeric|gt:0',
                'price' => 'required|numeric|gt:0',
                'id' => 'required|exists:claim_products,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 401,
                    'message' => $validator->errors(),
                    'data' => [],
                ], 401);
            }

            $data = [
                'product_id' => $request->input('item_name'),
                'quantity' => $request->input('quantity'),
                'price' => $request->input('price'),
            ];

            $claimProduct = ClaimProduct::find($request->input('id'));
            if ($claimProduct) {
                $claimProduct->update($data);

                return response()->json([
                    'status' => 200,
                    'message' => 'Item updated successfully.',
                    'data' => [],
                ], 200);
            }

            return response()->json([
                'status' => 404,
                'message' => 'Claim Product not found.',
                'data' => [],
            ], 404);
        } else {
            return response()->json([
                'status' => 401,
                'message' => 'Access denied',
                'data' => [],
            ], 401);
        }
    }

    public function deleteProduct(Request $request)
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

        $data = $request->all();

        if ($data) {
            $product = ClaimProduct::find($data['id']);

            if ($product) {
                $product->delete();

                return response()->json([
                    'status' => 200,
                    'message' => 'Product delete successful.',
                    'data' => []
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Product not found.',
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


    public function addClaim(Request $request)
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

        $validator = Validator::make($request->all(), [
            'invoice_no' => 'required|unique:claim,invoice_no',
            'freight_amount' => 'required|numeric',
            'distributor_id' => 'required',
            'invoice_image' => 'required',
            'product_id' => 'nullable|required',
            'transport_receipt' => 'required',
            'purchase_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->first()
            ], 401);
        }
        $purchase_date = date('Y-m-d', strtotime($request->input('purchase_date')));
        $current_date = date('Y-m-d', strtotime('-15 days'));

        if ($purchase_date < $current_date) {
            return response()->json([
                'error' => 'You can only claim within the last 15 days.'
            ], 401);
        }

        $items = ClaimProduct::where('product_code', $request->input('code'))->get();

        if ($items->isEmpty()) {
            return response()->json([
                'message' => 'Please Add at least one product in the claim.'
            ], 401);
        }
        $total_amount = 0;
        foreach ($items as $item) {
            $total_amount += $item->price * $item->quantity;
        }

        $expected_amount = 10000;

        if ($total_amount < $expected_amount) {
            return response()->json([
                'message' => 'The minimum claim amount is 10000.'
            ], 400);
        }

        $track_code = $this->generate_uuid();

        $claimdata = [
            'purchase_date' => $purchase_date,
            'invoice_no' => $request->input('invoice_no'),
            'code' => $request->input('code'),
            'product_id' => $request->input('product_id') ?? 0,
            'freight_amount' => $request->input('freight_amount'),
            'claim_details' => $request->input('claim_details'),
            'generated_by' => $user_id,
            'distributor_id' => $request->input('distributor_id'),
            'invoice_image' => $request->input('invoice_image'),
            'total_amount' => $total_amount,
            'transport_receipt' => $request->input('transport_receipt'),
            'search_id' => $track_code,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        // echo '<pre>';print_R($claimdata);die;

        $claim = Claim::create($claimdata);

        if (!$claim) {
            return response()->json([
                'error' => 'Failed to submit claim. Please try again later.'
            ], 500);
        }
        $result = DB::table('claim')
            // ->join('add_products', 'add_products.id', '=', 'claim.product_id')
            ->where('claim.id', $claim->id)
            // ->select('claim.*', 'add_products.product_name')
            ->first();

        $user = Customer::where('id', $user_id)->where('is_claim_user', 1)->first();

        try {
            
            $userEmail = $user->email;
            $userSubject = 'Your Claim Submission is Successfully Sumbited' . ' | DATE ' . now()->format('d/m/Y') . ' | Amount ₹ ' . $claim->total_amount;
                 
            $data['user'] = $user;
            $data['claim'] = $claim;
            $userview='email_template.claim';

            secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
              
            return response()->json([
                'status' => 200,
                'message' => 'Claim Submitted Successfully. Email sent to user.',
                'data' => [
                    'claim_id' => $result->id,
                    'product' => $result->product->name ?? 'Product name not available',
                ],
                'search_id' => $track_code,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Error sending email. Claim Submitted Successfully.',
                'data' => [
                    'claim_id' => $result->id,
                    'product' => $result->product->name ?? 'Product name not available',
                ],
                'search_id' => $track_code,
            ]);
        }
    }
   

    public function distributorName_get(Request $request)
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

        if ($user_id) {
            $user = Customer::find($user_id);

            if (!$user) {
                return response()->json([
                    "status" => 401,
                    "message" => "User not found",
                    "data" => []
                ], 401);
            }

            $distributors = Distributor::join('regional_zones', 'regional_zones.distributor_id', '=', 'distributor.id')
                ->where('regional_zones.zone_id', $user->zone_id)
                ->where('distributor.role', 0)
                ->where('distributor.status', 1)
                ->where('distributor.type', 't1')
                ->select('distributor.id', 'distributor.full_name', 'regional_zones.zone_id')
                ->get();

            if ($distributors->isNotEmpty()) {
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
                    "status" => 200,
                    "message" => "No distributor found",
                    "data" => []
                ], 200);
            }
        } else {
            return response()->json([
                "status" => 401,
                "message" => "Access denied",
                "data" => []
            ], 401);
        }
    }


    public function claimHistory_post(Request $request)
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

        $validator = Validator::make($request->all(), [
            'value' => 'nullable|in:1,2,3,4,5,6,7',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ], [
            'value.in' => "Invalid value for 'days'. Allowed values are 1 through 7.",
            'start_date.date' => 'The start date must be a valid date.',
            'end_date.date' => 'The end date must be a valid date.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()->first(),
                'data' => []
            ], 400);
        }


        $days = $request->input('value');
        $start = $request->input('start_date');
        $end = $request->input('end_date');

        $startDate = null;
        $endDate = null;

        switch ($days) {
            case 1:
                $startDate = Carbon::now()->subDays(7)->format('Y-m-d');
                $endDate = Carbon::now()->format('Y-m-d');
                break;
            case 2:
                $startDate = Carbon::now()->subDays(15)->format('Y-m-d');
                $endDate = Carbon::now()->format('Y-m-d');
                break;
            case 3:
                $startDate = Carbon::now()->subDays(30)->format('Y-m-d');
                $endDate = Carbon::now()->format('Y-m-d');
                break;
            case 4:
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
            case 5:
                $startDate = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
                break;
            case 6:
                $startDate = Carbon::now()->subYear()->format('Y-m-d');
                $endDate = Carbon::now()->format('Y-m-d');
                break;
            case 7:
                if (!$start || !$end) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Start date and end date are required for date range',
                        'data' => []
                    ], 400);
                }

                $startDate = Carbon::parse($start)->format('Y-m-d');
                $endDate = Carbon::parse($end)->format('Y-m-d');

                if (Carbon::parse($endDate)->lt($startDate)) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'End date must be after start date',
                        'data' => []
                    ], 400);
                }
                break;
        }

        $claimsQuery = Claim::select([
            'users.id AS user_id',
            'users.full_name',
            'users.phone',
            'claim.claim_details',
            'claim.purchase_date',
            'claim.invoice_no',
            'claim.code',
            'claim.total_boxes',
            'claim.freight_amount',
            'claim.total_amount',
            'claim.status',
            'claim.search_id',
            'invoice_images.file AS invoice_image',
            'transport_receipt_images.file AS transport_receipt',
            'add_products.product_name',
            'claim_products.product_code',
            'claim.id',
            'claim_products.user_id',
            'claim_products.quantity',
            'claim_products.price',
            'distributor.full_name AS distributor_name',
            'claim.approved_freight_amount',
            'claim.is_schemes_user',
            'schemes.heading as scheme_heading',
            'schemes.cat_type as schemes_type',
            'schemes.cat_value as schemes_value',
            'claim.claim_sattelement_reason'
        ])
            ->join('users', 'users.id', '=', 'claim.generated_by')
            ->leftJoin('schemes', 'schemes.id', '=', 'claim.shcemes_id')
            ->leftJoin('distributor', 'distributor.id', '=', 'claim.distributor_id')
            ->leftJoin('claim_products', 'claim.code', '=', 'claim_products.product_code')
            ->leftJoin('add_products', 'add_products.id', '=', 'claim_products.product_id')
            ->leftJoin('upload_images AS invoice_images', 'invoice_images.id', '=', 'claim.invoice_image')
            ->leftJoin('upload_images AS transport_receipt_images', 'transport_receipt_images.id', '=', 'claim.transport_receipt')
            ->where('claim_products.user_id', $user_id);

        if ($startDate && $endDate) {
            
            $claimsQuery->whereBetween('claim.updated_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $last_id = $request->input('last_id');
        if ($last_id) {
            $claimsQuery->where('claim.id', '>', $last_id);
        }

        $claimsQuery->orderBy('id', 'desc');
            // ->limit(10);

        $claims = $claimsQuery->get();

        if ($claims->isNotEmpty()) {
            $formattedData = [];
            foreach ($claims as $claim) {
                $total_amount = $claim->quantity * $claim->price;

                if (!isset($formattedData[$claim->code])) {
                    $formattedData[$claim->code] = [
                        'user_id' => $claim->user_id,
                        'claim_id' => $claim->id,
                        'full_name' => $claim->full_name,
                        'phone' => $claim->phone,
                        'claim_details' => $claim->claim_sattelement_reason,
                        'purchase_date' => $claim->purchase_date,
                        'invoice_no' => $claim->invoice_no,
                        'freight_amount' => $claim->freight_amount,
                        'status' => $claim->status,
                        'approved_freight_amount' => $claim->approved_freight_amount,
                        'is_schemes_user' => $claim->is_schemes_user,
                        'invoice_image_url' => asset('uploads/users/' . $claim->invoice_image),
                        'transport_receipt_url' => asset('uploads/users/' . $claim->transport_receipt),
                        'search_id' => $claim->search_id,
                        'scheme_heading' => $claim->scheme_heading,
                        'schemes_type' => $claim->schemes_type,
                        'schemes_value' => $claim->schemes_value,
                        'distributor_name' => $claim->distributor_name ?: 'N/A',
                        'product_names' => [],
                        'product_code' => $claim->product_code,
                        'quantities' => [],
                        'prices' => [],
                        'total_amount' => 0,
                        'value' => $days
                    ];
                }

                $formattedData[$claim->code]['prices'][] = $claim->price;
                $formattedData[$claim->code]['quantities'][] = $claim->quantity;
                $formattedData[$claim->code]['product_names'][] = $claim->product_name;

                $formattedData[$claim->code]['total_amount'] += $total_amount;
            }

            foreach ($formattedData as &$claim) {
                $claim['product_names'] = implode(', ', $claim['product_names']);
                $claim['quantities'] = implode(', ', $claim['quantities']);
                $claim['prices'] = implode(', ', $claim['prices']);
            }

            $formattedData = array_values($formattedData);

            return response()->json($formattedData, 200);
        } else {
            return response()->json([], 404);
        }
    }

    public function claimuserLogout(Request $request)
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
            $user = Customer::find($user_id);

            if ($user) {
                $user->update(['token' => '']);
                return response()->json([
                    "status" => 200,
                    "message" => "Logout Successfully.",
                    "data" => []
                ], 200);
            } else {
                return response()->json([
                    "status" => 404,
                    "message" => "User not found.",
                    "data" => []
                ], 404);
            }
        } else {
            return response()->json([
                "status" => 401,
                "message" => "Access denied",
                "data" => []
            ], 401);
        }
    }



    public function signUp_post(Request $request)
    {
        
        $decodedData = getTokenInfo($request);
        // if ($decodedData['status'] == 0) {
        //     return response()->json([
        //         'status' => 401,
        //         'message' => 'Access denied',
        //         'data' => []
        //     ]);
        // }
        $decodeData = $decodedData['data']->data->id ?? null;

        $user_type = $decodeData ?? $request->input('user_type');
        $user_id = $request->input('user_id');
        
        $validator = Validator::make($request->all(), [
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'address' => 'required',
            'city' => 'required|integer',
            'banifaciery_name' => 'required',
            'account_no' => 'required|numeric|unique:users,account_no',
            'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
            'chaque_image' => 'required',
            'state' => 'required|integer',
            'file_id' => 'required',
        ], [
            'required' => '{field} is Required.',
            'integer' => '{field} must be a valid integer.',
            'unique' => 'The {field} already exists.',
            'regex' => 'The {field} format is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 404,
                'message' => $validator->errors()->all(),
                'data' => []
            ], 404);
        }

        if ($request->input('chaque_image') == 'null') {
            return response()->json([
                'status' => 404,
                'message' => ['Cheque Image is Required'],
                'data' => []
            ], 404);
        }

        $zoneCity = DB::table('zone_city')->where('id', $request->input('city'))->first();

        $file = $request->input('file_id');
        $chaque_image = $request->input('chaque_image');
        
        $new_data = [
            'gstNo' => $request->input('gst_no'),
            'email' => $request->input('email'),
            'full_name' => $request->input('full_name'),
            'address' => $request->input('address'),
            // 'file_id' => $file,
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'banifaciery_name' => $request->input('banifaciery_name'),
            'account_no' => $request->input('account_no'),
            'ifsc_code' => $request->input('ifsc_code'),
            // 'chaque_image' => $chaque_image,
            'zone_id' => $zoneCity->zone_id ?? null,
            // 'is_profile' => 1,
            'is_claim_user' => 1,
        ];

// echo '<pre>';print_r($new_data);die;
        if ($user_type == 0) {
            $new_data['phone'] = $request->input('phone');
        }

        if ($user_type == 1 && $user_id) {
            $current_user = Customer::find($user_id);

            if ($current_user && $current_user->is_profile == 1) {
                return response()->json([
                    'status' => 400,
                    'message' => 'This user already exists with different data.',
                    'data' => []
                ], 400);
            }

            $current_user->update($new_data);

            $userclaimdata = DB::table('users')
                ->select('users.*', 'upload_images.file', 'all_states.state_title')
                ->leftJoin('upload_images', 'upload_images.id', '=', 'users.file_id')
                ->leftJoin('all_states', 'all_states.id', '=', 'users.state')
                ->where('users.id', $user_id)
                ->first();

            if ($userclaimdata) {
                return response()->json([
                    'status' => 200,
                    'message' => 'User updated successfully.',
                    'data' => $new_data,
                    'user_id' => $user_id,
                    'state' => $userclaimdata->state_title,
                    'file' => asset('assets/uploads/users/' . $userclaimdata->file),
                ], 200);
            } else {
                return response()->json([
                    'status' => 500,
                    'message' => 'Failed to update user. Please try again later.',
                    'data' => []
                ], 500);
            }
        } else {
            $user = Customer::create($new_data);
            $user->file_id = $file;
            $user->chaque_image = $chaque_image;
            $user->is_profile = 1;
            $user->user_type = 1;
            $user->save();

            if ($user) {
                $user_id = $user->id;

                $userclaimdata = DB::table('users')
                    ->select('users.*', 'upload_images.file', 'all_states.state_title')
                    ->leftJoin('upload_images', 'upload_images.id', '=', 'users.file_id')
                    ->leftJoin('all_states', 'all_states.id', '=', 'users.state')
                    ->where('users.id', $user_id)
                    ->first();

                if ($userclaimdata) {
                    $this->send_whatsapp_notification($userclaimdata->phone);
                    return response()->json([
                        'status' => 200,
                        'message' => 'User registered successfully.',
                        'data' => $new_data,
                        'user_id' => $user_id,
                        'state' => $userclaimdata->state_title,
                        'file' => asset('assets/uploads/users/' . $userclaimdata->file),
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Failed to register. Please try again later.',
                        'data' => []
                    ], 500);
                }
            } else {
                return response()->json([
                    'status' => 500,
                    'message' => 'Failed to insert user data. Please try again later.',
                    'data' => []
                ], 500);
            }
        }
    }


    public function resendOtpPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|digits:10',
        ], [
            'phone.required' => 'The phone number field is required.',
            'phone.digits' => 'The phone number must be exactly 10 digits.',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => 404,
                'message' => $validator->errors()->first(),
                'data' => []
            ], 404);
        }

        $phone = $request->input('phone');

        $user = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

        if (!$user) {
            return response()->json([
                'status' => 404,
                'message' => 'User not found with this phone number.',
                'data' => []
            ], 404);
        }

        if ($phone === '9999999999') {
            return response()->json([
                'status' => 401,
                'message' => 'OTP update not allowed for this number.',
                'data' => []
            ], 401);
        }

        // Generate OTP
        $otp = $this->generateOtp();

        $user->update([
            'otp' => $otp,
            'updated_at' => now(),
            'otp_expired' => 0,
        ]);

        if ($this->getOtpMessage($user)) {
            return response()->json([
                'status' => 200,
                'message' => 'OTP sent successfully.',
                'data' => []
            ], 200);
        }

        return response()->json([
            'status' => 500,
            'message' => 'Failed to send OTP, please try again later.',
            'data' => []
        ], 500);
    }
    private function generateOtp()
    {
        return rand(100000, 999999);
    }

    // public function requestUserOtp(Request $request)
    // {

    //     $validator = Validator::make($request->all(), [
    //         'phone' => 'required|digits:10',
    //     ], [
    //         'phone.required' => 'The phone number field is required.',
    //         'phone.digits' => 'The phone number must be exactly 10 digits.',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 404,
    //             'message' => $validator->errors()->first(),
    //             'data' => []
    //         ], 404);
    //     }
    //     $phone = $request->input('phone');

    //     $user = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => 400,
    //             'message' => 'User is not registered.',
    //             'data' => []
    //         ], 400);
    //     }

    //     $verifiedUser = Customer::where('phone', $phone)->where('is_verify', 1)->where('is_claim_user', 1)->first();

    //     if (!$verifiedUser) {
    //         return response()->json([
    //             'status' => 404,
    //             'message' => 'User not found with this phone number.',
    //             'data' => []
    //         ], 404);
    //     }

    //     if ($phone == '9999999999') {
    //         return response()->json([
    //             'status' => 401,
    //             'message' => 'OTP update not allowed for this number.',
    //             'data' => []
    //         ], 401);
    //     }

    //     $otp = $this->generateOTP();
    //     $updatedData = [
    //         'otp' => $otp,
    //         'updated_at' => Carbon::now(),
    //         'otp_expired' => 0,
    //     ];
    //     $user->update($updatedData);

    //     $updatedUser = Customer::find($user->id);

    //     if ($this->getOtpMessage($updatedUser)) {
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'OTP sent successfully.',
    //             'data' => [
    //                 'user_type' => $updatedUser->user_type,
    //                 'is_profile' => $updatedUser->is_profile
    //             ]
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'status' => 500,
    //             'message' => 'Failed to send OTP, please try again later.',
    //             'data' => []
    //         ], 500);
    //     }
    // }
    
    public function requestUserOtp(Request $request)
{
    $validator = Validator::make($request->all(), [
        'phone' => 'required|digits:10',
    ], [
        'phone.required' => 'The phone number field is required.',
        'phone.digits' => 'The phone number must be exactly 10 digits.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'message' => $validator->errors()->first(),
            'data' => []
        ], 400);
    }

    $phone = $request->input('phone');

    $userr = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();
    $user_type = $userr ? (int)$userr->user_type : 0;

    if (!$userr) {
        return response()->json([
            'status' => 400,
            'message' => 'User is not registered.',
            'data' => []
        ], 400);
    }

    $verifiedUser = Customer::where('phone', $phone)->where('is_verify', 1)->where('is_claim_user', 1)->first();
    $users = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

    if (!$users) {
        return response()->json([
            'status' => 404,
            'message' => 'User not found with this phone number.',
            'data' => []
        ], 404);
    }

    if (!$verifiedUser) {
        return response()->json([
            'status' => 401,
            'message' => 'account not verified yet.',
            'data' => []
        ], 401);
    }

    if ($phone == '9999999999') {
        return response()->json([
            'status' => 401,
            'message' => 'OTP update not allowed for this number.',
            'data' => []
        ], 401);
    }

    $otp = $this->generateOTP();
    // $verifiedUser->update([
    //     'otp' => $otp,
    //     'updated_at' => now(),
    //     'otp_expired' => 0
    // ]);
    
    $verifiedUser->otp = $otp;
    $verifiedUser->updated_at = now();
    $verifiedUser->otp_expired = 0;
    $verifiedUser->save();

 
    $updatedUser = Customer::find($verifiedUser->id);

    if ($this->getOtpMessage($updatedUser)) {
       
        return response()->json([
            'status' => 200,
            'message' => 'OTP sent successfully.',
            'data' => [
                'user_type' => $updatedUser->user_type,
                'is_profile' => $updatedUser->is_profile
            ]
        ], 200);
    } else {
        return response()->json([
            'status' => 500,
            'message' => 'Failed to send OTP, please try again later.',
            'data' => []
        ], 500);
    }
}


    public function userLogin(Request $request)
    {
        // Validate request input
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'phone' => 'required',
            'fcm_web_token' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 401,
                'message' => 'The OTP and phone number are required.',
                'data' => []
            ], 401);
        }

        $phone = $request->input('phone');
        $otp = $request->input('otp');
        $fcm_web_token = $request->input('fcm_web_token');

        // Find user
        $user = Customer::where('phone', $phone)->where('otp', $otp)->first();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Invalid OTP.',
                'data' => []
            ], 401);
        }

        if (!$user->is_verify) {
            return response()->json([
                'status' => 401,
                'message' => 'This user is not verified.',
                'data' => []
            ], 401);
        }

        if (!$user->is_profile) {
            return response()->json([
                'status' => 400,
                'message' => 'User must complete signup before logging in.',
                'data' => ['id' => $user->id]
            ], 400);
        }

        $special_phone = '9999999999';
        $special_otp = '123456';
        $otp_validity_duration = 60;

        $current_time = now()->timestamp;
        $otp_timestamp = strtotime($user->updated_at);

        if ($user->phone !== $special_phone || $user->otp !== $special_otp) {
            if (($current_time - $otp_timestamp) > $otp_validity_duration) {
                $user->update(['otp_expired' => 1, 'otp' => null]);

                return response()->json([
                    'status' => 401,
                    'message' => 'OTP has expired. Please request a new OTP.',
                    'data' => []
                ], 401);
            }
        }

        $secret_key = config('jwt.secret_key');
        $issuer_claim = config('jwt.issuer_claim');
        $audience_claim = config('jwt.audience_claim');
        $expire_claim = $current_time + 86400;

        $user_data = Customer::leftJoin('upload_images', 'upload_images.id', '=', 'users.file_id')
            ->leftJoin('all_states', 'all_states.id', '=', 'users.state')
            ->where('users.id', $user->id)
            ->select('upload_images.file', 'all_states.state_title', 'users.user_type')
            ->first();

        if (!$user_data) {
            return response()->json([
                'status' => 404,
                'message' => 'User data not found.',
                'data' => []
            ], 404);
        }

        $token_data = [
            'id' => $user->id,
            'full_name' => $user->full_name,
            'phone' => $user->phone,
            'file' => url('uploads/users/' . $user_data->file),
            'address' => $user->address,
            'gstNo' => $user->gstNo,
            'city' => $user->city,
            'state' => $user_data->state_title,
            'email' => $user->email,
            'time' => $current_time - $otp_timestamp,
            'is_profile' => $user->is_profile,
            'user_type' => $user_data->user_type
        ];

        $token = [
            "iss" => $issuer_claim,
            "aud" => $audience_claim,
            "iat" => $current_time,
            "exp" => $expire_claim,
            "data" => $token_data
        ];

        $jwt = JWT::encode($token, $secret_key, 'HS256');

        $user->update(['token' => $jwt]);

        return response()->json([
            'status' => 200,
            'message' => 'You are logged in successfully.',
            'data' => $token_data,
            'token' => $jwt
        ], 200);
    }


    // public function sendOtp(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'phone' => 'required|digits:10',
    //     ], [
    //         'phone.required' => 'The phone number field is required.',
    //         'phone.digits' => 'The phone number must be exactly 10 digits.',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 400,
    //             'message' => $validator->errors()->first(),
    //             'data' => []
    //         ], 400);
    //     }

    //     $phone = $request->input('phone');

    //     $existingUser = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

    //     if ($existingUser) {
    //         return response()->json([
    //             'status' => 400,
    //             'message' => 'Phone number already exists.',
    //             'data' => []
    //         ], 400);
    //     }

    //     $otp = $this->generateOTP();
    //     $otpStorage[$phone] = $otp;
    //     $user_type = isset($existingUser->user_type) ? (int)$existingUser->user_type : 0;
    //     $updatedUser = Customer::where('phone', $phone)->first();
        
    //     if ($this->getOtpMessage($updatedUser)) {
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'OTP sent successfully.',
    //             'data' => [
    //                 'otp' => $otp,
    //                 'user_type' => $user_type
    //             ]
    //         ], 200);
    //     } else {
    //         return response()->json([
    //             'status' => 500,
    //             'message' => 'Failed to send OTP. Please try again later.',
    //             'data' => []
    //         ], 500);
    //     }
    // }
    
     public function sendOtp(Request $request)
    {
        $phone = $request->input('phone');

        if (empty($phone)) {
            return response()->json([
                'status' => 404,
                'message' => 'The phone number field is required.',
                'data' => []
            ], 404);
        }

        $existingUser = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

        if ($existingUser) {
            return response()->json([
                'status' => 400,
                'message' => 'Phone number already exists.',
                'data' => []
            ], 400);
        }

        $otp = $this->generateOTP();

        session([$phone => $otp]);
        
        $userType = $existingUser->user_type ?? 0;
        $result = $this->getOtpMessage((object) ['phone' => $phone, 'otp' => $otp]);

        if ($result) {
            return response()->json([
                'status' => 200,
                'message' => 'OTP sent successfully.',
                'data' => [
                    'otp' => $otp,
                    'user_type' => (int) $userType
                ]
            ], 200);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to send OTP. Please try again later.',
                'data' => []
            ], 500);
        }
    }

    public function userResendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|digits:10',
        ], [
            'phone.required' => 'The phone number field is required.',
            'phone.digits' => 'The phone number must be exactly 10 digits.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()->first(),
                'data' => []
            ], 400);
        }

        $phone = $request->input('phone');

        $existingUser = Customer::where('phone', $phone)->where('is_claim_user', 1)->first();

        if ($existingUser) {
            return response()->json([
                'status' => 400,
                'message' => 'Phone number already exists.',
                'data' => []
            ], 400);
        }

        $otp = $this->generateOTP();

        cache([$phone => $otp], 10);

        $updatedUser = Customer::where('phone', $phone)->first();
        if ($this->getOtpMessage($updatedUser)) {
            return response()->json([
                'status' => 200,
                'message' => 'OTP sent successfully.',
                'data' => [
                    'otp' => $otp
                ]
            ], 200);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Failed to send OTP. Please try again later.',
                'data' => []
            ], 500);
        }
    }

    // New 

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


        $distributor = Distributor::find($user_id);

        if ($distributor) {
            $category = Category::find($distributor->category);
        }

        $columns = [
            'orders.*',
            'upload_images.file',
            'distributor.full_name as distributorName',
            'distributor_attachment.file as distributorFile'
        ];

        $query = Order::leftJoin('upload_images', 'upload_images.id', '=', 'orders.file_id')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->leftJoin('upload_images as distributor_attachment', 'distributor_attachment.id', '=', 'orders.distributor_attachment')
            ->select($columns)
            ->where('orders.is_cancel', 0);

        $where = '';
        if ($distributor) {
            if ($distributor->is_admin == 0 || $distributor->is_admin == 1) {
                if ($distributor->category == $category->id && $category->title == 'in_house') {
                    $where = '(sales_person_id = ' . $user_id . ' OR distributor_other = ' . $user_id . ')';
                } elseif ($distributor->category == $category->id && $category->title == 'third_party') {
                    $where = 'distributor_third_party = ' . $user_id;
                }

                $type = strtolower(trim($request->type));
                switch ($type) {
                    case 'pending':
                        $query->where('orders.is_hold', 1)->where('orders.status', 0);
                        break;
                    case 'unassign':
                        $query->where('orders.is_new', 1)->where('orders.status', 0);
                        break;
                    case 'dispatched':
                        $query->where('orders.is_dispatch', 1)->where('orders.status', 0);
                        break;
                    case 'delivery':
                        $query->where('orders.status', 1);
                        break;
                    default:
                        break;
                }

                $search = trim($request->search);
                if ($search) {
                    $query->where('orders.party_name', 'like', '%' . $search . '%');
                }
            }
        }

        $start = $request->last_id;
        if (!empty($start)) {
            $query->where('orders.id', '<', (int) $start);
        }

        $orders = $query->where('party_id',$user_id)->orderBy('orders.id', 'desc')->limit(10)->get();

        $order_data = [];

        foreach ($orders as $order) {
            $items = OrderItem::where('order_code', $order->code)->get();
            $qty = 0;
            foreach ($items as $item) {
                $qty += $item->price * $item->quantity;
            }

            $images = [];
            if ($order->file) {
                $files = explode(',', $order->file);
                foreach ($files as $file) {
                    $images[] = asset('assets/uploads/order/' . $file);
                }
            }

            $distributor_files = [];
            if ($order->distributorFile) {
                $files = explode(',', $order->distributorFile);
                foreach ($files as $file) {
                    $distributor_files[] = asset('assets/uploads/order/' . $file);
                }
            }

            $orderStatus = '';
            if ($order->is_hold == 1) {
                $orderStatus = 'pending';
            } elseif ($order->is_new == 1) {
                $orderStatus = 'unassigned';
            } elseif ($order->is_dispatch == 1) {
                $orderStatus = 'dispatched';
            } elseif ($order->is_cancel == 1) {
                $orderStatus = 'cancelled';
            } elseif ($order->status == 1) {
                $orderStatus = 'delivered';
            } elseif ($order->is_assign == 1) {
                $orderStatus = 'assigned';
            }

            $order_item = [
                'orderId' => $order->id,
                'partyName' => $order->party_name,
                'paymentTerm' => $order->payment_term,
                'dispachedDetails' => $order->dispached,
                'deliveryRemark' => $order->delivery_remark,
                'remark' => $order->remark,
                'items' => count($items),
                'amount' => $qty,
                'createdDate' => $order->created_at->format('Y-m-d H:i:s'),
                'city' => $order->city,
                'distributorName' => $order->distributorName,
                'file' => $images,
                'pod' => $distributor_files,
                'orderStatus' => $orderStatus
            ];

            $order_data[] = $order_item;
        }

        if (!empty($order_data)) {
            return response()->json([
                'status' => 200,
                'message' => 'Data found.',
                'order' => $order_data
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Data not found.',
                'order' => []
            ]);
        }
    }

    public function orderDetail(Request $request)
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
            $user = Customer::find($user_id);

            if ($user) {
                $order = DB::table('orders')
                    ->leftJoin('upload_images', 'upload_images.id', '=', 'orders.delivery_file')
                    ->leftJoin('distributor', 'distributor.id', '=', 'orders.distributor_id')
                    ->leftJoin('distributor as distuser', 'distuser.id', '=', 'orders.sales_person_id')
                    ->leftJoin('all_cities', 'all_cities.id', '=', 'orders.city')
                    ->select(
                        'orders.*',
                        'upload_images.file as pod_file',
                        'distributor.full_name as distributor_name',
                        'distuser.full_name as salesperson_name',
                        'all_cities.city_name'
                    )
                    ->where('orders.id', $order_id)
                    ->first();

                if ($order) {
                    $items = DB::table('order_item')
                        ->leftJoin('add_products', 'add_products.id', '=', 'order_item.item_name')
                        ->select('order_item.*', 'add_products.product_name as product_name')
                        ->where('order_item.order_code', $order->code)
                        ->get();

                    $total = $items->sum(function ($item) {
                        return $item->price * $item->quantity;
                    });

                    $distributor_files = $order->pod_file ? asset('assets/uploads/order/' . $order->pod_file) : '';

                    $orderStatus = $this->getOrderStatus($order);

                    $remark = $order->remark;

                    $order_data = [
                        'orderId' => $order->id,
                        'partyName' => $order->party_name,
                        'paymentTerm' => $order->payment_term,
                        'dispachedDetails' => $remark,
                        'deliveryRemark' => $order->delivery_remark,
                        'remark' => $order->remark,
                        'items' => count($items),
                        'amount' => $total,
                        'createdDate' => $order->created_at,
                        'city' => $order->city_name,
                        'salespersonName' => $order->salesperson_name ?? '',
                        'distributorName' => $order->distributor_name ?? '',
                        'phone' => $order->number,
                        'pod' => $distributor_files,
                        'orderStatus' => $orderStatus
                    ];

                    $item_array = $items->map(function ($item) {
                        return [
                            'item_id' => $item->id,
                            'order_code' => $item->order_code,
                            'item_name' => $item->product_name,
                            'quantity' => $item->quantity,
                            'price' => $item->price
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
                        'message' => 'Order ID is invalid.',
                        'data' => []
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 200,
                    'message' => 'User not found.',
                    'data' => []
                ]);
            }
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Order ID is required.',
                'data' => []
            ]);
        }
    }

    private function getOrderStatus($order)
    {
        if ($order->is_hold == 1) {
            return 'pending';
        } elseif ($order->is_new == 1) {
            return 'unassigned';
        } elseif ($order->is_dispatch == 1) {
            return 'dispatched';
        } elseif ($order->is_cancel == 1) {
            return 'cancelled';
        } elseif ($order->status == 1) {
            return 'delivered';
        } elseif ($order->is_assign == 1) {
            return 'assigned';
        } else {
            return '';
        }
    }

    // public function addSchemes(Request $request)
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

    //     $validator = Validator::make($request->all(), [
    //         'invoice_no' => 'required|unique:claim,invoice_no',
    //         'distributor_id' => 'required',
    //         'invoice_image' => 'required',
    //         'product_id' => 'required',
    //     ], [
    //         'invoice_no.unique' => 'The Invoice No. field must contain a unique value.',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json(['error' => $validator->errors()->first()], 401);
    //     }

    //     $purchase_date = \Carbon\Carbon::parse($request->input('purchase_date'))->format('Y-m-d');
    //     $current_date = \Carbon\Carbon::now()->subDays(15)->format('Y-m-d');

    //     if ($purchase_date < $current_date) {
    //         return response()->json([
    //             'error' => 'You can only claim within the last 15 days.'
    //         ], 401);
    //     }

    //     $items = ClaimProduct::where('product_code', $request->input('code'))->get();

    //     if ($items->isEmpty()) {
    //         return response()->json(['message' => 'Please Add at least one product in the claim.'], 401);
    //     }

    //     $total_amount = 0;
    //     foreach ($items as $item) {
    //         $total_amount += $item->price * $item->quantity;
    //     }

    //     $track_code = $this->generate_uuid();

    //     $scheme = Scheme::find($request->input('shcemes_id'));
    //     $freight_amount = 0;
    //     if ($scheme && $scheme->cat_type == 'amount') {
    //         $freight_amount = $scheme->cat_value;
    //     }

    //     $claim = Claim::create([
    //         'purchase_date' => $purchase_date,
    //         'invoice_no' => $request->input('invoice_no'),
    //         'code' => $request->input('code'),
    //         'product_id' => $request->input('product_id'),
    //         'freight_amount' => $freight_amount,
    //         'approved_freight_amount' => $freight_amount,
    //         'claim_details' => $request->input('claim_details'),
    //         'generated_by' => $user_id,
    //         'distributor_id' => $request->input('distributor_id'),
    //         'invoice_image' => $request->input('invoice_image'),
    //         'total_amount' => $total_amount,
    //         'search_id' => $track_code,
    //         'is_schemes_user' => 1,
    //         'shcemes_id' => $request->input('shcemes_id'),
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);

    //     // $claimDetails = Claim::select('claim.id', 'add_products.product_name', 'claim.code')
    //     $claimDetails = Claim::select('claim.id','claim.code')
    //         // ->join('add_products', 'add_products.id', '=', 'claim.product_id')
    //         ->where('claim.id', $claim->id)
    //         ->first();

    //     if (!$claim) {
    //         return response()->json(['error' => 'Failed to submit claim. Please try again later.'], 500);
    //     }

    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Schemes Submitted Successfully. Email sent to user.',
    //         'data' => [
    //             'claim_id' => $claimDetails->id,
    //             // 'product' => $claimDetails->product_name,
    //         ],
    //         'search_id' => $track_code,
    //     ]);
    // }
    
     public function addSchemes(Request $request)
    {
        $decodedData = getTokenInfo($request);
        if (!$decodedData) {
            return response()->json(['error' => 'Unauthorized: Token is invalid or expired'], 401);
        }

        $user_id = $decodedData['data']->data->id;

        $validator = Validator::make($request->all(), [
            'invoice_no' => 'required|unique:claim,invoice_no',
            'distributor_id' => 'required',
            'invoice_image' => 'required',
            'product_id' => 'required',
            'purchase_date' => 'required|date',
            'code' => 'required',
            'shcemes_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 401);
        }

        $purchase_date = Carbon::parse($request->purchase_date)->format('Y-m-d');
        $current_date = Carbon::now()->subDays(15)->format('Y-m-d');
        
        if ($purchase_date < $current_date) {
            return response()->json(['error' => 'You can only claim within the last 15 days.'], 401);
        }
        $items = ClaimProduct::where('product_code', $request->code)->get();
        if ($items->isEmpty()) {
            return response()->json(['message' => 'Please Add at least one product in the claim.'], 401);
        }

        $total_amount = $items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $track_code = $this->generate_uuid();

        $scheme = Scheme::find($request->shcemes_id);
        $freight_amount = ($scheme->cat_type == 'amount') ? $scheme->cat_value : 0;
        $claimdata = [
            'purchase_date' => $purchase_date,
            'invoice_no' => $request->invoice_no,
            'code' => $request->code,
            'product_id' => $request->product_id == null ? 0  : $request->product_id,
            'freight_amount' => $freight_amount,
            'approved_freight_amount' => $freight_amount,
            'claim_details' => $request->claim_details,
            'generated_by' => $user_id,
            'distributor_id' => $request->distributor_id,
            'invoice_image' => $request->invoice_image,
            'total_amount' => $total_amount,
            'search_id' => $track_code,
            'is_schemes_user' => 1,
            'shcemes_id' => $request->shcemes_id,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $claim = Claim::create($claimdata);

        if (!$claim) {
            return response()->json(['error' => 'Failed to submit claim. Please try again later.'], 500);
        }

        $user = Customer::where('id', $user_id)->where('is_claim_user', 1)->first();
        $full_name = $user->full_name;

        return response()->json([
            'status' => 200,
            'message' => 'Schemes Submitted Successfully. Email sent to user.',
            'data' => [
                'claim_id' => $claim->id,
                // 'product' => $claim->product_name,
            ],
            'search_id' => $track_code,
        ], 200);
    }


    

    private function send_whatsapp_notification($phone)
    {
        $payload = [
            "type" => "template",
            "templateId" => "customer_registration_message",
            "templateLanguage" => "en",
            "templateArgs" => [],
            "sender_phone" => $phone,
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

            if ($response->successful()) {
                return $response->json();
            } else {

                return null;
            }
        } catch (\Exception $e) {
            return null;
        }
    }



    // Ends Here 
    private function getOtpMessage($user)
    {
        $phone = '91' . $user->phone;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', [
            'type' => 'template',
            'templateId' => 'otp_bytegear_temp',
            'templateLanguage' => 'en',
            'templateArgs' => [
                $user->otp,
            ],
            'sender_phone' => $phone,
        ]);

        if ($response->successful()) {
            return true;
        }
        return false;
    }

    private function generate_uuid()
    {
        return Str::uuid()->toString();
    }
    
     public function fileUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc|max:8192', // 8MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/users/';

            // Store the file
            $file->move(public_path($filePath), $fileName);

            // Save file details in the database
            $upload = UploadImage::create([
                'file' => $fileName,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($upload) {
                return response()->json([
                    "status" => 200,
                    "message" => "File uploaded and data inserted successfully",
                    "data" => [
                        'file_id' => $upload->id,
                        'file_path' => url($filePath . $fileName),
                    ]
                ]);
            } else {
                return response()->json([
                    "status" => 500,
                    "message" => "Failed to insert file data into database"
                ], 500);
            }
        }

        return response()->json([
            "status" => 400,
            "message" => "No file was uploaded"
        ], 400);
    }
    
    public function multiFile(Request $request)
{
    $request->validate([
        'files.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf,doc|max:8192', // 8MB
    ]);

    $file_ids = [];
    $file_error = false;

    if ($request->hasFile('files')) {
        $imageCount = count($request->file('files'));

        foreach ($request->file('files') as $file) {
            // Generate unique file name
            $fileName = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
 $filePath = 'uploads/users/';
            // Store the file in the desired location
            try {
               $file->move(public_path($filePath), $fileName);

                // Insert file information into the database
                $data = [
                    'file'       => $fileName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                $file_id = UploadImage::create($data)->id;

                if ($file_id) {
                    $file_ids[] = $file_id;
                } else {
                    // Database insertion error
                    $file_error = true;
                    return response()->json([
                        'status'  => 500,
                        'message' => 'Database insertion error'
                    ], 500);
                }
            } catch (\Exception $e) {
                // Upload error
                $file_error = true;
                return response()->json([
                    'status'  => 400,
                    'message' => 'File upload error: ' . $e->getMessage()
                ], 400);
            }
        }

        // Response based on file upload success
        if (!$file_error && !empty($file_ids)) {
            return response()->json([
                'status'   => 200,
                'message'  => 'Files uploaded successfully',
                'file_ids' => $file_ids
            ], 200);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'No files were uploaded successfully'
            ], 400);
        }
    } else {
        return response()->json([
            'status'  => 400,
            'message' => 'No files were selected for upload'
        ], 400);
    }
}
    
}
