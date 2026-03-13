<?php

namespace App\Http\Controllers\Cron\Secondary;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\OrderItem;
use App\Models\UploadImage;
use App\Models\Distributor;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
class SecondanryOrderCronController extends Controller
{
    public $columns = [
        'orders.*',
        'distributor.phone as disti_phone',
        'distributor.full_name',
        'sales.full_name as sale_name',
        'sales.phone as sales_phone'
    ];
    
    
        
        public function secondaryOrderReminder()
{
    $orders = Order::where('is_approve', 0)
        ->where('is_assign', 0)
        ->where('is_forsed_approve_notify', 0)
        ->where('is_reminder', 0)
        ->where('is_cancel', 0)
        ->where('is_dispatch', 0)
        ->where('is_hold', 0)
        ->orderBy('id', 'desc')
        ->get();

    foreach ($orders as $order) {
        $orderData = Order::join('distributor as distributor1', 'distributor1.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.id', $order->id)
            ->first([
                'orders.*',
                'distributor1.full_name as full_name',
                'distributor1.phone as disti_phone',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone',
                'orders.reminder_time'
            ]);

        $currentTime = Carbon::now('Asia/Kolkata')->format('Y-m-d H:i'); // Format without seconds
        $reminderTime = Carbon::parse($orderData->reminder_time)->format('Y-m-d H:i'); // Format without seconds

        if ($reminderTime == $currentTime) {
            $this->order_placed($orderData);

            $newReminderTime = Carbon::parse($currentTime)->addHours(2);
            $order->update(['reminder_time' => $newReminderTime]);
        }
    }
}


    
        public function NewDistributor()
    {
        $dist = DB::table('distributor')
            ->where('distributor.is_notify', 1)
            ->where('distributor.role', 0)
            ->get();
        foreach ($dist as $order) {
            $userEmail = $order->email;
    
            $userSubject = 'Welcome in ByteGear Team';
            $sitesetings = siteSettingData();
            $image = $sitesetings->logoImage->file;

            $data = [
                'full_name' => $order->full_name,
                'image' => $image,
            ];
            $userview = 'email_template.newdistributer';

            secondaryordermailnotification($data, $userEmail, $userSubject, $userview);
            DB::table('distributor')
                ->where('id', $order->id)
                ->update(['is_notify' => 0]);
        }
    }

    public function secondaryOrderNewDistributor()
    {
       
        $orders = DB::table('orders')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id') // Join for distributor
            ->leftJoin('distributor as sales', 'sales.id', '=', 'orders.user_id') // Join for sales
            ->select($this->columns)
            ->where('orders.is_new', 1)
            ->where('orders.is_assign_new_distributor', 1)
            ->where('orders.is_notify_for_assign_new_distributor', 0)
            ->get();
            

        foreach ($orders as $order) {
            $orderData = DB::table('orders')
                ->leftJoin('distributor as distributor1', 'distributor1.id', '=', 'orders.distributor_other')
                ->leftJoin('distributor as distributor2', 'distributor2.id', '=', 'orders.sales_person_id')
                ->select(
                    'orders.*',
                    'distributor1.full_name as distributorName',
                    'distributor2.full_name as salesPersonName',
                    'distributor1.phone',
                    'distributor2.phone as salesPhone',
                    'distributor1.full_name as dist_name'
                )
                ->where('orders.sales_person_id', $order->sales_person_id)
                ->where('orders.id', $order->id)
                ->first();

            $this->NewDistributorAssign($orderData);
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_notify_for_assign_new_distributor' => 1]);
        }
    }

