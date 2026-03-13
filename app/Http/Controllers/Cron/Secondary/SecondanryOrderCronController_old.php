<?php

namespace App\Http\Controllers\Cron\Secondary;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UploadImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SecondanryOrderCronController extends Controller
{
    public $columns = [
        'orders.*',
        'distributor.phone as disti_phone',
        'distributor.full_name',
        'sales.full_name as sale_name',
        'sales.phone as sales_phone'
    ];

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
                    'distributor2.phone as salesPhone'
                )
                ->where('orders.sales_person_id', $order->sales_person_id)
                ->where('orders.id', $order->id)
                ->first();

            // $this->NewDistributorAssign($orderData, $order);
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
                ->first(['orders.*', 'distributor1.phone as disti_phone', 'sales.full_name as sale_name']);
                
                  $orderData->update(['is_forsed_approve_notify' => 1]);
                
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
              
               

            // // Send WhatsApp notifications
            // $this->sendWhatsappNotificationForForcedApproved(
            //     '91' . $orderData->disti_phone, 
            //     'secondary_forced_approved_newbty', 
            //     [ucfirst($orderData->full_name), ucfirst($orderData->sale_name), $orderData->id, $order->amount]
            // );

            // $this->sendWhatsappNotificationForForcedApproved(
            //     '91' . $orderData->sales_phone, 
            //     'secondary_forced_approved_newbty', 
            //     [ucfirst($orderData->party_name), ucfirst($orderData->sale_name), $orderData->id, $order->amount]
            // );

          
        }
    }

    public function secondaryOrderReject()
    {
       
        $orders = Order::where('orders.is_cancel', 1)
            ->where('orders.is_reject_notify', 0)
            ->where('is_cancel_by_customer',0)
            ->get();

    //   echo"<pre>";print_r($orders);die;
        foreach ($orders as $order) {
            
            $items=OrderItem::where('order_code',$order->code)->get();
                        
            $userEmail = $order->user->email;
            $userSubject = 'Order Reject';
            
              $sitesetings = siteSettingData();
              $image = $sitesetings->logoImage->file;
           
            $data = [
              'order' => $order,
              'items' => $items,
              'image'=>$image,
          ];
          $userview='email_template.reject_order';
    
          secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
          
            // // Send notification to the distributor
            // $templateId = 'secondary_order_status_pending_reject_newbty';
            // $phone = '91' . $order->disti_phone;
            // $templateArgs = [
            //     ucfirst($order->party_name),
            //     ucfirst($order->full_name),
            //     'Cancel',
            //     $order->id
            // ];
            // $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);

            // // Send notification to the sales person
            // $templateId = 'secondary_order_status_pending_reject_for_salesmen_newbty';
            // $selPhone = '91' . $order->sales_phone;
            // $selTemplateArgs = [
            //     ucfirst($order->sale_name),
            //     ucfirst($order->party_name),
            //     'Cancel',
            //     ucfirst($order->full_name),
            //     $order->id
            // ];
            // $this->sendWhatsappNotificationForPendingReject($selPhone, $templateId, $selTemplateArgs);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_reject_notify' => 1]);
        }
    }
    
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

    public function secondaryOrderRejectDistributer()
    {
        $orders = Order::where('orders.is_cancel_by_distributer', 1)
            ->get();

        foreach ($orders as $order) {

            $items=OrderItem::where('order_code',$order->code)->get();
            
            $sitesetings = siteSettingData();
            $image = $sitesetings->logoImage->file;
            $userEmail = $order->salesPerson->email;
            $userSubject = 'Order Reject By Distributer';
           
            $data = [
              'order' => $order,
              'items' => $items,
              'image'=>$image,
          ];
           $userview='email_template.reject_distributer_order';
          
           secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
           
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_cancel_by_distributer' => 0]);
        }
    }
    
    public function sencondaryOrderApproved()
    {
        $orders = Order::join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->join('distributor as sales', 'sales.id', '=', 'orders.user_id')
            ->where('orders.is_approve', 1)
            ->where('orders.is_assign', 1)
            ->where('orders.is_approve_notify', 0)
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
                    'distributor.full_name',
                    'sales.full_name as sale_name'
                )
                ->first();
                
                $items=OrderItem::where('order_code',$order->code)->get();
                
                $userEmail = $order->distributor->email;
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

            // // Prepare the phone number and template ID
            // $phone = '91' . $orderData->disti_phone;
            // $templateId = 'secondary_approved_status_for_distributor_genics';
            // $orderUrl = base64_encode($order->id); // Encode order ID to make it safe for URLs
            // $templateArgs = [
            //     ucfirst($orderData->full_name),
            //     ucfirst($orderData->sale_name),
            //     ucfirst($orderData->party_name),
            //     $orderData->id,
            //     $orderData->amount,
            //     $orderUrl
            // ];

            // // Send WhatsApp notification for the distributor
            // $this->sendWhatsappNotificationForForcedApproved($phone, $templateId, $templateArgs);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_approve_notify' => 1]);
        }
    }

    public function sencondaryOrderHold()
    {
        // Get orders with the necessary joins and conditions
        $orders = Order::join('distributor', 'distributor.id', '=', 'orders.sales_person_id')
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
            
               $items=OrderItem::where('order_code',$order->code)->get();
               $userEmail = $order->user->email;
               $userSubject = 'Order on hold';
               $sitesetings = siteSettingData();
               $image = $sitesetings->logoImage->file;
           
            $data = [
              'order' => $order,
              'items' => $items,
              'image'=>  $image,
          ];
          $userview='email_template.hold_order';
    
          secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
            // // Send WhatsApp notification for the distributor
            // $templateId = 'secondary_order_status_pending_reject_newbty';
            // $phone = '91' . $order->disti_phone; // Ensure `disti_phone` exists from the join
            // $templateArgs = [
            //     ucfirst($order->party_name),
            //     ucfirst($order->full_name),
            //     'Pending',
            //     $order->id
            // ];
            // $this->sendWhatsappNotificationForPendingReject($phone, $templateId, $templateArgs);

            // // Send WhatsApp notification for the sales person
            // $templateId = 'secondary_order_status_pending_reject_for_salesmen_newbty';
            // $selphone = '91' . $order->sales_phone; // Ensure `sales_phone` exists from the join
            // $selTemplateArgs = [
            //     ucfirst($order->sale_name),
            //     ucfirst($order->party_name),
            //     'Pending',
            //     ucfirst($order->full_name),
            //     $order->id
            // ];
            // $this->sendWhatsappNotificationForPendingReject($selphone, $templateId, $selTemplateArgs);

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_hold_notify' => 1]);
        }
    }

