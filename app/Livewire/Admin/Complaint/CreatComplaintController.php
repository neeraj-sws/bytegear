<?php

namespace App\Livewire\Admin\Complaint;

use App\Models\Complaint;
use App\Models\ServiceCenter;
use Livewire\Component;

class CreatComplaintController extends Component
{
    public $isEdit = false;
    public $jobSheetDate,$serialNo,$modelAsPerInvoice, $invoiceNo, $invoiceDate, $inWarranty,$manualJobSheet, $condition,$productName,$productCode,$expDate,$reason,$tableReplacement,$productCondition,$printRemark,$internalRemark,$searchCustomer,$enterSearchString,$customerType,$name,$mobile,$altltdno,$address,$email,$receiveType,$pinCode,$selectEngineer,$engMobileNo,$remark,$software,$warrantyRemark,$adjustment,$finalOutcome,$serviceCenter_id;
    public $productMsg = '';
    public $productMsgVisible = false;

    public function render()
    {
        $serviceCenters = ServiceCenter::where('status',2)->get();
        return view('livewire.admin.complaint.creatComplaintcontroller',compact('serviceCenters'));
    }

    public function store()
    {
        if ($this->finalOutcome == 'pendingForReplacement') {
            $status = 0;
        } elseif ($this->finalOutcome == 'repaired') {
            $status = 2;
        } else {
            $status = 1;
        }
        $serviceCenter = ServiceCenter::find($this->serviceCenter_id);

        $words = explode(' ', $serviceCenter->name);
            $firstLetters = array_map(function ($word) {
                return $word[0];
            }, $words);
            $complainCode = implode('', $firstLetters);
            
        $emp = Complaint::create([
            'inWarranty' => $this->inWarranty,
            'jobSheetDate' => $this->jobSheetDate,
            'manualJobSheet' => $this->manualJobSheet,
            'serialNo' => $this->serialNo,
            'modelAsPerInvoice' => $this->modelAsPerInvoice,
            'condition' => $this->condition,
            'invoiceNo' => $this->invoiceNo,
            'invoiceDate' => $this->invoiceDate,
            // 'stickerDate' => $this->stickerDate,
            // 'customerApproved' => $this->customerApproved,
            'warrantyRemark' => $this->warrantyRemark,
            'tableReplacement' => $this->tableReplacement,
            'productCondition' => $this->productCondition,
            'printRemark' => $this->printRemark,
            'internalRemark' => $this->internalRemark,
            'searchCustomer' => $this->searchCustomer,
            'enterSearchString' => $this->enterSearchString,
            'customerType' => $this->customerType,
            'name' => $this->name,
            'mobile' => $this->mobile,
            'altltdno' => $this->altltdno,
            'address' => $this->address,
            'email' => $this->email,
            'receiveType' => $this->receiveType,
            'pinCode' => $this->pinCode,
            'software' => $this->software,
            'adjustment' => $this->adjustment,
            'engMobileNo' => $this->engMobileNo,
            'remark' => $this->remark,
            'finalOutcome' => $this->finalOutcome,
            'reason' => $this->reason,
            'selectEngineer' => $this->selectEngineer,
            'service_center_id' =>$this->serviceCenter_id,
            'complain_code' => 'GNC-' . $complainCode . '-' . rand(1, 100) . '-' . time(),
            // 'product_file_id' => $this->product_file_id,
            // 'product_bill_file_id' => $this->product_bill_file_id,
            // 'defect_img' => $this->product_defect_file_id,
            // 'defect_video' => $this->product_defect_video_id,
            // 'product_id' => $productId ? $productId->id : 0,
            'status' => $status,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Complaint added successfully!']);
        $this->resetForm();

    }

    private function resetForm()
    {
        $this->inWarranty="";
        $this->jobSheetDate="";
        $this->manualJobSheet="";
        $this->serialNo="";
        $this->modelAsPerInvoice="";
        $this->condition="";
        $this->invoiceNo="";
        $this->invoiceDate="";
        $this->tableReplacement="";
        $this->productCondition="";
        $this->printRemark="";
        $this->internalRemark="";
        $this->searchCustomer="";
        $this->enterSearchString="";
        $this->customerType="";
        $this->name="";
        $this->mobile="";
        $this->altltdno="";
        $this->address="";
        $this->email="";
        $this->receiveType="";
        $this->pinCode="";
        $this->software="";
        $this->adjustment="";
        $this->engMobileNo="";
        $this->remark="";
        $this->finalOutcome="";
        $this->reason="";
        $this->selectEngineer="";
       
        $this->resetErrorBag();
    }
}
