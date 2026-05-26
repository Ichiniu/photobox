<?php

namespace App\Controllers;

use App\Models\PhotoSessionModel;
use App\Models\SessionPhotoModel;
use App\Models\FrameModel;

class Session extends BaseController
{
    /**
     * POST session/start
     * Create a new photo session for the selected frame.
     */
    public function start()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ]);
        }

        $frameId = $this->request->getPost('frame_id');

        if (empty($frameId)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing parameter: frame_id'
            ]);
        }

        $frameModel = new FrameModel();
        $frame = $frameModel->find($frameId);

        if (!$frame || $frame['status'] !== 'active') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Frame not found or inactive.'
            ]);
        }

        $sessionModel = new PhotoSessionModel();
        $sessionId = $sessionModel->insert([
            'frame_id'            => $frameId,
            'current_take_number' => 1,
            'status'              => 'in_progress',
        ]);

        if ($sessionId) {
            return $this->response->setJSON([
                'status'              => 'success',
                'session_id'          => $sessionId,
                'frame_id'            => (int) $frameId,
                'total_slots'         => (int) $frame['total_slots'],
                'current_take_number' => 1,
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Failed to create photo session.'
        ]);
    }

    /**
     * POST session/capture
     * Save a single slot photo within an active session.
     */
    public function capture()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ]);
        }

        $sessionId   = $this->request->getPost('session_id');
        $slotNumber  = $this->request->getPost('slot_number');
        $base64Image = $this->request->getPost('image');

        if (empty($sessionId) || empty($slotNumber) || empty($base64Image)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing parameters: session_id, slot_number, or image.'
            ]);
        }

        // Validate session
        $sessionModel = new PhotoSessionModel();
        $session = $sessionModel->find($sessionId);

        if (!$session || $session['status'] !== 'in_progress') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Session not found or already completed.'
            ]);
        }

        // Validate slot number against frame's total_slots
        $frameModel = new FrameModel();
        $frame = $frameModel->find($session['frame_id']);
        $totalSlots = (int) $frame['total_slots'];
        $slotNumber = (int) $slotNumber;

        if ($slotNumber < 1 || $slotNumber > $totalSlots) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => "Invalid slot_number. Must be between 1 and {$totalSlots}."
            ]);
        }

        // Parse base64
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid image payload format.'
            ]);
        }

        $decodedImage = base64_decode($base64Image);
        if ($decodedImage === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Base64 decoding failed.'
            ]);
        }

        // Ensure directory exists
        $uploadDir = FCPATH . 'uploads/session_photos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'session_' . $sessionId . '_slot_' . $slotNumber . '_' . date('Ymd_His') . '.jpg';
        $filepath = $uploadDir . $filename;

        if (file_put_contents($filepath, $decodedImage) === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to write capture to disk.'
            ]);
        }

        $dbPath = 'uploads/session_photos/' . $filename;

        // Check if this slot already has a photo (retake scenario) — delete old file
        $photoModel = new SessionPhotoModel();
        $existing = $photoModel->where('session_id', $sessionId)
                               ->where('slot_number', $slotNumber)
                               ->first();

        if ($existing) {
            // Delete old file
            $oldFile = FCPATH . $existing['image_path'];
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
            // Update existing record
            $photoModel->update($existing['id'], ['image_path' => $dbPath]);
        } else {
            // Insert new record
            $photoModel->insert([
                'session_id'  => $sessionId,
                'slot_number' => $slotNumber,
                'image_path'  => $dbPath,
            ]);
        }

        // Calculate next take number (find first unfilled slot)
        $filledSlots = $photoModel->where('session_id', $sessionId)->findAll();
        $filledSlotNumbers = array_column($filledSlots, 'slot_number');
        $nextTake = null;

        for ($i = 1; $i <= $totalSlots; $i++) {
            if (!in_array($i, $filledSlotNumbers)) {
                $nextTake = $i;
                break;
            }
        }

        $allCaptured = ($nextTake === null);

        // Update session
        $updateData = [];
        if ($allCaptured) {
            $updateData['current_take_number'] = $totalSlots;
        } else {
            $updateData['current_take_number'] = $nextTake;
        }
        $sessionModel->update($sessionId, $updateData);

        return $this->response->setJSON([
            'status'              => 'success',
            'message'             => "Slot {$slotNumber} saved.",
            'slot_number'         => $slotNumber,
            'file_path'           => base_url($dbPath),
            'all_captured'        => $allCaptured,
            'current_take_number' => $allCaptured ? null : $nextTake,
            'filled_slots'        => array_map('intval', $filledSlotNumbers),
        ]);
    }

    /**
     * POST session/retake
     * Remove a specific slot photo so user can re-capture it.
     */
    public function retake()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ]);
        }

        $sessionId  = $this->request->getPost('session_id');
        $slotNumber = $this->request->getPost('slot_number');

        if (empty($sessionId) || empty($slotNumber)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing parameters: session_id or slot_number.'
            ]);
        }

        $sessionModel = new PhotoSessionModel();
        $session = $sessionModel->find($sessionId);

        if (!$session || $session['status'] !== 'in_progress') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Session not found or already completed.'
            ]);
        }

        $photoModel = new SessionPhotoModel();
        $existing = $photoModel->where('session_id', $sessionId)
                               ->where('slot_number', (int) $slotNumber)
                               ->first();

        if ($existing) {
            // Delete physical file
            $oldFile = FCPATH . $existing['image_path'];
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
            $photoModel->delete($existing['id']);
        }

        // Update current_take_number to this slot
        $sessionModel->update($sessionId, [
            'current_take_number' => (int) $slotNumber,
        ]);

        return $this->response->setJSON([
            'status'              => 'success',
            'message'             => "Slot {$slotNumber} cleared for retake.",
            'current_take_number' => (int) $slotNumber,
        ]);
    }

    /**
     * POST session/finalize
     * Composite all slot photos + frame into final image, mark session completed.
     */
    public function finalize()
    {
        if ($this->request->getMethod() !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON([
                'status'  => 'error',
                'message' => 'Method Not Allowed'
            ]);
        }

        $sessionId   = $this->request->getPost('session_id');
        $base64Image = $this->request->getPost('image');

        if (empty($sessionId) || empty($base64Image)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing parameters: session_id or image.'
            ]);
        }

        $sessionModel = new PhotoSessionModel();
        $session = $sessionModel->find($sessionId);

        if (!$session || $session['status'] !== 'in_progress') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Session not found or already completed.'
            ]);
        }

        // Parse base64
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $base64Image = substr($base64Image, strpos($base64Image, ',') + 1);
        } else {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid image payload format.'
            ]);
        }

        $decodedImage = base64_decode($base64Image);
        if ($decodedImage === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Base64 decoding failed.'
            ]);
        }

        // Save final composite
        $uploadDir = FCPATH . 'uploads/hasil/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = 'strip_' . date('Ymd_His') . '_session_' . $sessionId . '.jpg';
        $filepath = $uploadDir . $filename;

        if (file_put_contents($filepath, $decodedImage) === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Failed to write final image to disk.'
            ]);
        }

        $dbPath = 'uploads/hasil/' . $filename;

        // Update session as completed
        $sessionModel->update($sessionId, [
            'status'           => 'completed',
            'final_image_path' => $dbPath,
        ]);

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => 'Photo strip finalized and saved!',
            'file_path' => base_url($dbPath),
        ]);
    }
}
