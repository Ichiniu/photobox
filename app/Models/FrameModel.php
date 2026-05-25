<?php

namespace App\Models;

use CodeIgniter\Model;

class FrameModel extends Model
{
    protected $table            = 'frames';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'image_path', 'total_slots', 'status'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}