public function secondaryOrderPlaced()
    {
 
        $orders = Order::leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->where('orders.is_orderplaced_notify', 0)
            ->where('orders.is_assign_new_distributor', 0)
            ->where('orders.is_forsed_approve', 0)
            ->where('is_new',1)
            ->select('orders.*', 'distributor.full_name')
            ->get();
            // echo"<pre>";print_r( $orders);die;
        foreach ($orders as $order) {
            
        DB::table('orders')
                ->where('id', $order->id)
                ->update(['is_orderplaced_notify' => 1]);
                $items=OrderItem::where('order_code',$order->code)->get();
                
           
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $userEmail = $order->user->email;
        $userSubject = 'New Order placed';
       
        $data = [
          'order' => $order,
          'items' => $items,
          'image'=>  $image,
      ];
      $userview='email_template.order';

      secondaryOrderMailNotification($data, $userEmail, $userSubject,$userview);
      
    }
    }

    public function secondaryOrderDelivered()
    {
        $orders = Order::leftJoin('distributor', 'distributor.id', '=', 'orders.sales_person_id')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'orders.delivery_file')
            ->where('orders.is_dispatch', 1)
            ->where('orders.is_dispatch_notify', 0)
            ->select('orders.*', 'upload_images.file', 'distributor.full_name as distributorName', 'distributor.phone as distributorPhone')
            ->get();

        foreach ($orders as $order) {
            $items=OrderItem::where('order_code',$order->code)->get();

            if (!empty($order->delivery_file)) {
                $fileIds = explode(',', $order->delivery_file); 
                $files = UploadImage::whereIn('id', $fileIds)->get(); 
            
                foreach ($files as $file) {
                    $distributor_files = asset('assets/uploads/order/' . $file->file);
                }
            }
            $sitesetings = siteSettingData();
            $image = $sitesetings->logoImage->file;
            $userEmail = $order->user->email;
            $userSubject = 'Order Dispatch';
           
            $data = [
              'order' => $order,
              'items' => $items,
              'POD'=>$distributor_files,
              'image'=>  $image,
          ];
          $userview='email_template.dispatch_order';
    
          secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
            // // Define the template ID
            // $templateId = 'order_delivered_media';

            // // Prepare the WhatsApp message parameters
            // $selphone = '91' . $order->distributorPhone; // Phone number to send notification
            // $image_url = asset('assets/uploads/order/' . $order->file); // Image URL for the order file
            // $selTemplateArgs = [
            //     $image_url, // Image URL to be sent
            //     ucfirst($order->party_name), // Party name
            //     $order->id, // Order ID
            //     ucfirst($order->distributorName), // Distributor Name
            //     $order->phone, // Customer Phone
            // ];

            // // Send the notification via WhatsApp
            // $this->orderDelivered($selphone, $templateId, $selTemplateArgs);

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
            "templateId" => "order_placed_erp_genics",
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


    public function NewDistributorAssign($phone, $templateId, $templateArgs = [])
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
            'Content-Type' => 'application/json',
        ])->post($url, $payload);

        if ($response->successful()) {
            return true;
        }
        $error = $response->body();
        return false;
    }
}
