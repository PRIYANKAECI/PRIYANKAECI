<?php

namespace App\Http\Service;

use Illuminate\Support\Facades\File;
use Carbon\Carbon;
class LogService
{
    public static function LogInfo($data)
    {

        self::removeExtraLogs();
        if (!empty($data)) {

            try {
                $date =  Carbon::now('Asia/Kolkata');
                $message['eventTime'] = $date;
                $message['srcIp'] = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '127.0.0.1';
                $message['user'] = $data['user'];
                if ( isset($data['userRole']) && $data['userRole'] ){
                    $message['userRole'] = $data['userRole'];
                }
                $message['applicationType'] = 'WebApp';
                $message['Module'] = 'Indiaawebcentre';
                $message['TransectionType'] = $data['TransectionType'];
                $message['TransectionAction'] = $data['TransectionAction'];
                $message["serverAdd"] = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '127.0.0.1';
                $message['TransectionStatus'] = $data['TransectionStatus'];
                $message['LogDescription'] = $data['LogDescription'];

                //$keys = array_keys($message);
                $Values = array_values($message);
                $Values = implode(" | ", $Values);

                $Errormessage = $Values;

                $path = storage_path() . '/logger/';
                if (!file_exists($path)) {
                    File::makeDirectory($path, $mode = 0777, true, true);
                }
            $path = $path . "Indiaawebcentre-" . date("d-m-Y") . '.log';
                // $path = $path . "fembosa-" .Carbon::now()->toDateString() . '.log';
                $myfile = file_put_contents($path, $Errormessage . PHP_EOL, FILE_APPEND | LOCK_EX);
            } catch (\Exception $e) {
                // $data =  $e->getMessage();
                // Log::info($data);

            }
        }
    }


    public static function removeExtraLogs()
    {

        $dirpath = storage_path() . '/logger/' . "*.log";
        $files = array();
        $files = glob($dirpath);

        usort($files, function ($x, $y) {
            return filemtime($x) < filemtime($y);
        });

        $length = count($files);
        if ($length < 7) {
            return;
        }

        for ($i = $length; $i > 7; $i--) {
            unlink($files[$i - 1]);
        }
    }
}
