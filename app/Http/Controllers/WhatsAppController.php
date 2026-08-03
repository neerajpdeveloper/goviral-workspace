<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    /**
     * WhatsApp par template message bhejne ka function
     */
    public function sendWhatsAppMessage(Request $request)
    {
        $token = config('services.whatsapp.token');
        $phoneNumberId = config('services.whatsapp.phone_number_id');
        $version = config('services.whatsapp.version', 'v18.0');

        $recipientPhone = '917455987808'; 

        $url = "https://graph.facebook.com/{$version}/{$phoneNumberId}/messages";

        $response = Http::withToken($token)->post($url, [
            "messaging_product" => "whatsapp",
            "to" => $recipientPhone,
            "type" => "template",
            "template" => [
                "name" => "hello_world", // Meta ka default test template
                "language" => [
                    "code" => "en_US"
                ]
            ]
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true, 
                'message' => 'Message sent successfully!',
                'data' => $response->json()
            ]);
        }

        return response()->json([
            'success' => false, 
            'error' => $response->json()
        ], $response->status());
    }

    /**
     * Webhook Verification (Meta jab URL verify karega)
     */
    public function verifyWebhook(Request $request)
    {
        $verifyToken = env('WHATSAPP_VERIFY_TOKEN', 'my_secure_verify_token');

        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === $verifyToken) {
                return response($challenge, 200);
            }
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }

    /**
     * Incoming Messages Receive karne ke liye Webhook
     */
    public function receiveWebhook(Request $request)
    {
        $data = $request->all();

        // Incoming message ko logs mein save karein ya process karein
        Log::info('WhatsApp Webhook Received: ', $data);

        // Yahan aap check kar sakte hain ki user ne kya message bheja hai
        if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $messageData = $data['entry'][0]['changes'][0]['value']['messages'][0];
            $senderPhone = $messageData['from']; // User ka number
            $messageText = $messageData['text']['body'] ?? ''; // User ka text message

            // Yahan aap apna chatbot ka logic ya ERP database saving likh sakte hain
        }

        return response()->json(['status' => 'success'], 200);
    }
}