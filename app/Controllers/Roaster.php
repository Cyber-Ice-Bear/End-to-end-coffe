<?php

namespace App\Controllers;

use App\Models\FarmerBatchModel;
use App\Models\RoastingBatchModel;

class Roaster extends BaseController
{
    protected $roastingModel;
    protected $farmerModel;

    public function __construct()
    {
        $this->roastingModel = new RoastingBatchModel();
        $this->farmerModel = new FarmerBatchModel();
    }

    public function index()
    {
        $data['roastings'] = $this->roastingModel
            ->select('
                roasting_batches.*,
                farmer_batches.batch_code as farmer_batch,
                farmer_batches.farmer_name
            ')
            ->join(
                'farmer_batches',
                'farmer_batches.id = roasting_batches.farmer_batch_id'
            )
            ->findAll();

        return view('roaster/index', $data);
    }

    public function create()
    {
        $data['farmers'] = $this->farmerModel->findAll();

        return view('roaster/create', $data);
    }

    public function store()
    {
        $this->roastingModel->save([

            'farmer_batch_id' => $this->request->getPost('farmer_batch_id'),

            'batch_code' => 'RST-' . rand(100,999),

            'roast_level' => $this->request->getPost('roast_level'),

            'production_date' => $this->request->getPost('production_date'),

        ]);

        return redirect()->to('/roaster')
            ->with('success', 'Roasting batch created successfully');
    }

    public function delete($id)
    {
        $this->roastingModel->delete($id);

        return redirect()->to('/roaster')
            ->with('success', 'Roasting batch deleted successfully');
    }
}