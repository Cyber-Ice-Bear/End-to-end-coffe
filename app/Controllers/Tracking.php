<?php

namespace App\Controllers;

use App\Models\DistributionBatchModel;

class Tracking extends BaseController
{
    protected $distributionModel;

    public function __construct()
    {
        $this->distributionModel = new DistributionBatchModel();
    }

    public function index($batchCode)
    {
        $data['product'] = $this->distributionModel

            ->select('
                distribution_batches.*,

                roasting_batches.batch_code as roasting_batch,
                roasting_batches.roast_level,

                farmer_batches.batch_code as farmer_batch,
                farmer_batches.farmer_name,
                farmer_batches.origin
            ')

            ->join(
                'roasting_batches',
                'roasting_batches.id = distribution_batches.roasting_batch_id'
            )

            ->join(
                'farmer_batches',
                'farmer_batches.id = roasting_batches.farmer_batch_id'
            )

            ->where('distribution_batches.batch_code', $batchCode)

            ->first();

        return view('tracking/index', $data);
    }
}