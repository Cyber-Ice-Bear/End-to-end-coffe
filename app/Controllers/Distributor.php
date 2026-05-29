<?php

namespace App\Controllers;

use App\Models\DistributionBatchModel;
use App\Models\RoastingBatchModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;


class Distributor extends BaseController
{
    protected $distributionModel;
    protected $roastingModel;

    public function __construct()
    {
        $this->distributionModel = new DistributionBatchModel();
        $this->roastingModel = new RoastingBatchModel();
    }

    public function index()
    {
        $data['distributions'] = $this->distributionModel

            ->select('
                distribution_batches.*,
                roasting_batches.batch_code as roasting_batch,
                roasting_batches.roast_level,
                farmer_batches.farmer_name
            ')

            ->join(
                'roasting_batches',
                'roasting_batches.id = distribution_batches.roasting_batch_id'
            )

            ->join(
                'farmer_batches',
                'farmer_batches.id = roasting_batches.farmer_batch_id'
            )

            ->findAll();

        return view('distributor/index', $data);
    }

    public function create()
    {
        $data['roastings'] = $this->roastingModel

            ->select('
                roasting_batches.*,
                farmer_batches.farmer_name
            ')

            ->join(
                'farmer_batches',
                'farmer_batches.id = roasting_batches.farmer_batch_id'
            )

            ->findAll();

        return view('distributor/create', $data);
    }

  public function store()
    {
    $batchCode = 'DST-' . rand(100,999);

    $trackingUrl = base_url('/tracking/' . $batchCode);

    $qrCode = new QrCode($trackingUrl);
    $writer = new PngWriter();
    $result = $writer->write($qrCode);
    $qrName = $batchCode . '.png';

    $result->saveToFile(
        FCPATH . 'qrcodes/' . $qrName
    );

  

    $this->distributionModel->save([

        'roasting_batch_id' => $this->request->getPost('roasting_batch_id'),

        'batch_code' => $batchCode,

        'store_name' => $this->request->getPost('store_name'),

        'distribution_date' => $this->request->getPost('distribution_date'),

        'qr_code' => $qrName,

    ]);

    return redirect()->to('/distributor')
        ->with('success', 'Distribution batch created successfully');
    }

    public function delete($id)
    {
        $this->distributionModel->delete($id);

        return redirect()->to('/distributor')
            ->with('success', 'Distribution batch deleted successfully');
    }
}