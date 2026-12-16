<?php 
namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class BrevoSmsService
{
    protected $client;
    protected $apiKey;
    protected $sender;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.brevo.com/v3/',
            'headers' => [
                'accept' => 'application/json',
                'api-key' => env('BREVO_API_KEY'),
                'content-type' => 'application/json',
            ],
        ]);
        
        $this->apiKey = env('BREVO_API_KEY');
        $this->sender = env('BREVO_SENDER', 'SOGEMAD');
    }

    public function sendSms($to, $message)
    {
        // Envoi SMS temporairement désactivé.
        // $response = $this->client->post('transactionalSMS/sms', [
        //     'json' => [
        //         'sender' => $this->sender,
        //         'recipient' => $to,
        //         'content' => $message,
        //     ],
        // ]);

        return false;
    }
}
