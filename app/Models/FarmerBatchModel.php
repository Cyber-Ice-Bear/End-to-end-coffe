<?php

namespace App\Models;

use CodeIgniter\Model;

class FarmerBatchModel extends Model
{
    protected $table = 'farmer_batches';

    protected $allowedFields = [
        'batch_code',
        'farmer_name',
        'origin',
        'harvest_date'
    ];

    protected $useTimestamps = true;
}