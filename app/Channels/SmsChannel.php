<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Jawalycom\SMSGateway4Jawaly\Facades\SMSGateway;

class SmsChannel
{
    /**
     * Send the given notification.
     *
     * @param mixed $notifiable
     * @param Notification $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        $notification = $notification->toSms($notifiable);
        $phone = $notification['phone'];
        $message = "OTP:" . $notification['token'];

        if (env('JAWALY_SMS_SENDER')){
            $this->sendUsingJawaly($phone, $message);
        } else {
            $url = "http://sms.connectsaudi.com/sendurl.aspx?user=AKStrans&pwd=s6by61up&CountryCode=ALL&senderid=AKS&mobileno=$phone&msgtext=$message";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $curl_scraped_page = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);
            Log::info('SMS API Response', [
                'phone'      => $phone,
                'message'    => $message,
                'http_code'  => $httpCode,
                'response'   => $curl_scraped_page,
                'curl_error' => $curlError,
            ]);
        }
    }

    /**
     * @param $phone
     * @param $message
     * @return void
     */
    protected function sendUsingJawaly($phone, $message)
    {
        // Send SMS to a single number
        $result = SMSGateway::send($phone, $message, Config::get('jawaly-sms.default_sender'));

        // Check the result
        if (!empty($result['success'])) {
            Log::info("Message sent successfully to: " . $phone);
            if (!empty($result['job_ids'])) {
                Log::info("Job IDs: " . implode(', ', $result['job_ids']));
            }
        } else {
            Log::info("Failed to send message to: " . $phone);
            if (!empty($result['errors'])) {
                foreach ($result['errors'] as $error => $numbers) {
                    Log::info("Error: $error - Numbers: " . implode(', ', $numbers));
                }
            }
        }
    }
}
