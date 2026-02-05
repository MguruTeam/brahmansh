<?php

namespace App\Services;
use GuzzleHttp\Client;

class FCMService
{


     // Public property to store the service account key
     public $serviceAccountKey = [
            "type"=>"service_account",
            "project_id"=> "brahmansh-a4c4e",
            "private_key_id"=> "22d30763076dcf77fe0d4e6ce7cb70d825d3c430",
            "private_key"=> "-----BEGIN PRIVATE KEY-----\nMIIEvAIBADANBgkqhkiG9w0BAQEFAASCBKYwggSiAgEAAoIBAQCn/vDttbo4VyFG\nceiRTE4/mEB+SPlLZSpBvEsIG85nRYqeZtsBo2PGV/dfxtiabfgwDxF1vndDvuhE\ndIE54O4IbosnTQuz7f4cJ6ITKISn5kZnC77jsXXBKnWGvxPp2m3QKxLbl2EadEDJ\nww6QF+ln4mnirZqD6Xqk6qelM/foA6q5BX28KQXUJk0ip2DJiy/cGrCf2XVyOzO2\nNVp1Kood42CoiS//Ml6S3hzwqh1JvIDzRMLPoiCY4zOarqFMnL9wexmGs6iRjKH9\nsU13S3QosNmAES8LfXphQxAM4B67+dR6gcgJ8WaW7uS2e//g0U5UMEwoO3+YAh7U\neN4y/wrLAgMBAAECggEACjwa2bvJrOQJOwopu1+bbTFtgHDmsZ3n5w0j9X1oMKkV\npGF4ANxyi2NrLT+A877OZFmOqUGhpEcNtIBakFGjsgmcdBg0DDhShzMwIxwQiBm1\n4VJF+DsLOJz8swLFVLWoUHEUJ++yWUYkdx/pYISS0jyCuFSP4Ah9HqEzKUcf8j3c\n1/hJhkq+/eqgXbdhLNpRCK3Aqxa0N5AH0vN/xwtYFeE6A68V6GOA1tGD2eDXcmJS\n5g72Fl+AeQZfHdrPZliRyGDAiKCMEnM5gP9WoY6r1R61SdSSp0oQFES6kb8Y6zOV\nHMem0W7VNIB7h7pWitp2PKQYqCVmfqfTWAqkhbj3tQKBgQDazwhebnFTb9fyKPNp\n7a7fKWP/HCu34wjyr1ReMXHflbeFsq43hV2oxWlVIKeH4mLiGepLaQIoeHCk4sRv\nrJN3Hq/ttsMyl5aFW1RukF/x+QcgOeAoSLtoJi8Hne9VmsPQuYDQAT5JSBh2AN9P\nWl99Gnjx6Ni6fSaRtI4ltGdDhQKBgQDEjObV51zwtACaDrEkyKUwMo6zW7kErhqj\n/HpC/uJJ+6Uw00Bb//67DWcroV2NHJq2lHMLwlAaJuUTAMGmL6+c7oM7KcgCbMai\n2vmy+CXmiu5SbZMdGFwTbYF6b1wGCnzjgwscwTmkcfYzTEUU+/iHGyL+CCORMtet\nuvPipA6eDwKBgHXQGYp23u/0/Yn2wLFdd9XSvHPE4Ek/pja9bqjU6KJhQ5JqVeGx\nHm/b804RqgLBQ0rId12pKa9OwiAVtX0Hp9Lwo/tTd6CK/FHLjheGBxMLaenRH7+x\nAa8fOB1azV4DWcHNz+yvbrEYb4tCBvr8BwQeN9bQ77jh391+ITdt/lfdAoGAH4hD\nWDm/7VXTauPEg5Q0/CCASEIE0r1jxL8yliDyCNB4VfbuMlRFd5jU3mkK6yKVp4j1\nVAOeejOXOI88gf7Qe6rAHvO7BLiSvXnH6XBqFCxhw5OUsGxCCVPeG9hVuRphotZZ\nKAnPx5QI3X3070LlQjeWS47eteKkO1js24VaWv0CgYAGXXJ6Cnv+yNcRCUdOQycV\n+bkLjqmq0fMjDXcKAsKzOzDNpVFV1xhKHyvJfkM9Cx2Ks9t6l1YHiZJn+M3N9sxL\nUHsOOyOCGnc/7Tq5RQYYlmC879w/CyUprJnL1Vy/BM0E4EAIFxZ1Qm5cns0Hxsk5\nkf+NKB/U+bODy2KZk0HGWQ==\n-----END PRIVATE KEY-----\n",
            "client_email"=> "firebase-adminsdk-fbsvc@brahmansh-a4c4e.iam.gserviceaccount.com",
            "client_id"=> "107123554098364178090",
            "auth_uri"=> "https://accounts.google.com/o/oauth2/auth",
            "token_uri"=> "https://oauth2.googleapis.com/token",
            "auth_provider_x509_cert_url"=> "https://www.googleapis.com/oauth2/v1/certs",
            "client_x509_cert_url"=> "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-fbsvc%40brahmansh-a4c4e.iam.gserviceaccount.com",
            "universe_domain"=> "googleapis.com"
    ];


public static function send($userDeviceDetail, $notification)
{
    $fcmService = new self();
    $projectId = 'brahmansh-a4c4e';
    $serverApiKey = '22d30763076dcf77fe0d4e6ce7cb70d825d3c430';
    $accessToken = $fcmService->getAccessToken($serverApiKey);

    $endpoint = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';

    $responses = []; // Array to store individual responses

    foreach ($userDeviceDetail->pluck('fcmToken')->all() as $token) {
        $notificationType = isset($notification['body']['notificationType']) ? (string) $notification['body']['notificationType'] : null;

        $payload = [
            'message' => [
                'token' => $token,
                // 'notification' => [
                //   'title' => $notification['title'],
                // ],
                'data' => [
                    'title' => $notification['title'],
                     'description' => $notification['body']['description'],
                    'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    'body' => json_encode($notification['body']),

                ],
                'android' => [
                    'priority' => 'high',
                ],
            ],
        ];


        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $responses[] = json_decode($response, true);
    }

    return $responses;
}


