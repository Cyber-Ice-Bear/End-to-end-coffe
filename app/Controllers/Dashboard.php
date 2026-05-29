<?php

namespace App\Controllers;

use App\Models\FarmerBatchModel;
use App\Models\RoastingBatchModel;
use App\Models\DistributionBatchModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $farmerModel = new FarmerBatchModel();
        $roastingModel = new RoastingBatchModel();
        $distributionModel = new DistributionBatchModel();

        $data = [

            'title' => 'Dashboard',

            'total_farmer' => $farmerModel->countAll(),

            'total_roasting' => $roastingModel->countAll(),

            'total_distribution' => $distributionModel->countAll(),

            'total_qr' => $distributionModel
                                ->where('qr_code !=', null)
                                ->countAllResults()

        ];

        return view('dashboard/index', $data);
    }
}