<?php

namespace App\Models;

use CodeIgniter\Model;

class RoastingBatchModel extends Model
{
    protected $table = 'roasting_batches';

    protected $allowedFields = [
        'farmer_batch_id',
        'batch_code',
        'roast_level',
        'production_date'
    ];

    protected $useTimestamps = true;
}