    private function getAccessToken($serverApiKey)
    {
        $url = 'https://www.googleapis.com/oauth2/v4/token';
        $data = [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $this->generateJwtAssertion($serverApiKey),
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        $body = json_decode($response, true);

        return $body['access_token'];
    }


    private function generateJwtAssertion($serverApiKey)
{
    $now = time();
    $exp = $now + 3600; // Token expires in 1 hour

    $jwtClaims = [
        'iss' => $this->serviceAccountKey['client_email'],
        'sub' => $this->serviceAccountKey['client_email'],
        'aud' => 'https://www.googleapis.com/oauth2/v4/token',
        'scope' => 'https://www.googleapis.com/auth/cloud-platform',
        'iat' => $now,
        'exp' => $exp,
    ];

    $jwtHeader = [
        'alg' => 'RS256',
        'typ' => 'JWT',
    ];

    $base64UrlEncodedHeader = $this->base64UrlEncode(json_encode($jwtHeader));
    $base64UrlEncodedClaims = $this->base64UrlEncode(json_encode($jwtClaims));

    $signatureInput = $base64UrlEncodedHeader.'.'.$base64UrlEncodedClaims;

    $privateKey = openssl_pkey_get_private($this->serviceAccountKey['private_key']);
    openssl_sign($signatureInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);
    openssl_free_key($privateKey);

    $base64UrlEncodedSignature = $this->base64UrlEncode($signature);

    return $signatureInput.'.'.$base64UrlEncodedSignature;
}

    private function base64UrlEncode($input)
    {
        return rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
    }
}

