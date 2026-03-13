<?php

namespace App\Http\Controllers\Cron\JobCard;

use App\Http\Controllers\Controller;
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
        $userSubject = 'Job Card Successfully Created for Your Return Product – Job Card # '. $job_data->jobcard_unicode;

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
        $userSubject = 'Job Card Successfully Created for Your Return Product – Job Card # '. $job_data->jobcard_unicode;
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
        $userSubject = 'Job Card Successfully Created for Your Return Product – Job Card # '. $job_data->jobcard_unicode;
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
        $userSubject = 'Job Card Successfully Created for Your Return Product – Job Card # '. $job_data->jobcard_unicode;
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
      
}
