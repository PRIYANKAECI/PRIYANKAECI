<?php

namespace App\Http\Service;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mail;
use App\Jobs\sendMessageNotification;

use Illuminate\Support\Facades\Request;

class SendNotificationService
{

   public static function dispatchSms($data)
    {
        sendMessageNotification::dispatch($data);
    }
   

    
}
