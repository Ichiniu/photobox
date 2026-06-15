<?php

namespace App\Controllers;

use App\Models\FrameModel;
use App\Models\SettingModel;

class Home extends BaseController
{
    public function index(): string
    {
        $frameModel = new FrameModel();
        $settingModel = new SettingModel();

        // Get active frames
        $frames = $frameModel->where('status', 'active')->findAll();

        $rawSettings = $settingModel->findAll();
        $settings = [];
        foreach ($rawSettings as $s) {
            $settings[$s['key']] = $s['value'];
        }
        $settings['app_name'] = 'Chzan Photobox';

        // Set default settings if not exists in DB
        $data = [
            'frames'   => $frames,
            'settings' => [
                'app_name'           => $settings['app_name'],
                'countdown_duration' => $settings['countdown_duration'] ?? 5,
                'default_filter'     => $settings['default_filter'] ?? 'calm',
            ]
        ];

        return view('camera', $data);
    }
}
