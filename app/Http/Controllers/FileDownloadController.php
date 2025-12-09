<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Attachment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FileDownloadController extends Controller
{
    public function downloadfile(Attachment $attachment)
    {
        $user = Auth::user();

        if ($this->userCanAccessFile($user, $attachment) || $user->current_role == User::ADMIN) {
            $filePath = $attachment->file_path;

            if (Storage::exists($filePath)) {

                return response()->download(Storage::path($filePath));
            } else {
                abort(404, 'File not found');
            }
        } else {
            abort(403, 'Unauthorized access');
        }
    }

    private function userCanAccessFile($user, $attachment)
    {

        if ($attachment->user_id === $user->id || $attachment->relatable_id === $user->id) {
            return true;
        }


        // Check if the user has a specific role or permission
        // Example: if($user->hasRole('admin') || $user->hasPermission('download_files')) {
        //     return true;
        // }


        return false;
    }
}
