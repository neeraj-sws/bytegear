<?php
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Auth;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Activity;
use App\Models\JobCard;
use App\Models\JobCardPdf;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\TransactionDetail;
use App\Models\Complaint;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;
use Carbon\Carbon;
use App\Models\Product;
use Illuminate\Support\Facades\Log;


function isAdminLoggedin()
{
   if (Auth::guard('admin')->check()){
        return true;
    } else {
        return false;
    }
}
function isUserLoggedin()
{
    if (Auth::guard('web')->check()) {
        return true;
    } else {
        return false;
    }
}
function isErpLoggedin()
{
    if (Auth::guard('erp')->check()) {
        return true;
    } else {
        return false;
    }
}


function getOrderStatus($order){
    $result=array();
    if($order->is_new == 1){
        $result['status_label']='Unassign';
        $result['row_class']='newOrder';

   }elseif($order->is_approve == 1 && $order->is_dispatch == 0 && $order->is_cancel == 0 && $order->is_new == 0 && $order->is_hold == 0){
        $result['status_label']='Approved';
        $result['row_class']='dispatchOrder';
   }elseif($order->is_hold == 1){
         $result['status_label']='Pending';
         $result['row_class']='holdOrder';
   }elseif($order->is_cancel == 1){
        $result['status_label']='Canceled';
        $result['row_class']='cancelOrder';

   }elseif($order->is_dispatch == 1){
        $result['status_label']='Delivered';
        $result['row_class']='deliverOrder';
   }else{
        $result['status_label']='NA';
        $result['row_class']='';
   }
  
   return  $result;
}

function getComplaintStatus($complaint)
{
    $result = [];
    
    if ($complaint->ready_to_dispatch == 1 && $complaint->status == 0) {
        $result['status_label'] = 'Ready to Dispatch';
        $result['row_class']   = 'readyDispatch';
    } elseif ($complaint->status == 0) {
        $result['status_label'] = 'Pending';
        $result['row_class']   = 'holdOrder';
    } elseif ($complaint->status == 2 && $complaint->dispatch_status == 1) {
        $result['status_label'] = 'Canceled';
        $result['row_class']   = 'cancelOrder';
    } elseif ($complaint->status == 1 && $complaint->dispatch_status == 0) {
        $result['status_label'] = 'Approved';
        $result['row_class']   = 'deliverOrder';
    } elseif ($complaint->status == 1 && $complaint->dispatch_status == 1) {
        $result['status_label'] = 'Delivered';
        $result['row_class']   = 'deliverOrder';
    } elseif ($complaint->status == 3 && $complaint->dispatch_status == 1) {
        $result['status_label'] = 'Credit Note';
        $result['row_class']   = 'dispatchOrder';
    } else {
        $result['status_label'] = 'Unassign';
        $result['row_class']   = 'newOrder';
    }

    return $result;
}

function getJobStatus($job)
{
    
    if (($job->is_dispatch == 0) && ($job->is_dispatch == 3)) {
         $result['status_label'] = 'Pending';
        $result['row_class']   = 'holdOrder';
    }elseif($job->is_dispatch == 1){
         $result['status_label'] = 'Canceled';
        $result['row_class']   = 'cancelOrder';
    }elseif($job->is_dispatch == 2){
         $result['status_label'] = 'Delivered';
        $result['row_class']   = 'deliverOrder';
    }else {
        $result['status_label'] = 'Unassign';
        $result['row_class']   = 'newOrder';
    }
return $result;
}




function getPrimaryOrderStatus($order){
  
    $result=array();
    if($order->status == 0){
        $result['status_label']='Unapproved';
        $result['row_class']='newOrder';

   }elseif($order->status == 1){
        $result['status_label']='Approved';
        $result['row_class']='dispatchOrder';
   }elseif($order->status == 2){
         $result['status_label']='Pending';
         $result['row_class']='holdOrder';
   }elseif($order->status == 3){
        $result['status_label']='Canceled';
        $result['row_class']='cancelOrder';

   }elseif($order->status == 5){
        $result['status_label']='Completed';
        $result['row_class']='deliverOrder';
   }else{
        $result['status_label']='NA';
        $result['row_class']='';
   }
  
   return  $result;
}





function setOrderStatus($order){
   
   $result = 'status-'.$order->status.'<br>';
   $result .= 'is_new-'.$order->is_new.'<br>';
   $result .= 'is_hold-'.$order->is_hold.'<br>';
   $result .= 'is_cancel-'.$order->is_cancel.'<br>';
   $result .= 'is_dispatch-'.$order->is_dispatch.'<br>';
   $result .= 'is_approve-'.$order->is_approve.'<br>';
   $result .= 'is_assign-'.$order->is_assign.'<br>';
   return  $result;
}

