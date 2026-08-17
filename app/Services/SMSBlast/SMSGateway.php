<?php

namespace App\Services\SMSBlast;

class SMSGateway
{
    public static function sendnowsms(string $to, string $msg): array
    {
        $mobile = static::formatPHNumber($to);

        $destination = $mobile;
        $message = $msg;
        $message = html_entity_decode($message, ENT_QUOTES, 'utf-8');
        $message = urlencode($message);

        $username = urlencode(config('services.sms.username'));
        $password = urlencode(config('services.sms.password'));
        $sender_id = urlencode(config('services.sms.sender_id'));
        $type = config('services.sms.type');

        $fp = self::makeUrl($username, $password, $destination, $message, $type, $sender_id);
        $response = self::ismscURL($fp);

        if ($response['status'] == 200) {
            return [
                'success' => true,
                'response' => $response['result']
            ];
        }

        return [
            'success' => false,
            'status' => $response['status'],
            'response' => $response['result']
        ];
    }

    private static function makeUrl(string $u, string $pwd, string $des, string $msg, int $t, string $s_id)
    {
        $url = config('services.isms.api');
        $url .= "?un=$u&pwd=$pwd&dstno=$des&msg=$msg&type=$t&sendid=$s_id&agreedterm=YES";

        return $url;
    }

    private static function ismscURL(string $link)
    {
        $http = curl_init($link);

        curl_setopt($http, CURLOPT_RETURNTRANSFER, TRUE);
        $http_result = curl_exec($http);
        $http_status = curl_getinfo($http, CURLINFO_HTTP_CODE);
        curl_close($http);

        return [
            'status' => $http_status,
            'result' => $http_result
        ];
    }

    private static function formatPHNumber(string $number)
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (substr($number, 0, 2) === '63') {
            return $number;
        }

        if (substr($number, 0, 1) === '0') {
            return '63' . substr($number, 1);
        }

        if (strlen($number) === 10 && substr($number, 0, 1) === '9') {
            return '63' . $number;
        }

        return $number;
    }
}
