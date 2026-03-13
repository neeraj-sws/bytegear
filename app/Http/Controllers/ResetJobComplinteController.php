<?php

namespace App\Http\Controllers;

use App\Models\AdminProductStock;
use App\Models\Jobcard;
use App\Models\ServiceCenterProductStock;
use App\Models\Complaint;
use App\Models\ComplaintSerialNumber;
use App\Models\ErpProductStock;
use App\Models\JobCardPdf;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use App\Models\JobcardSerialNumberReject;
use App\Models\NotificationLog;
use App\Models\TransactionDetail;
use App\Models\DummyComplaintProduct;
use Livewire\Component;
use Auth;

class ResetJobComplinteController extends Component
{

    public function resetData(){

        $models = [
            Jobcard::class,
            JobCardProduct::class,
            JobCardPdf::class,
            JobcardSerialNumber::class,
            ServiceCenterProductStock::class,
            JobcardSerialNumberReject::class,
            AdminProductStock::class,
            NotificationLog::class,
            ErpProductStock::class,
            TransactionDetail::class,
            Complaint::class,
            ComplaintSerialNumber::class,
            DummyComplaintProduct::class,
        ];
        
        foreach ($models as $model) {
            $model::truncate();
        }
        echo "Done";
        return redirect()->back();
        
    }
}
