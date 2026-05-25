<?php

namespace App\Models;

use CodeIgniter\Model;

class SessionPhotoModel extends Model
{
    protected $table            = 'session_photos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['session_id', 'slot_number', 'image_path'];
    protected $useTimestamps    = false;
}
