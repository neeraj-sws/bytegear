<?php

namespace App\Http\Controllers\Api\Auth;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use Validator;
use Response;
use App\Models\Distributor;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    
    public function requestOtp(Request $request)
    { 
        Log::info('requestOtp called', ['request_data' => $request->all()]);
        $validator = Validator::make($request->all(),
            [
                'phone' => 'required',
            ]
        );

        if ($validator->fails()) {
          
            $message_array = ['status'=>'false','message'=>'Please fill all required fields',"error" => "0"];
            
        }else{
            $phone = request()->phone;
            $user = Distributor::where('phone', $phone)
            ->where('status', 1)
            ->where('category', '!=', 0)
            ->first();
          
            if($user){ 
               
                $user->otp =  $this->generateOTP();
                $user->save();
               

                if ($this->get_otp_messege($user)) {
                    $message_array = [
                        'status' => 200,
                        'message' => 'Otp sent successful.',
                        'data' => []
                    ];
                }else{
                    $message_array = [
                        'status' => 401,
                        'message' => 'Otp sent failed ,Please try again later.',
                        'data' => []
                    ];
                }

            } else {
               
                    $user = Distributor::where('other_number', $phone)
                    ->where('status', 1)
                    ->where('category', '!=', 0)
                    ->first();

                     if ($user) {
                        $this->get_otp_messege($user,1);
                        $message_array = [
                            'status' => 200,
                            'message' => 'Otp is- '.$user->otp,
                            'data' => []
                        ];
                     }else{
                        $message_array = [
                            'status' => 401,
                            'message' => 'Invalid credential or account no verified yet.',
                            'data' => []
                        ];
                     }
            }

          
        }

        return response()->json($message_array);
    }



    private function generateOTP()
    { 
        $otp = mt_rand(100000, 999999);
        return $otp;
    }

    public function get_otp_messege($user,$is_other=0)
    { 
        if($is_other == 0){
            $phone = '91' . $user->phone;
        }else{
             $phone = '91' . $user->other_number;
        }
        

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode([
                "type" => "template",
                "templateId" => "otp_bytegear_temp",
                "templateLanguage" => "en",
                "templateArgs" => [
                    $user->otp
                ],
                "sender_phone" => $phone
            ]),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
        ));
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $httpCode != 200) {
            return false;
        }

        return true;
    }


    public function submitOtp(Request $request)
    {
         $validator = Validator::make($request->all(),
            [
                'otp' => 'required',
                'phone' => 'required',
            ]
        );

        if ($validator->fails()) {
            $message_array = ['status'=>'false','message'=>'Please fill all required fields',"error" => "0"];
        }else{

            $phone = request()->phone;
            $otp = request()->otp;
            $device_token = request()->device_token;
            $device_type = 1;

            $is_other=0;
            $user = Distributor::where('phone', $phone)
            ->where('otp', $otp)
            ->first();

            if(!$user){
                $user = Distributor::where('other_number', $phone)
                ->where('otp', $otp)
                ->first();
                $is_other=1;
            }

            if($user){
                $user = Distributor::select(
                    'distributor.*',
                    'distributor.tags',
                    'regional_zones.id as zone_id',
                    'zone.title'
                )
                ->leftJoin('regional_zones', 'regional_zones.distributor_id', '=', 'distributor.id')
                ->leftJoin('zone', 'zone.id', '=', 'regional_zones.zone_id')
                ->where('distributor.id', $user->id)
                ->first();

             }

            if($user){
                if($user->is_sale_owner == 0 ){
                    $is_sale_owner=0;    
                }else{
                    $is_sale_owner=1;    
                }

                if($is_other == 0){   
                    $secret_key = config('jwt.secret_key'); // Add to config/jwt.php
                    $issuer_claim = config('jwt.issuer_claim'); // Add to config/jwt.php
                    $audience_claim = config('jwt.audience_claim'); // Add to config/jwt.php

                    $issuedat_claim = time(); // issued at
                    $notbefore_claim = $issuedat_claim; // not before
                    $expire_claim = $issuedat_claim + 60000000; // expires in seconds

                    $token = [
                        "iss" => $issuer_claim,
                        "aud" => $audience_claim,
                        "iat" => $issuedat_claim,
                        "nbf" => $notbefore_claim,
                        "exp" => $expire_claim,
                        "data" => [
                            'id' => $user->id,
                            'full_name' => $user->full_name,
                            'email' => $user->email,
                            'phone' => $user->phone,
                            'otp' => $user->otp,
                        ]
                    ];

                    $jwt = JWT::encode($token, $secret_key, 'HS256');
                    
                    $user->token =  $jwt;
                    $user->device_type =  $device_type;
                    $user->device_token =  $device_token;
                    $user->is_sale_owner =  $is_sale_owner;
                    $user->save();


                }else{
                    $jwt = $user->token;
                }

                $message_array = [
                    'status' => 200,
                    'message' => 'Login successful.',
                       "data" => [ 
                        'id' => $user->id,
                        'full_name' => $user->full_name,
                        'phone' => $user->phone,
                        'email' => $user->email,
                        'role' => $user->role,
                        'zone_id' => $user->zone_id,
                        'zone_name' => $user->title,
                        'is_sale_owner' =>$is_sale_owner,
                    ],
                    'token' => $jwt
                ];

            }else{
                $message_array = [
                    'status' => 401,
                    'message' => 'Invalid Otp',
                    'data' => []
                ];
            }



        }

        return response()->json($message_array);

    }

    public function userInfo(Request $request)
    { 
        
            try {
                // Extract the token from the Authorization header
                $authHeader = $request->header('Authorization');
                if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
                    return response()->json(['error' => 'Token not provided'], 401);
                }
                
                $token = str_replace('Bearer ', '', $authHeader);
        
                // Define the secret key and algorithm
                $secretKey = config('jwt.secret_key');
                $decoded = JWT::decode($token, new Key($secretKey, 'HS256')); // Use the appropriate algorithm
        
                // Return the token payload
                return response()->json(['token_info' => $decoded]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Invalid or expired token', 'message' => $e->getMessage()], 401);
            }
    }
	
    
}
