<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoSessionModel extends Model
{
    protected $table            = 'photo_sessions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['frame_id', 'current_take_number', 'status', 'final_image_path'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}