    public function secondaryOrderForcedApproved()
    {
        $orders = Order::where('is_approve', 1)
            ->where('is_assign', 1)
            ->where('is_forsed_approve', 1)
            ->where('is_forsed_approve_notify', 0)
            ->orderBy('id', 'desc')
            ->get();
        foreach ($orders as $order) {
            $orderData = Order::join('distributor as distributor1', 'distributor1.id', '=', 'orders.sales_person_id')
                ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
                ->where('orders.id', $order->id)
                ->first(['orders.*', 'distributor1.full_name as full_name','distributor1.phone as disti_phone', 'sales.full_name as sale_name','sales.phone as sales_phone']);

                $items=OrderItem::where('order_code',$order->code)->get();
                $userEmail = $order->distributor->email;
                $userSubject = 'The seller has forsed approved the order.';
                
                $sitesetings = siteSettingData();
                $image = $sitesetings->logoImage->file;
               
                $data = [
                  'order' => $orderData,
                  'items' => $items,
                  'image'=>$image,
              ];
              $userview='email_template.force_approved_order';

              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);

            // Send WhatsApp notifications
            $this->sendWhatsappNotificationForForcedApproved(
                '91' . $orderData->disti_phone,
                // 'secondary_forced_approved_newbty',
                forceApprovedTemplateId,
                [ucfirst($orderData->full_name), ucfirst($orderData->sale_name), $orderData->id, $order->amount]
            );

            $this->sendWhatsappNotificationForForcedApproved(
                '91' . $orderData->number,
                // 'customer_forced_approved_bytegear_codelive',
                forceApprovedCustomerTemplateId,
                [ucfirst($orderData->party_name), ucfirst($orderData->sale_name), $orderData->id, $order->amount]
            );

            $order->update(['is_forsed_approve_notify' => 1]);
        }
    }

    public function secondaryOrderReject()
    {
        $orders = DB::table('orders')
            ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
             ->join('users as users', 'users.id', '=', 'orders.party_id')
            ->where('orders.is_cancel', 1)
            ->where('orders.is_reject_notify', 0)
            ->where('orders.is_customer_approve_notify', 0)
            ->where('is_cancel_by_customer',0)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone',
                'users.email as user_email'
            )
            ->get();

        foreach ($orders as $order) {
            
            $orders = Order::where('id',$order->id)->first();
            $items=OrderItem::where('order_code',$order->code)->get();
           
            $templateId = orderRejectTemplateId;
            $selPhone = '91' . $order->sales_phone;
            $selTemplateArgs = [
                ucfirst($order->sale_name),
                ucfirst($order->party_name),
                'Cancel',
                ucfirst($order->sale_name),
                $order->id
            ];
            $this->sendWhatsappNotificationForPendingReject($selPhone, $templateId, $selTemplateArgs);
            
            $templateId = orderRejectTemplateId;
            $selPhone = '91' . $order->number;
            $selTemplateArgs = [
                ucfirst($order->party_name),
                ucfirst($order->sale_name),
                'Cancel',
                ucfirst($order->sale_name),
                $order->id
            ];
            $this->sendWhatsappNotificationForPendingReject($selPhone, $templateId, $selTemplateArgs);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_reject_notify' => 1]);
        }
    }
    
    //
        public function secondaryOrderRejectCustomer()
    {
       
        $orders = Order::where('orders.is_cancel', 1)
            ->where('orders.is_cancel_by_customer', 1)
            ->get();

     
        foreach ($orders as $order) {
            
            $items=OrderItem::where('order_code',$order->code)->get();
                        
            $userEmail = $order->salesPerson->email;
            $userSubject = 'Order Reject By Customer';
            
              $sitesetings = siteSettingData();
              $image = $sitesetings->logoImage->file;
           
            $data = [
              'order' => $order,
              'items' => $items,
              'image'=>$image,
          ];
          $userview='email_template.reject_customer_order';
    
          secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
          

          DB::table('orders')
                ->where('id', $order->id)
                ->update([
                    'is_cancel_by_customer' => 0,
                    'is_reject_notify' => 1
                ]);
        }
    }
    //
    
        public function secondaryOrderRejectDistributer()
    {
        $orders = Order::where('orders.is_cancel_by_distributer', '!=', 0)
            ->get();
            
            $orders_num = DB::table('orders')
            ->join('distributor', 'distributor.id', '=', 'orders.is_cancel_by_distributer')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_cancel_by_distributer','!=', 0)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name as dist_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {

          $orders = Order::where('id', $order->id)
            ->first();
            
            $items=OrderItem::where('order_code',$order->code)->get();
            
            $sitesetings = siteSettingData();
            $image = $sitesetings->logoImage->file;
            $userEmail = $orders->salesPerson->email;
            $userSubject = 'Order Reject By Distributer';
           
            $data = [
              'order' => $orders,
              'items' => $items,
              'image'=>$image,
          ];
           $userview='email_template.reject_distributer_order';
           secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
           
           
           $data = Distributor::where('id',$order->is_cancel_by_distributer)->first();
        //   $templateId = 'secondary_order_reject_from_distributor_newbty';
        
        $templateId = orderRejectDistributerTemplateId;
            $phone = '91' . $orders->salesPerson->phone;
            $templateArgs = [
                ucfirst($order->salesPerson->full_name),
                ucfirst($data->full_name),
                'Cancel',
                $order->id
            ];
            
            
            $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);
            
            $templateId = orderRejectDistributerTemplateId;
            $phone = '91' . $orders->number;
            $templateArgs = [
                ucfirst($order->party_name),
                ucfirst($data->full_name),
                'Cancel',
                $order->id
            ];
            $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);
          
           
           
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_cancel_by_distributer' => 0]);
        }
    }
    
   
    public function sencondaryOrderApproved()
    { 
        $orders =Order::join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_approve', 1)
            ->where('orders.is_assign', 1)
            ->where('orders.is_approve_notify', 0)
            ->where('orders.is_forsed_approve', 0)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {
            $orderData = Order::join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
                ->where('orders.id', $order->id)
                ->select(
                    'orders.*',
                    'distributor.phone as disti_phone',
                    'distributor.email as disti_email',
                    'distributor.full_name',
                    'sales.full_name as sale_name',
                    'sales.phone as sales_phone'
                )
                ->first();
               
                // email 
                $items=OrderItem::where('order_code',$order->code)->get();
                
                $userEmail = $orderData->disti_email;
                $userSubject = 'Order Approved';
                $sitesetings = siteSettingData();
                $image = $sitesetings->logoImage->file;
               
                $data = [
                  'order' => $order,
                  'items' => $items,
                  'image'=>  $image,
              ];
              $userview='email_template.approve_order';
        
              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
                
                //

            // Prepare the phone number and template ID
            $phone = '91' . $orderData->disti_phone;
            // $templateId = 'secondary_approved_status_for_distributor_genics';
            $templateId = orderApprovedTemplateId;
            $orderUrl = base64_encode($order->id); // Encode order ID to make it safe for URLs
            $templateArgs = [
                ucfirst($orderData->full_name),
                ucfirst($orderData->sale_name),
                ucfirst($orderData->party_name),
                $orderData->id,
                $orderData->amount,
                $orderUrl
            ];

            // Send WhatsApp notification for the distributor
            $this->sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_approve_notify' => 1]);
        }
    }
    
        public function sencondaryOrderApprovedCustomer()
    {
        $orders = DB::table('orders')
            ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_approve', 1)
            ->where('orders.is_assign', 1)
            ->where('orders.is_customer_approve_notify', 1)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {
            $orderData = DB::table('orders')
                ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
                ->where('orders.id', $order->id)
                ->select(
                    'orders.*',
                    'distributor.phone as disti_phone',
                    'distributor.full_name',
                    'distributor.phone as disti_phone',
                    'sales.full_name as sale_name',
                    'sales.phone as sales_phone'
                )
                ->first();

            // Prepare the phone number and template ID
            $phone = '91' . $orderData->sales_phone;
            // $templateId = 'secondary_approved_status_for_distributor_genics';
            $templateId = orderApprovedCustomerTemplateId;
            $orderUrl = base64_encode($order->id); // Encode order ID to make it safe for URLs
            $templateArgs = [
                ucfirst($orderData->sale_name),
                ucfirst($orderData->party_name),
                'Approved',
                ucfirst($orderData->party_name),
                $orderData->id,
                $orderData->amount,
            ];

            $this->sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs);
              
            
            $phone = '91' . $orderData->disti_phone;
            $templateId = orderApprovedTemplateId;
            $orderUrl = base64_encode($order->id);
            $templateArgs = [
                ucfirst($orderData->full_name),
                ucfirst($orderData->sale_name),
                ucfirst($orderData->party_name),
                $orderData->id,
                $orderData->amount,
                $orderUrl
            ];
            $this->sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs);
            
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_customer_approve_notify' => 0]);
        }
    }
    
            public function sencondaryOrderRejectCustomer()
    {
        $orders = DB::table('orders')
            ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_cancel', 1)
            ->where('orders.is_customer_approve_notify', 2)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {
            $orderData = DB::table('orders')
                ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
                ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
                ->where('orders.id', $order->id)
                ->select(
                    'orders.*',
                    'distributor.phone as disti_phone',
                    'distributor.full_name',
                    'sales.full_name as sale_name',
                    'sales.phone as sales_phone'
                )
                ->first();

            // Prepare the phone number and template ID
            $phone = '91' . $orderData->sales_phone;
            // $templateId = 'secondary_approved_status_for_distributor_genics';
            $templateId = orderApprovedCustomerTemplateId;
            $orderUrl = base64_encode($order->id); // Encode order ID to make it safe for URLs
            $templateArgs = [
                ucfirst($orderData->sale_name),
                ucfirst($orderData->party_name),
                'Rejected',
                ucfirst($orderData->party_name),
                $orderData->id,
                $orderData->amount,
            ];

            $this->sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs);
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_customer_approve_notify' => 0,'is_reject_notify' => 1]);
        }
    }

    public function sencondaryOrderHold()
    {
        // Get orders with the necessary joins and conditions
        $orders = DB::table('orders')
            ->join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_hold', 1)
            ->where('orders.is_hold_notify', 0)
            ->select(
                'orders.*',
                'distributor.phone as disti_phone',
                'distributor.full_name',
                'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {
            
                $orders = Order::where('id',$order->id)->first();

            $items=OrderItem::where('order_code',$order->code)->get();
           
           
            // Send WhatsApp notification for the distributor
            // $templateId = 'secondary_order_status_pending_reject_newbty';
            $templateId = orderHoldTemplateId;
            $phone = '91' . $order->sales_phone; // Ensure `disti_phone` exists from the join
            $templateArgs = [
                ucfirst($order->sale_name),
                ucfirst($order->full_name),
                'Pending',
                $order->id
            ];
            $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);
            
                  // Send WhatsApp notification for the distributor
            $templateId = orderHoldTemplateId;
            $phone = '91' . $order->number;
            $templateArgs = [
                ucfirst($order->party_name),
                ucfirst($order->full_name),
                'Pending',
                $order->id
            ];
            $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);


            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_hold_notify' => 1]);
        }
    }


    public function secondaryOrderPlaced()
    {
        $orders = DB::table('orders')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->where('orders.is_orderplaced_notify', 0)
            ->where('orders.is_assign_new_distributor', 0)
            ->where('orders.is_forsed_approve', 0)
            ->select('orders.*', 'distributor.full_name')
            ->get();

        foreach ($orders as $order) {
            

            
            $this->order_placed($order);
            
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_orderplaced_notify' => 1]);
        }
    }

    public function secondaryOrderDelivered()
    {
        $orders = DB::table('orders')
            ->leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'orders.delivery_file')
            ->where('orders.is_dispatch', 1)
            ->where('orders.is_dispatch_notify', 0)
            ->select('orders.*', 'upload_images.file', 
            'distributor.full_name as distributorName', 'distributor.phone as distributorPhone',
            'sales.full_name as sale_name',
                'sales.phone as sales_phone'
            )
            ->get();

        foreach ($orders as $order) {
            
            // email 
                $orders = Order::where('id',$order->id)->first();

             $items=OrderItem::where('order_code',$order->code)->get();

            if (!empty($order->delivery_file)) {
                $fileIds = explode(',', $order->delivery_file); 
                $files = UploadImage::whereIn('id', $fileIds)->get(); 
            
                foreach ($files as $file) {
                    $distributor_files = asset('assets/uploads/' . $file->file);
                }
            }
            
            // Define the template ID
            // $templateId = 'order_delivered_media';
            $templateId = orderDispatchTemplateId;
            // Prepare the WhatsApp message parameters
            $selphone = '91' . $order->distributorPhone; // Phone number to send notification
            $image_url = asset('uploads/order/' . $order->file); // Image URL for the order file
            $selTemplateArgs = [
                $image_url, // Image URL to be sent
                ucfirst($order->party_name), // Party name
                $order->id, // Order ID
                ucfirst($order->distributorName), // Distributor Name
                $order->distributorPhone, // Customer Phone
            ];

            $selTemplateArgsdist = [
                $image_url, // Image URL to be sent
                ucfirst($order->distributorName), // Party name
                $order->id, // Order ID
                ucfirst($order->distributorName), // Distributor Name
                $order->distributorPhone, // Customer Phone
            ];
            
            // Send the notification via WhatsApp
            $this->orderDelivered($selphone, $templateId, $selTemplateArgsdist);
            
            
            $this->orderDelivered($order->number, $templateId, $selTemplateArgs);
            
            $selphone = '91' . $order->sales_phone; // Phone number to send notification
            $image_url = asset('uploads/order/' . $order->file); // Image URL for the order file
            $selTemplateArgs2 = [
                $image_url, // Image URL to be sent
                ucfirst($order->sale_name), // Party name
                $order->id, // Order ID
                ucfirst($order->distributorName), // Distributor Name
                $order->distributorPhone, // Customer Phone
            ];

            // Send the notification via WhatsApp
            $this->orderDelivered($selphone, $templateId, $selTemplateArgs2);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_dispatch_notify' => 1]);
        }
    }

    public function orderDelivered($phone, $templateId, $templateArgs = [])
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ]);

        if ($response->status() != 200) {
            return false;
        }
  
        return true;
    }

    public function order_placed($edata)
    {
        $phone = '91' . $edata->number;

        $order_url = base64_encode($edata->id);
        
        $payload = [
            "type" => "template",
            // "templateId" => "order_placed_bytegear",
            "templateId" => orderPlacedTemplateId,
            "templateLanguage" => "en",
            "templateArgs" => [
                ucfirst($edata->party_name),
                ucfirst($edata->full_name),
                $edata->id,
                $edata->amount,
                $order_url
            ],
            "sender_phone" => $phone
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

        if ($response->status() !== 200) {
            return false;
        }

        return true;
    }

    public function sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs = [])
    {
        $curl = curl_init();

        $payload = [
            "type" => "template",
            "templateId" => $templateId,
            "templateLanguage" => "en",
            "templateArgs" => $templateArgs,
            "sender_phone" => $phone,
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json'
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $httpCode != 200) {
            return false;
        }

        return true;
    }



    public function sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs = [])
    {
        $url = 'https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09';

        $payload = [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ];
        $response = Http::withHeaders([
            'Content-Type' => 'application/json'
        ])->post($url, $payload);
        if ($response->successful()) {
            return true;
        } else {
            return false;
        }
    }

    
     public function NewDistributorAssign($edata)
    {
        $phone = '91' . $edata->number;

        $order_url = base64_encode($edata->id);
        
        $payload = [
            "type" => "template",
            "templateId" => newDistributerAssginTemplateId,
            "templateLanguage" => "en",
            "templateArgs" => [
                ucfirst($edata->party_name),
                ucfirst($edata->salesPersonName),
                $edata->id,
                $edata->amount,
                $order_url
            ],
            "sender_phone" => $phone
        ];
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);
  
        if ($response->status() !== 200) {
            return false;
        }

        return true;
    }
}
