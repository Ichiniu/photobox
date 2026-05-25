<?php

namespace App\Controllers;

use App\Models\PhotoModel;
use App\Models\FrameModel;

class Capture extends BaseController
{
    public function save()
    {
        // Require POST request
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ]);
        }

        $frameId = $this->request->getPost('frame_id');
        $base64Image = $this->request->getPost('image');

        if (empty($base64Image) || empty($frameId)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing parameter frame_id or image payload.'
            ]);
        }

        // Verify frame exists
        $frameModel = new FrameModel();
        $frame = $frameModel->find($frameId);
        if (!$frame) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Selected frame is invalid or does not exist.'
            ]);
        }

        // Parse base64 string
        // Format is usually: "data:image/jpeg;base64,..."
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]); // png, jpeg, etc.
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid image payload format.'
            ]);
        }

        $base64Image = base64_decode($base64Image);
        if ($base64Image === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Base64 decoding failed.'
            ]);
        }

        // Ensure directory exists
        $uploadDir = FCPATH . 'uploads/hasil/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate safe unique filename
        $filename = 'photo_' . date('Ymd_His') . '_' . uniqid() . '.jpg';
        $filepath = $uploadDir . $filename;

        if (file_put_contents($filepath, $base64Image) === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to write capture to disk.'
            ]);
        }

        // Save metadata into database
        $photoModel = new PhotoModel();
        $dbPath = 'uploads/hasil/' . $filename;
        $insertId = $photoModel->insert([
            'frame_id'   => $frameId,
            'image_path' => $dbPath
        ]);

        if ($insertId) {
            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Capture saved successfully!',
                'photo_id'  => $insertId,
                'file_path' => base_url($dbPath)
            ]);
        } else {
            // Cleanup on DB fail
            if (file_exists($filepath)) {
                @unlink($filepath);
            }
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to save metadata to database.'
            ]);
        }
    }
}
