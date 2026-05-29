<?php

namespace App\Models;

use CodeIgniter\Model;

class DistributionBatchModel extends Model
{
    protected $table = 'distribution_batches';

    protected $allowedFields = [
        'roasting_batch_id',
        'batch_code',
        'store_name',
        'distribution_date',
        'qr_code'
    ];

    protected $useTimestamps = true;
}