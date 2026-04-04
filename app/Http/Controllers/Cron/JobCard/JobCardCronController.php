<?php

namespace App\Http\Controllers\Cron\JobCard;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Replace;
use App\Models\Order;
use App\Models\Jobcard;
use App\Models\JobCardPdf;
use App\Models\JobCardProduct;
use App\Models\ServiceCenter;
use App\Models\JobcardSerialNumber;
use App\Models\NotificationLog;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class JobCardCronController extends Controller
{

    public function jobCardErpCreate()
    {        
        $job_datas = Jobcard::where('reciever_type', 1)
        ->where('transfer_type', 1)
        ->where('is_create',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="erp@yopmail.com";
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' .Created Successfully';

        $erpview='email_template.job.erp_create_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);

        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_create = 1;
        $datas->save(); 
        

    }
           
    }
    public function jobCardErpTransaction()
    {
        $job_datas = Jobcard::where('reciever_type', 1)
        ->where('transfer_type', 1)
        ->where('is_dispatch', 1)
        ->where('is_create',1)
        ->where('is_done',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="admin1234@yopmail.com";
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' .Created Successfully';

        $erpview='email_template.job.erp_transaction_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);

        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_done = 1;
        $datas->save(); 
        }
           
    }
    public function jobCardReturnErpAccept()
    {
        $job_datas = Jobcard::where('reciever_type',4)
        ->where('transfer_type', 2  )
        ->where('is_admin',1)
        ->where('is_erp',1)
        ->where('is_dispatch',2)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();
        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We are pleased to inform you that your return request for Job Card #'. $job_data->jobcard_unicode .' has been successfully accepted.';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail='admin1234@yopmail.com';
        $userSubject='Your Return Request for Job Card #'. $job_data->jobcard_unicode .' Has Been Accepted';

        $erpview='email_template.job.erp_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save(); 
        }
    }
    public function jobCardReturnErpReject()
    {
        $job_datas = Jobcard::where('reciever_type', 4)
        ->where('transfer_type', 2)
        ->where('is_admin',1)
        ->where('is_erp',0)
        ->where('is_dispatch',3)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We regret to inform you that your return request for Job Card #'. $job_data->jobcard_unicode .' has been rejected.';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail='admin1234@yopmail.com';
        $userSubject='Return Request for Job Card #'. $job_data->jobcard_unicode .' Has Been Rejected.';

        $erpview='email_template.job.erp_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);   
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();   
        }      
    }

    public function jobCardAdminCreate()
    {        
        $job_datas = Jobcard::where('reciever_type', 2)
            ->where('transfer_type', 1)
            ->where('is_create',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="admin1234@yopmail.com";
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' .Created Successfully';

        $erpview='email_template.job.erp_create_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_create = 1;
        $datas->save();   
        }    
           
    }
    public function jobCardAdminTransaction()
    {
        $job_datas = Jobcard::where('reciever_type', 2)
        ->where('transfer_type', 1)
        ->where('is_create',1)
        ->where('is_done',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $serviceCenter=ServiceCenter::where('id',$job_data->servicecenter_id)->first();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail=$serviceCenter->email;
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' .Created Successfully';

        $erpview='email_template.job.erp_transaction_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_done = 1;
        $datas->save();   
        }    
           
    }

    public function jobCardAdminAccept()
    {
        $job_datas = Jobcard::where('reciever_type', 1)
        ->where('transfer_type', 1)
        ->where('is_admin',1)
        ->where('is_dispatch',2)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();
        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){


        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id',$job_data->id)
            ->get();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We are pleased to inform you that your Job Card #. ' . $job_data->jobcard_unicode . ' . has been successfully accepted';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="erp@yopmail.com";
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' . Has Been Accepted ';

        $erpview='email_template.job.erp_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);

        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save(); 

        }
    }
    public function jobCardAdminReject()
    {
        $job_datas = Jobcard::where('reciever_type', 1)
        ->where('transfer_type', 1)
        ->where('is_erp',1)
        ->where('is_admin',0)
        ->where('is_dispatch',3)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We regret to inform you that your Job Card  #. ' . $job_data->jobcard_unicode . ' . has been rejected';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="erp@yopmail.com";
        $userSubject=' Job Card #. ' . $job_data->jobcard_unicode . '  Has Been Rejected ';

        $erpview='email_template.job.erp_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);    
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();   
        }     
    }
    public function jobCardReturnAdminCreate()
    {        
        $job_datas = Jobcard::where('reciever_type', 4)
            ->where('transfer_type', 2)
            ->where('is_create',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $data['message'] = 'Your Job Card for the return product has been created successfully. Job Card # '. $job_data->jobcard_unicode .'.';
        $userEmail="admin1234@yopmail.com";
        $userSubject = 'Job Card Successfully Created for Your Return Product â€“ Job Card # '. $job_data->jobcard_unicode;

        $erpview='email_template.job.admin_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_create = 1;
        $datas->save();

        }
           
    }
    public function jobCardReturnAdminTransaction()
    {
        $job_datas = Jobcard::where('reciever_type', 4)
        ->where('transfer_type', 2)
        ->where('is_create',1)
        ->where('is_done',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['message'] = 'Your Job Card for the return product has been created successfully. Job Card # '. $job_data->jobcard_unicode .'.';
        $data['image'] = $image;
        $userEmail='erp@yopmail.com';
        $userSubject = 'Job Card Successfully Created for Your Return Product â€“ Job Card # '. $job_data->jobcard_unicode;
        $erpview='email_template.job.admin_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);

        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_done = 1;
        $datas->save();
        }
           
    }
    public function jobCardReturnAdminAccept()
    {
        $job_datas = Jobcard::where('reciever_type', 5)
        ->where('transfer_type', 2)
        ->where('is_admin',1)
        ->where('is_dispatch',2)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();
        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $serviceCenter=ServiceCenter::where('id',$job_data->servicecenter_id)->first();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We are pleased to inform you that your return request for Job Card #'. $job_data->jobcard_unicode .' has been successfully accepted.';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail=$serviceCenter->email;
        $userSubject='Your Return Request for Job Card #'. $job_data->jobcard_unicode .' Has Been Accepted';

        $erpview='email_template.job.admin_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();

        }
    }
    public function jobCardReturnAdminReject()
    {
        $job_datas = Jobcard::where('reciever_type', 5)
        ->where('transfer_type', 2)
        ->where('is_servicecenter',1)
        ->where('is_admin',0)
        ->where('is_dispatch',3)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $serviceCenter=ServiceCenter::where('id',$job_data->servicecenter_id)->first();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We regret to inform you that your return request for Job Card #'. $job_data->jobcard_unicode .' has been rejected.';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail=$serviceCenter->email;
        $userSubject='Return Request for Job Card #'. $job_data->jobcard_unicode .' Has Been Rejected.';

        $erpview='email_template.job.admin_jobcard';

        JobcardMail($data, $userEmail, $userSubject,$erpview);  
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();    
        }     
    }
    public function jobCardServiceCenterCreate()
    {        
        $job_datas = Jobcard::where('reciever_type', 5)
        ->where('transfer_type', 2)
        ->where('is_create',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        $serviceCenter=ServiceCenter::where('id',$job_data->servicecenter_id)->first();
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $data['message'] = 'We are pleased to inform you that a Job Card for your return product has been successfully created. Job Card # '. $job_data->jobcard_unicode .'.';
        $userEmail=$serviceCenter->email;
        $userSubject = 'Job Card Successfully Created for Your Return Product â€“ Job Card # '. $job_data->jobcard_unicode;
        $erpview='email_template.job.service_center_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);

        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_create = 1;
        $datas->save();   
        } 
           
    }
    public function jobCardServiceCenterTransaction()
    {
        $job_datas = Jobcard::where('reciever_type', 5)
        ->where('transfer_type', 2)
        ->where('is_dispatch', 1)
        ->where('is_admin',2)
        ->where('is_create',1)
        ->where('is_done',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $data['message'] = 'We are pleased to inform you that a Job Card for your return product has been successfully created. Job Card # '. $job_data->jobcard_unicode .'.';
        $userEmail="admin1234@yopmail.com";
        $userSubject = 'Job Card Successfully Created for Your Return Product â€“ Job Card # '. $job_data->jobcard_unicode;
        $erpview='email_template.job.service_center_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_done = 1;
        $datas->save();   
        }
           
    }
    public function jobCardServiceCenterAccept()
    {
       
        $job_datas = Jobcard::where('reciever_type', 2)
        ->where('transfer_type', 1)
        ->where('is_servicecenter',1)
        ->where('is_dispatch',2)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();
        
        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We are pleased to inform you that your Job Card #. ' . $job_data->jobcard_unicode . ' . has been successfully accepted';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail='admin1234@yopmail.com';
        $userSubject='Job Card #. ' . $job_data->jobcard_unicode . ' . Has Been Accepted ';
        $erpview='email_template.job.service_center_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();   
        }
    }
    public function jobCardServiceCenterReject()
    {
        $job_datas = Jobcard::where('reciever_type', 2)
        ->where('transfer_type', 1)
        ->where('is_servicecenter',0)
        ->where('is_admin',1)
        ->where('is_dispatch',3)
        ->where('is_create',1)
        ->where('is_done',1)
        ->where('is_mail_send',0)
        ->get();

        if (!$job_datas) {
            return response()->json(['error' => 'JobCard not found'], 404);
        }
        foreach($job_datas as $job_data){
        $productStocks = JobCardProduct::with('productData', 'jobcard.transactionDetail')
            ->where('jobcard_id', $job_data->id)
            ->get();

        $transactionData = TransactionDetail::where('jobcard_id', $job_data->id)->first();
        $sitesetings = siteSettingData();
        $image = $sitesetings->logoImage->file;
        $data['productStocks'] = $productStocks;
        $data['transactionData'] = $transactionData;
        $data['message'] = 'We regret to inform you that your Job Card  #. ' . $job_data->jobcard_unicode . ' . has been rejected';
        $data['job_data'] = $job_data;
        $data['image'] = $image;
        $userEmail="admin1234@yopmail.com";
        $userSubject=' Job Card #. ' . $job_data->jobcard_unicode . '  Has Been Rejected ';
        $erpview='email_template.job.service_center_jobcard';
        JobcardMail($data, $userEmail, $userSubject,$erpview);   
        $datas = JobCard::where('id', $job_data->id)->first();
        $datas->is_mail_send = 1;
        $datas->save();   
        }        
    }

        // Cron job to release ready-to-dispatch job cards back to service center if not dispatched on due date
    public function jobCardReadyToDispatchRelease()
    {
        $jobcards = Jobcard::where('reciever_type', 3)
            ->whereDate('ready_to_dispatch_due_date', Carbon::today()->format('Y-m-d'))
            ->where('transfer_type', 1)
            ->where('is_dispatch', 1)
            ->get();

        if ($jobcards->isEmpty()) {
            return response()->json(['error' => 'No ready-to-dispatch jobcards found'], 404);
        }

        foreach ($jobcards as $jobcard) {
            if ((int)$jobcard->reciever_type === 3 && (int)$jobcard->is_dispatch === 1) {
                $jobCardProducts = JobCardProduct::where('jobcard_id', $jobcard->id)->get();
                 $complaint = Complaint::with(['Customer', 'ProductDetails', 'serviceCenter'])->find($jobcard->complaint_id);

                foreach ($jobCardProducts as $jobCardProduct) {
                    $serialIds = json_decode($jobCardProduct->jobcard_serial_numbers, true);
                    $serialIds = is_array($serialIds) ? array_filter($serialIds) : [];
                    if (count($serialIds) > 0) {
                        $serials = JobcardSerialNumber::whereIn('id', $serialIds)->get();
                    } else {
                        $serials = JobcardSerialNumber::where('jobcard_product_id', $jobCardProduct->id)->get();
                    }
                    foreach ($serials as $serial) {
                        $serial->update([
                            'jobcard_product_id' => 0,
                            'is_customer' => 0,
                            'customer_id' => 0,
                            'is_servicecenter' => 1,
                            'servicecenter_id' => $complaint->service_center_id ?: Auth::guard('web')->id() ?: 0,
                            'ready_to_dispatch' => 0,
                        ]);
                    }
                }

                if ($complaint) {
                    $complaint->update([
                        'ready_to_dispatch' => 0,
                        'dispatch_status' => 0,
                        'jobcard_id' => null,
                    ]);
                }

                $jobcard->is_dispatch = 3;
                $jobcard->status = 1;
                $jobcard->ready_to_dispatch_due_date = null;
                $jobcard->remark = trim(($jobcard->remark ?? '') . ' [Released back to Service Center]');
                $jobcard->save();
                if ($complaint) {
                    $customerName = $complaint->Customer->full_name
                        ?? $complaint->name
                        ?? 'Customer';
                
                    $complaintNo = $complaint->complain_code ?? 'NA';
                
                    $replace = Replace::where('complaint_number', $complaintNo)
                        ->latest('id')
                        ->first();
                
                    $replacementItemName = $replace->material_code
                        ?? $complaint->ProductDetails->product_name
                        ?? 'Replacement Item';
                
                    $serviceCenterMobile = $complaint->serviceCenter->phone
                        ?? ServiceCenter::find((int) ($complaint->service_center_id ?: 0))?->phone
                        ?? 'NA';
                
                    $customerPhone = $complaint->Customer->phone
                        ?? $complaint->mobile
                        ?? null;
                
                    if (! empty($customerPhone)) {
                        $phone = '91'.preg_replace('/\D+/', '', $customerPhone);
                        $templateId = 'released_ready_to_dispatch';
                        $templateArgs = [
                            $customerName,
                            $replacementItemName,
                            $complaintNo,
                            $serviceCenterMobile,
                        ];
                
                        $this->sendWhatsappNotification($phone, $templateId, $templateArgs);
                    }
                }
            }
        }
        return response()->json(['success' => 'Ready-to-dispatch jobcards released back to service center.']);
    }
      

    private function sendWhatsappNotification($phone, $templateId, $templateArgs = [])
    {
        $payload = [
            'type' => 'template',
            'templateId' => $templateId,
            'templateLanguage' => 'en',
            'templateArgs' => $templateArgs,
            'sender_phone' => $phone,
        ];

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])->post('https://api.nextel.io/API_V2/Whatsapp/send_template/eXYyQnoySkpmQU1sNC9WR3dJbVRMdz09', $payload);

        return $response->successful();
    }

   // end

}
