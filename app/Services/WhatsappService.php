<?php

namespace App\Services;

use App\Models\Pengaturan;

class WhatsappService
{
    public function send(string $message, string $phone): void
    {
        $token = Pengaturan::first()?->fonnte_token;

        // Jika token belum diset, skip pengiriman
        if (empty($token)) {
            \Log::info('WhatsApp tidak dikirim: Fonnte token belum dikonfigurasi di Pengaturan.');
            return;
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => [
                'target'      => $phone,
                'message'     => $message,
                'countryCode' => '62',
            ],
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $token,
            ],
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            \Log::warning('WhatsApp send failed: ' . curl_error($curl));
        }

        curl_close($curl);
    }
}
