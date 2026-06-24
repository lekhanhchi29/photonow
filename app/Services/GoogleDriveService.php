<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    protected $client;
    protected $driveService;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setApplicationName('Photonow');
        $this->client->setScopes([\Google\Service\Drive::DRIVE]);

        $clientId = config('services.google_drive.client_id');
        $clientSecret = config('services.google_drive.client_secret');
        $refreshToken = config('services.google_drive.refresh_token');

        if ($clientId && $clientSecret && $refreshToken) {
            // Sử dụng OAuth 2.0
            $this->client->setClientId($clientId);
            $this->client->setClientSecret($clientSecret);
            $this->client->refreshToken($refreshToken);
            $this->driveService = new Drive($this->client);
        } else {
            // Fallback: dùng service account cũ nếu có
            $credentialsPath = storage_path('app/google-credentials.json');
            $envCredentialsPath = config('services.google_drive.service_account_json');
            
            if ($envCredentialsPath) {
                $path = base_path($envCredentialsPath);
                if (file_exists($path)) {
                    $credentialsPath = $path;
                }
            }

            if (!file_exists($credentialsPath)) {
                Log::warning("Google Drive credentials not found.");
            } else {
                $this->client->setAuthConfig($credentialsPath);
                $this->driveService = new Drive($this->client);
            }
        }
    }

    /**
     * Upload a file to Google Drive
     *
     * @param string $localFilePath
     * @param string $fileName
     * @param string|null $parentFolderId
     * @return DriveFile|null
     */
    public function uploadFile(string $localFilePath, string $fileName, string $parentFolderId = null)
    {
        if (!$this->driveService) return null;

        $fileMetadata = new DriveFile([
            'name' => $fileName,
        ]);

        if ($parentFolderId) {
            $fileMetadata->setParents([$parentFolderId]);
        }

        $content = file_get_contents($localFilePath);
        $mimeType = mime_content_type($localFilePath);

        try {
            $file = $this->driveService->files->create($fileMetadata, [
                'data' => $content,
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
                'fields' => 'id, webViewLink, webContentLink'
            ]);

            return $file;
        } catch (\Exception $e) {
            Log::error("Error uploading file to Google Drive: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Make a file or folder public (Anyone with link can view)
     *
     * @param string $fileId
     * @return bool
     */
    public function makePublic(string $fileId)
    {
        if (!$this->driveService) return false;

        $permission = new Permission([
            'type' => 'anyone',
            'role' => 'reader',
        ]);

        try {
            $this->driveService->permissions->create($fileId, $permission);
            return true;
        } catch (\Exception $e) {
            Log::error("Error setting public permission: " . $e->getMessage());
            return false;
        }
    }
}
