<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;

class GoogleAuthController extends Controller
{
    public function getClient()
    {
        $client = new Client();
        $client->setApplicationName('Photonow');
        $client->setScopes([\Google\Service\Drive::DRIVE]);
        $client->setAuthConfig([
            'web' => [
                'client_id' => config('services.google_drive.client_id'),
                'project_id' => 'photonow',
                'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
                'token_uri' => 'https://oauth2.googleapis.com/token',
                'auth_provider_x509_cert_url' => 'https://www.googleapis.com/oauth2/v1/certs',
                'client_secret' => config('services.google_drive.client_secret'),
                'redirect_uris' => [url('/google/callback')]
            ]
        ]);
        $client->setAccessType('offline');
        $client->setPrompt('select_account consent');

        return $client;
    }

    public function auth()
    {
        $client = $this->getClient();
        $authUrl = $client->createAuthUrl();
        return redirect()->away($authUrl);
    }

    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return "Error: No authorization code found.";
        }

        $client = $this->getClient();
        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        if (array_key_exists('error', $token)) {
            return "Error: " . $token['error'];
        }

        $refreshToken = $client->getRefreshToken();

        return response()->json([
            'message' => 'Lấy token thành công! Hãy copy đoạn mã refresh_token bên dưới và dán vào file .env ở biến GOOGLE_DRIVE_REFRESH_TOKEN',
            'refresh_token' => $refreshToken,
            'full_token_info' => $token
        ]);
    }
}
