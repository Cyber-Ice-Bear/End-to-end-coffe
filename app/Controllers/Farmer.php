<?php

namespace App\Controllers;

use App\Models\FarmerBatchModel;

class Farmer extends BaseController
{
    protected $farmerModel;

    public function __construct()
    {
        $this->farmerModel = new FarmerBatchModel();
    }

    public function index()
    {
        $data['farmers'] = $this->farmerModel->findAll();

        return view('farmer/index', $data);
    }

    public function create()
    {
        return view('farmer/create');
    }

    public function store()
    {
        $this->farmerModel->save([

            'batch_code' => 'FRM-' . rand(100,999),

            'farmer_name' => $this->request->getPost('farmer_name'),

            'origin' => $this->request->getPost('origin'),

            'harvest_date' => $this->request->getPost('harvest_date'),

        ]);

        return redirect()->to('/farmer')
            ->with('success', 'Farmer batch created successfully');
    }

    public function delete($id)
    {
        $this->farmerModel->delete($id);

       return redirect()->to('/farmer')
            ->with('success', 'Farmer batch deleted successfully');
    }
}