function  getTokenInfo(Request $request)
{
    try {
        // Extract the token from the Authorization header
        $authHeader = $request->header('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            // return response()->json(['error' => 'Token not provided'], 401);
             return  array('status'=>0,'msg'=>'Invalid or expired token');
        }
        
        $token = str_replace('Bearer ', '', $authHeader);

        // Define the secret key and algorithm
        $secretKey = config('jwt.secret_key');
        $decoded = JWT::decode($token, new Key($secretKey, 'HS256')); // Use the appropriate algorithm

        // Return the token payload
        return  array('status'=>1,'data'=>$decoded);
    } catch (\Exception $e) {
        return  array('status'=>0,'msg'=>'Invalid or expired token');
       
    }
}
     function getRoleAccessRoute($params = []){
         $returnValue = 0;
         $currentRouteName = empty($params['route']) ? request()->route()->getName() : $params['route'];

        $current_url = $currentRouteName;
        $last_segment = explode('.',$current_url);
        // dd($last_segment);
        $guard_name = Auth::guard('erp')->name;
        $role_id = Auth::guard('erp')->user()->role;
        if($role_id == 0){
           $returnValue = 1;
           return $returnValue;
        }
        $permission = DB::table("role_has_permissions")->where('permissions.guard_name',$guard_name)->where('role_has_permissions.role_id',$role_id)
           ->where(function ($query) use ($last_segment) {
        $query->where('permissions.route', $last_segment[1] ?? null)
              ->Where('sub_permissions.route', $last_segment[2] ?? null);
    })
        ->join('permissions', function ($join) {
                    $join->on('permissions.id', '=', 'role_has_permissions.permission_id');
                })
            ->join('sub_permissions', function ($join) {
                    $join->on('sub_permissions.id', '=', 'role_has_permissions.subpermission_id');
                })
        ->get();
       
         if ($permission->isNotEmpty()) {
                $returnValue = 1;
            }
           
             return $returnValue;
    }
    
function siteSettingData(){
    
    $sitesetting =   SiteSetting::with('faviconImage:id,file','logoImage:id,file','preloaderImage:id,file')->where(['type' =>0,'id'=>1])->first();
    return $sitesetting;

}

function generateSequentialComplaintNumber()
{
    $monthAlphabets = range('A', 'L'); 
    $currentMonthIndex = date('n') - 1;

    $prefix = $monthAlphabets[$currentMonthIndex]; 
    $maxDigits = 4; 
    $datePart = date('Ymd'); 

    $lastComplaint = \App\Models\Complaint::where('complain_code', 'like', "$prefix$datePart%")
        ->latest('id')
        ->value('complain_code');

    if ($lastComplaint) {
        
        $lastNumber = intval(substr($lastComplaint, strlen($prefix . $datePart)));
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }
 
    return $prefix . $datePart . str_pad($newNumber, $maxDigits, '0', STR_PAD_LEFT);
}



function sendEmail($path, $data, $ToEmail, $subjectname, $heading)
{
    try {
        $email = $ToEmail;
        $subjectName = $subjectname;
        $heading = $heading;

               Mail::send($path, $data, function ($message) use ($email, $subjectName, $heading) {
            $message->to($email)->subject($subjectName);
          $message->from(env('MAIL_FROM_ADDRESS'), $heading);
        });
        return true;
    } catch (\Exception $e) {
        Log::error('❌ Mail sending exception: ' . $e->getMessage());
        return false;
    }
}

function CalculateGstAmount($quantity,$price,$tax)
{
    $subTotal = $quantity*$price;
    $taxPrice = $subTotal*$tax/100;
    $totalPrice = $subTotal+$taxPrice;
    
    return  $price = [
                'subTotal' =>$subTotal,
                'taxPrice' =>$taxPrice,
                'totalPrice' =>$totalPrice
              ];
}

function zone($id)
{
    $cityDatas = App\Models\RegionalZone::with(['city', 'states', 'zone'])
                ->where('distributor_id', $id)
                ->get();
    $data = [];
    foreach ($cityDatas as $cityData) {
        $data[] = [
            'city_name'  => $cityData->city->city_name ?? 'N/A',
            'state_name' => $cityData->states->state_title ?? 'N/A',
            'zone_name'  => $cityData->zone->title ?? 'N/A',
        ];
    }
    return $data; 
}


