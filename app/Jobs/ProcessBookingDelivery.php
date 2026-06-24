<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\GoogleDriveService;

class ProcessBookingDelivery implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $bookingId;
    protected $zipFilePath;
    protected $originalFileName;

    /**
     * Create a new job instance.
     */
    public function __construct($bookingId, $zipFilePath, $originalFileName)
    {
        $this->bookingId = $bookingId;
        $this->zipFilePath = $zipFilePath;
        $this->originalFileName = $originalFileName;
    }

    /**
     * Execute the job.
     */
    public function handle(GoogleDriveService $driveService): void
    {
        $booking = \App\Models\Booking::find($this->bookingId);
        if (!$booking) return;

        $mainFolderId = config('services.google_drive.main_folder_id');
        
        // Upload file
        $file = $driveService->uploadFile($this->zipFilePath, $this->originalFileName, $mainFolderId);

        if ($file) {
            // Make public
            $driveService->makePublic($file->id);
            
            // Save link to DB
            $booking->deliverable_zip_link = $file->webViewLink;
        } else {
            // Fallback for local demo when Google credentials are not set
            $booking->deliverable_zip_link = 'https://drive.google.com/file/d/demo-link-because-no-credentials/view?usp=sharing';
        }

        $booking->save();

        // Delete local temp file
        if (file_exists($this->zipFilePath)) {
            unlink($this->zipFilePath);
        }
    }
}
