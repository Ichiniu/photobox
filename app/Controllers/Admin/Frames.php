<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FrameModel;

class Frames extends BaseController
{
    protected $frameModel;

    public function __construct()
    {
        $this->frameModel = new FrameModel();
    }

    public function index(): string
    {
        $data['frames'] = $this->frameModel->findAll();
        return view('admin/frames', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[255]',
            'total_slots' => 'required|in_list[2,3,4,6,8]',
            'frame_image' => [
                'rules' => 'uploaded[frame_image]|mime_in[frame_image,image/png,image/webp]|max_size[frame_image,2048]',
                'errors' => [
                    'uploaded' => 'Please upload a frame image.',
                    'mime_in' => 'Only PNG or WEBP frame images are supported.',
                    'max_size' => 'Frame image must be under 2MB.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('frame_image');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/frames', $newName);

            $this->frameModel->insert([
                'name'        => $this->request->getPost('name'),
                'image_path'  => 'uploads/frames/' . $newName,
                'total_slots' => (int) $this->request->getPost('total_slots'),
                'status'      => 'active'
            ]);

            return redirect()->to('/admin/frames')->with('success', 'Frame added successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload frame.');
    }

    public function toggle($id)
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to('/admin/frames')->with('error', 'Method Not Allowed');
        }

        $frame = $this->frameModel->find($id);
        if (!$frame) {
            return redirect()->to('/admin/frames')->with('error', 'Frame not found.');
        }

        $newStatus = ($frame['status'] === 'active') ? 'inactive' : 'active';
        $this->frameModel->update($id, ['status' => $newStatus]);

        return redirect()->to('/admin/frames')->with('success', 'Frame status updated!');
    }

    public function delete($id)
    {
        if ($this->request->getMethod() !== 'POST') {
            return redirect()->to('/admin/frames')->with('error', 'Method Not Allowed');
        }

        $frame = $this->frameModel->find($id);
        if (!$frame) {
            return redirect()->to('/admin/frames')->with('error', 'Frame not found.');
        }

        if ($frame['id'] == 1) {
            return redirect()->to('/admin/frames')->with('error', 'Cannot delete default frame template.');
        }

        // Delete physical file
        $filePath = FCPATH . $frame['image_path'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        $this->frameModel->delete($id);

        return redirect()->to('/admin/frames')->with('success', 'Frame deleted successfully!');
    }
}