function secondaryOrderMailNotification($data,$userEmail,$userSubject,$userview){
        Mail::send($userview, ['data' => $data], function ($message) use ($userEmail, $userSubject) {
            $message->to($userEmail)
                    ->subject($userSubject)
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });
       
}
function activity($order_id, $user_id, $message_id, $distributor_id)
{
    Activity::create([
        'message_type' => $message_id,
        'date' => date('d-m-y H:i:s'),
        'order_id' => $order_id,
        'user_id' => $user_id,
        'distributor_id' => $distributor_id,
    ]);
}

  function generateSequentialPO($tablename, $columnName, $prefixCode)
    {
        $monthAlphabets = range('A', 'L'); 
        $currentMonthIndex = date('n') - 1;
        $monthPrefix = $monthAlphabets[$currentMonthIndex]; 
        $maxDigits = 4; 
        $datePart = date('Ymd'); 

        $modelClass = "\\App\\Models\\" . $tablename;

        if (!class_exists($modelClass)) {
            throw new Exception("Model $modelClass not found");
        }

        $searchPrefix = $prefixCode . "-" . $monthPrefix . $datePart; 

        $lastComplaint = $modelClass::where($columnName, 'like', "$searchPrefix%")
            ->latest('id')
            ->value($columnName);

        if ($lastComplaint) {
            $lastNumber = intval(substr($lastComplaint, strlen($searchPrefix)));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $searchPrefix . str_pad($newNumber, $maxDigits, '0', STR_PAD_LEFT);
    }
 
    function convertSerialNumber($seriaNumber,$productstock){
        if($productstock->is_dispatch == 3){
            $serialNumberData =  json_decode($seriaNumber, true);        
            $SnNumbers = JobcardSerialNumberReject::whereIn('id',$serialNumberData)->pluck('serial_number');
            $formate = implode(',', $SnNumbers->toArray());
        }else{
           
            $serialNumberData =  json_decode($seriaNumber, true);        
            $SnNumbers = JobcardSerialNumber::whereIn('id',$serialNumberData)->pluck('serial_number');
            $formate = implode(',', $SnNumbers->toArray());
             
        }
        return $formate;
    }
    
    function GetReplacementSerialNumber($complaintNum)
    {
        $complaints = Complaint::where('complain_code', $complaintNum)->first();
        $jobcard = Jobcard::where('complaint_id', $complaints->id)->orderBy('id')->skip(1)->take(1)->first();
        $replacementJobProduct = [];
            if ($jobcard) {
                $replacementJobProduct = JobCardProduct::where('reciever_type',3)->where('jobcard_id', $jobcard->id)->get();
            }
        return $replacementJobProduct;
    }
  
        function getReceiverDetailsOld($productstock)
        {  
            $Admin = null;
            $serviceCenter = null;
            $email = null;
            $phone = null;
            $address = null;

            switch ($productstock->reciever_type) {
                case 1:
                    $Admin = App\Models\Erp::where('id', 1)->first();
                    $serviceCenter = App\Models\Admin::where('id', $productstock->to)->first();
                    $email = $Admin->email;
                    $phone = $Admin->phone;
                    $address = $Admin->address;
                    break;
                case 2:
                    $Admin = App\Models\Admin::where('id', $productstock->from)->first();
                    $serviceCenter = App\Models\ServiceCenter::where('id', $productstock->to)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->phone;
                    $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
                    break;
                case 3:
                    $Admin = App\Models\Customer::where('id', $productstock->to)->first();
                    $serviceCenter = App\Models\ServiceCenter::where('id',$productstock->from)->first();
                    $email = $Admin->email;
                    $phone = $Admin->phone;
                    $address = $Admin?->cityName?->city_name .', '.$Admin?->stateName?->state_title;
                    break;
                case 4:
                    $Admin = App\Models\Admin::where('id', $productstock->from)->first();
                    $serviceCenter = App\Models\Erp::where('id', 1)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->phone;
                    $address = $serviceCenter->address;
                    break;
                case 5:
                    $Admin = App\Models\ServiceCenter::where('id', $productstock->from)->first();
                    $serviceCenter = App\Models\Admin::where('id', 1)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->phone;
                    $address = $serviceCenter->address;
                    break;
                case 6:
                    $Admin = App\Models\Customer::where('id', $productstock->from)->first();
                    $serviceCenter = App\Models\ServiceCenter::where('id',$productstock->to)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->phone;
                    $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
                    break;
                case 7:
                   $Admin = App\Models\Erp::where('id', 1)->first();
                   $serviceCenter =  App\Models\Customer::where('id', $productstock->to)->first();
                   $email = $serviceCenter->email;
                   $phone = $serviceCenter->phone;
                   $address = $serviceCenter?->cityName?->city_name .', '.$Admin?->stateName?->state_title;
                   break;
                case 9:
                    $Admin = App\Models\Admin::where('id', $productstock->from)->first();
                    $serviceCenter = App\Models\Supplier::where('id', $productstock->to)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->mobile_number;
                    $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
                   break; 
                case 10:
                    $Admin = App\Models\Admin::where('id', $productstock->to)->first();
                    $serviceCenter = App\Models\Supplier::where('id', $productstock->from)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->mobile_number;
                    $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
                   break;    
               
               
                default:
                    echo "No Data Found!";    
            }
            
    
            return compact('Admin', 'serviceCenter','email','phone','address');
        }
        
        
        
        
function getReceiverDetails($productstock)
{  
    $Admin = null;
    $serviceCenter = null;
    $email = null;
    $phone = null;
    $address = null;

    // Decide receiver model ONLY for send_type 1 or 2
    $receiverModel = null;
    if(!$productstock){ return []; }
    if ($productstock->send_type == 1 OR $productstock->send_type == 0) {
        $receiverModel = App\Models\ServiceCenter::class;
    } elseif ($productstock->send_type == 2) {
        $receiverModel = App\Models\Supplier::class;
    }

    switch ($productstock->reciever_type) {

        case 1:
            $Admin = App\Models\Erp::where('id', 1)->first();
            $serviceCenter = App\Models\Admin::where('id', $productstock->to)->first();

            $email = $Admin?->email;
            $phone = $Admin?->phone;
            $address = $Admin?->address;
            break;

        case 2:
            $Admin = App\Models\Admin::where('id', $productstock->from)->first();

            if ($receiverModel) {
                $serviceCenter = $receiverModel::where('id', $productstock->to)->first();
                $email = $serviceCenter?->email;
                $phone = $serviceCenter?->phone;

                if ($productstock->send_type == 1) {
                    $address = $serviceCenter?->City?->city_name . ', ' . $serviceCenter?->State?->state_title;
                } elseif ($productstock->send_type == 2) {
                    $address = $serviceCenter?->address;
                }
            }
            break;

        case 3:
            $Admin = App\Models\Customer::where('id', $productstock->to)->first();

            if ($receiverModel) {
                $serviceCenter = $receiverModel::where('id', $productstock->from)->first();
            }

            $email = $Admin?->email;
            $phone = $Admin?->phone;
            $address = $Admin?->cityName?->city_name . ', ' . $Admin?->stateName?->state_title;
            break;

        case 4:
            $Admin = App\Models\Admin::where('id', $productstock->from)->first();
            $serviceCenter = App\Models\Erp::where('id', 1)->first();

            $email = $serviceCenter?->email;
            $phone = $serviceCenter?->phone;
            $address = $serviceCenter?->address;
            break;

        case 5:
            $Admin = App\Models\ServiceCenter::where('id', $productstock->from)->first();
            $serviceCenter = App\Models\Admin::where('id', 1)->first();

            $email = $serviceCenter?->email;
            $phone = $serviceCenter?->phone;
            $address = $serviceCenter?->address;
            break;

        case 6:
            $Admin = App\Models\Customer::where('id', $productstock->from)->first();

            if ($receiverModel) {
                $serviceCenter = $receiverModel::where('id', $productstock->to)->first();
                $email = $serviceCenter?->email;
                $phone = $serviceCenter?->phone;

                if ($productstock->send_type == 1) {
                    $address = $serviceCenter?->City?->city_name . ', ' . $serviceCenter?->State?->state_title;
                } elseif ($productstock->send_type == 2) {
                    $address = $serviceCenter?->address;
                }
            }
            break;

        case 7:
            $Admin = App\Models\Erp::where('id', 1)->first();
            $serviceCenter = App\Models\Customer::where('id', $productstock->to)->first();

            $email = $serviceCenter?->email;
            $phone = $serviceCenter?->phone;
            $address = $serviceCenter?->cityName?->city_name . ', ' . $serviceCenter?->stateName?->state_title;
            break;
            
          case 9:
                $Admin = App\Models\Admin::where('id', $productstock->from)->first();
                $serviceCenter = App\Models\Supplier::where('id', $productstock->to)->first();
                $email = $serviceCenter->email;
                $phone = $serviceCenter->mobile_number;
                $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
               break;       
          case 10:
                    $Admin = App\Models\Admin::where('id', $productstock->to)->first();
                    $serviceCenter = App\Models\Supplier::where('id', $productstock->from)->first();
                    $email = $serviceCenter->email;
                    $phone = $serviceCenter->mobile_number;
                    $address = $serviceCenter?->City?->city_name .', '. $serviceCenter?->State?->state_title;
                   break;
        default:
            return null;
    }

    return compact('Admin', 'serviceCenter', 'email', 'phone', 'address');
}

        
          function addNotificationLog($type,$type_id,$from,$to,$action,$servicecenter_id,$erp_id,$admin_id,$meta_id,$receiver,$transfer_type)
        {
                $adata = array(
                    'type'=>$type,
                    'type_id'=>$type_id,
                    'notification_from'=>$from,
                    'action'=>$action,
                    'notification_to'=>$to,
                    'servicecenter_id'=>$servicecenter_id,
                    'erp_id'=> $erp_id,
                    'admin_id'=> $admin_id,
                    'meta_id'=> $meta_id,
                    'receiver'=> $receiver,
                    'transfer_type'=> $transfer_type,
                );
                NotificationLog::create($adata);
              
              return true;
        }

        function notificationMessage($id)
        {
            $row = NotificationLog::with('NotificationMessages','servicecenter')
                ->where('id', $id)
                ->first();
                if ($row->type === 'job_card') {
                  $servicecenter = $row->servicecenter?->name;
                  $message = $row->NotificationMessages->message;
                  $formattedMessage = str_replace(['{{servicecenter}}'], [$servicecenter], $message);
              } 
            return $formattedMessage;
        }
     function calculateTax($row)
        {
            $igst = ($row->price * $row->tax) / 100; 
            $taxableValue = $row->price + $igst;  
            $total = $row->quantity * $taxableValue; 

            return [
                'igst' => $igst,
                'taxable_value' => $taxableValue,
                'total' => $total,
            ];
        }

        function invoiceErpToAdmin($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type', 1)
            ->where('transfer_type', 1)
            ->first();
    
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
   
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail','product')
            ->where('jobcard_id', $job_data->id)
            ->get();
            // dd($productStocks);
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.erp_admin-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();
    //echo $html;die;
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode . '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    //echo $pdfPath;die;
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
    
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }
        
        function invoiceErpToCustomer($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::with('customer')->where('id', $jobcard_id)
            ->where('reciever_type',7)
            ->where('transfer_type', 1)
            ->first();
    
            if (!$job_data) {
                return response()->json(['error' => 'JobCard not found'], 404);
            }
    
            $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
                ->where('jobcard_id', $job_data->id)
                ->get();
    
           $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
            try {
                $mpdf = new Mpdf();
                $html = View::make('livewire.erp.product_stock.OrderPdf.erp_customer-pdf', [
                    'productStocks' => $productStocks,
                    'transactionData' => $transactionData,
                    'job_data' => $job_data,
                ])->render();
        
                $mpdf->WriteHTML($html);
        
                $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode . '.pdf';
                $pdfPath = "jobcard/{$pdfFileName}";
        
                Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
        
                $jobCardPdfs = JobCardPdf::create([
                    'file' => $pdfPath,
                ]);
        
                $job_data->update([
                    'pdf_id' => $jobCardPdfs->id,
                ]);
        
                // return response()->download(storage_path("app/public_root/{$pdfPath}"));
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        function invoiceAdminToServiceCenter($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type', 2)
            ->where('transfer_type', 1)
            ->first();
    
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
    
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.admin_servicecenter-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();
            
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
    
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }

        function invoiceServiceCenterToAdmin($id)
        {
           
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type', 5)
            ->where('transfer_type', 2)
            ->first();
    
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
    
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.servicecenter_adminreturn-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();


            
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
            
             
   
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }
        
        function invoiceServiceCenterToCustomer($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::with('customer')->where('id', $jobcard_id)
            ->where('reciever_type', 3)
            ->where('transfer_type', 1)
            ->first();
    
            if (!$job_data) {
                return response()->json(['error' => 'JobCard not found'], 404);
            }
    
            $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
                ->where('jobcard_id', $job_data->id)
                ->get();
        
            $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        
            try {
                $mpdf = new Mpdf();
                $html = View::make('livewire.erp.product_stock.OrderPdf.servicecenter_customer-pdf', [
                    'productStocks' => $productStocks,
                    'transactionData' => $transactionData,
                    'job_data' => $job_data,
                ])->render();


                
                $mpdf->WriteHTML($html);
        
                $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
                $pdfPath = "jobcard/{$pdfFileName}";
        
                Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
        
                $jobCardPdfs = JobCardPdf::create([
                    'file' => $pdfPath,
                ]);
        
                $job_data->update([
                    'pdf_id' => $jobCardPdfs->id,
                ]);
        
                // return response()->download(storage_path("app/public_root/{$pdfPath}"));
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        
        function  invoiceCustomerToServiceCenter($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::with('customer')->where('id', $jobcard_id)
            ->where('reciever_type',6)
            ->where('transfer_type', 2)
            ->first();
            
           
            if (!$job_data) {
                return response()->json(['error' => 'JobCard not found'], 404);
            }
    
            $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
                ->where('jobcard_id', $job_data->id)
                ->get();
        
            $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
            try {
            
                $mpdf = new Mpdf();
                $html = View::make('livewire.erp.product_stock.OrderPdf.generate-cs-to-sc-pdf', [
                    'productStocks' => $productStocks,
                    'transactionData' => $transactionData,
                    'job_data' => $job_data,
                ])->render();
                
                $mpdf->WriteHTML($html);
        
                $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
                $pdfPath = "jobcard/{$pdfFileName}";
        
                Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
        
                $jobCardPdfs = JobCardPdf::create([
                    'file' => $pdfPath,
                ]);
        
                $job_data->update([
                    'pdf_id' => $jobCardPdfs->id,
                ]);
            
                // return response()->download(storage_path("app/public_root/{$pdfPath}"));
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        function  invoiceAdminToErp($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type', 4)
            ->where('transfer_type', 2)
            ->first();
    
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
    
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.generate-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();


            
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
    
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }
        
        
    function sendDailyWhatsappNotification($phone,$imageUrl)
    {  
        $templateArgs = [$imageUrl];
        $templateId = salesFollowUpReport;
        //return true;
         $phone = '91' . $phone;
       // $phone = '91' .'7987223064';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ]);

        if ($response->successful()) {
         //  Log::info('WhatsApp message sent successfully!');
        } else {
          // Log::error('Failed to send WhatsApp message: ' . $response->body());
        }
        return true;
    }    
    
    
    if (!function_exists('formatDate')) {
        function formatDate($date, $format = 'd/m/Y h:i A')
        {
            return $date ? Carbon::parse($date)->format($format) : null;
        }
    }
    
    function JobcardMail($data,$userEmail,$userSubject,$erpview){
       // echo env('MAIL_FROM_ADDRESS').env('MAIL_FROM_NAME');die;
      Mail::send($erpview, ['data' => $data], function ($message) use ($userEmail, $userSubject) {
        $message->to($userEmail)
                ->subject($userSubject)
                ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
      });
   
    } 
    
    if (!function_exists('creatUnknownSerialNumber')) {
        function creatUnknownSerialNumber($id){
            $productData =  Product::find($id);
            $totalSerialNumber = JobcardSerialNumber::where('product_id',$id)->count();
            $code = $id.'_'.$productData->model_num.'_'.time().rand();
            return $code;
            
        }
    }
    
    
      function invoiceAdminToSuppliers($id)
        {
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type',9)
            ->where('transfer_type', 1)
            ->first();
    
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
    
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.admin_suppliers-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();
            
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
    
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }
        
        
         function invoiceSuppliersToAdmin($id)
        { 
            $jobcard_id = $id;
            $job_data = JobCard::where('id', $jobcard_id)
            ->where('reciever_type',10)
            ->where('transfer_type', 2)
            ->first();
   
        if (!$job_data) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
    
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
    
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
    
        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.suppliers_admin-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();
           
            $mpdf->WriteHTML($html);
    
            $pdfFileName = 'jobcard_' . $job_data->jobcard_unicode. '.pdf';
            $pdfPath = "jobcard/{$pdfFileName}";
    
            Storage::disk('public_root')->put($pdfPath, $mpdf->Output('', 'S'));
    
            $jobCardPdfs = JobCardPdf::create([
                'file' => $pdfPath,
            ]);
    
            $job_data->update([
                'pdf_id' => $jobCardPdfs->id,
            ]);
    
            // return response()->download(storage_path("app/public_root/{$pdfPath}"));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
        }