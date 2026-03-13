<?php

namespace App\Http\Controllers\Cron\Primary;

use App\Http\Controllers\Controller;
use App\Models\PrimaryOrder;
use App\Models\PrimaryOrderItem;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class PrimaryOrderCronController extends Controller
{
    public $columns = [
        'distrbutor_orders.*',
        'distributor.email',
        'distributor_detials.gst_num',
        'distributor.full_name',
        'distributor.phone',
        'distributor_detials.shop_address as address',
        'upload_images.file'
    ];
    
        public function orderPlased()
    {
         //Log::info('API called');
        
        $primaryOrders = PrimaryOrder::select($this->columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_detials', 'distributor_detials.destributor_id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'distrbutor_orders.file_id')
            ->where('distrbutor_orders.status', 0)
            ->where('distrbutor_orders.web_placed', 0)
            ->where('distrbutor_orders.is_complete', 0)
            ->get();
  
        foreach ($primaryOrders as $primaryOrder) {
            $primaryItems = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
            $totalPrice = $this->calculateTotalPrice($primaryItems);

        $email = $primaryOrder->distributor->email;
        $distributer_name = PrimaryOrder::where('id',$primaryOrder->id)->with('distributor')->first()->distributor;
        $order = PrimaryOrder::where('id', $primaryOrder->id)->with('items')->first();
        
        $mydata = ['order' => $order, 'distributer_name' => $distributer_name,'show'=>false];
        
        Mail::send(
                'livewire.erp.primary_order.email_templeate.primaruordertemp',
                $mydata,
                function ($message) use ($email,$order) {
                    $message->to($email)
                        ->subject('Bytegear Order: ' . $order->po_number)
                        ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')); 
                }
            );
            
            $phone = '91' . $primaryOrder->distributor->phone;
            $templateId = primaryorderPlacedTemplateId;
            $templateArgs = [
                ucfirst($primaryOrder->full_name),
                $primaryOrder->po_number,
                $totalPrice,
                base64_encode($primaryOrder->id)
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

            $primaryOrder->web_placed=1;
            $primaryOrder->save();
        }
    
    }
    
    public function orderComplete()
    {
        $primaryOrders = PrimaryOrder::select($this->columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_detials', 'distributor_detials.destributor_id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'distrbutor_orders.file_id')
            ->where('distrbutor_orders.status', 5)
            ->where('distrbutor_orders.web_complete', 0)
            ->where('distrbutor_orders.is_complete', 0)
            ->get();

        foreach ($primaryOrders as $primaryOrder) {
            $primaryItems = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
            $totalPrice = $this->calculateTotalPrice($primaryItems);

            $userEmail = $primaryOrder->distributor->email;
                 $userSubject = 'ByteGear Order | PO NO. ' . $primaryOrder->po_number . ' | DATE ' . now()->format('d/m/Y') . ' | Amount ₹ ' . $totalPrice;
                
               
                $data['primaryOrder'] = $primaryOrder;
            $data['primaryItem'] = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
              $userview='email_template.primary_order_complete';

              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
            
            
            $phone = '91' . $primaryOrder->distributor->phone;
            $templateId = primaryorderCompleteTemplateId;
            $templateArgs = [
                ucfirst($primaryOrder->full_name),
                $primaryOrder->po_number,
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

            $primaryOrder->web_complete=1;
            $primaryOrder->save();
        }
    }

    public function orderPending()
    {
        // Fetch orders that are pending (status 2, web_pending 0, is_pending 0)
        $primaryOrders = PrimaryOrder::select($this->columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_detials', 'distributor_detials.destributor_id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'distrbutor_orders.file_id')
            ->where('distrbutor_orders.status', 2)
            ->where('distrbutor_orders.web_pending', 0)
            ->where('distrbutor_orders.is_pending', 0)
            ->get();

        foreach ($primaryOrders as $primaryOrder) {
            $primaryItems = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
            $totalPrice = $this->calculateTotalPrice($primaryItems);

               $userEmail = $primaryOrder->distributor->email;
                 $userSubject = 'ByteGear Order | PO NO. ' . $primaryOrder->po_number . ' | DATE ' . now()->format('d/m/Y') . ' | Amount ₹ ' . $totalPrice;
                
               
                $data['primaryOrder'] = $primaryOrder;
            $data['primaryItem'] = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
              $userview='email_template.primary_order_pending';

              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
              
              $phone = '91' . $primaryOrder->distributor->phone;
            $templateId = primaryorderPendingTemplateId;
            $templateArgs = [
                ucfirst($primaryOrder->full_name),
                $primaryOrder->po_number,
                $primaryOrder->remark,
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

            $primaryOrder->web_pending=1;
            $primaryOrder->save();
        }
    }

    public function orderApproved()
    {
        $primaryOrders = PrimaryOrder::select($this->columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_detials', 'distributor_detials.destributor_id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'distrbutor_orders.file_id')
            ->where('distrbutor_orders.status', 1)
            ->where('distrbutor_orders.web_approve', 0)
            ->where('distrbutor_orders.is_approve', 0)
            ->get();

        foreach ($primaryOrders as $primaryOrder) {
           $primaryItems = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
            $totalPrice = $this->calculateTotalPrice($primaryItems);

               $userEmail = $primaryOrder->distributor->email;
                 $userSubject = 'ByteGear Order | PO NO. ' . $primaryOrder->po_number . ' | DATE ' . now()->format('d/m/Y') . ' | Amount ₹ ' . $totalPrice;
                
               
                $data['primaryOrder'] = $primaryOrder;
            $data['primaryItem'] = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
              $userview='email_template.primary_order_approved';

              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);

            $phone = '91' . $primaryOrder->distributor->phone;
            $templateId = primaryorderApprovedTemplateId;
            $templateArgs = [
                ucfirst($primaryOrder->full_name),
                $primaryOrder->po_number,
                $totalPrice
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

            $primaryOrder->web_approve=1;
            $primaryOrder->save();
        }
    }

    public function orderReject()
    {
        $primaryOrders = PrimaryOrder::select($this->columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('distributor_detials', 'distributor_detials.destributor_id', '=', 'distrbutor_orders.party_name')
            ->leftJoin('upload_images', 'upload_images.id', '=', 'distrbutor_orders.file_id')
            ->where('distrbutor_orders.status', 3)
            ->where('distrbutor_orders.web_reject', 0)
            ->where('distrbutor_orders.is_reject', 0)
            ->get();

        foreach ($primaryOrders as $primaryOrder) {
            $primaryItems = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
            $totalPrice = $this->calculateTotalPrice($primaryItems);

               $userEmail = $primaryOrder->distributor->email;
                 $userSubject = 'ByteGear Order | PO NO. ' . $primaryOrder->po_number . ' | DATE ' . now()->format('d/m/Y') . ' | Amount ₹ ' . $totalPrice;
                
               
                $data['primaryOrder'] = $primaryOrder;
            $data['primaryItem'] = PrimaryOrderItem::where('order_code',$primaryOrder->code)->get();
              $userview='email_template.primary_order_reject';

              secondaryordermailnotification($data, $userEmail, $userSubject,$userview);
              
               $phone = '91' . $primaryOrder->distributor->phone;
            $templateId = primaryorderRejectTemplateId;
            $templateArgs = [
                ucfirst($primaryOrder->full_name),
                $primaryOrder->po_number,
            ];

            $this->sendWhatsappNotification($phone, $templateId, $templateArgs);

            $primaryOrder->web_reject=1;
            $primaryOrder->save();
        }
    }
    private function getOrderItems($orderCode, $isPrimaryItem = false)
    {
        $columns = $isPrimaryItem
            ? ['distributor_order_item.*', 'distributor.email', 'add_products.product_name', 'add_products.master_cartoon', 'add_products.tex', 'add_products.model_num', 'add_products.hsn_number']
            : ['distributor_order_item.*', 'add_products.tex'];

        $query = PrimaryOrderItem::select($columns)
            ->leftJoin('distributor', 'distributor.id', '=', 'distributor_order_item.order_code')
            ->leftJoin('add_products', 'add_products.id', '=', 'distributor_order_item.item_name')
            ->where('distributor_order_item.order_code', $orderCode);

        return $query->get();
    }
    private function calculateTotalPrice($items)
    {
        $totalPrice = 0;
        foreach ($items as $item) {
            $total = $item->price * $item->quantity;
            $totalTax = $total * $item->tex / 100;
            $totalPrice += round($total + $totalTax);
        }
        return $totalPrice;
    }

    private function sendWhatsappNotification($phone, $templateId, $templateArgs = [])
    {
        $payload = [
            "type" => "template",
            "templateId" => $templateId,
            "templateLanguage" => "en",
            "templateArgs" => $templateArgs,
            "sender_phone" => $phone,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);
        if ($response->successful()) {
            return true;
        }

        $statusCode = $response->status();
        $errorMessage = $response->body();
        return false;
    }
}
