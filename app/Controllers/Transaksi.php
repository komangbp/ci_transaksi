<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\CustomerModel;
use App\Models\BarangModel;

class Transaksi extends BaseController
{
    public function index()
    {
        $model = new TransaksiModel();
        $data['transaksi'] = $model->getTransaksi();
        return view('transaksi/index', $data);
    }

    public function create()
    {
        $data['customer'] = (new CustomerModel())->findAll();
        $data['barang']   = (new BarangModel())->findAll();
        return view('transaksi/create', $data);
    }

    public function store()
    {
        $model = new TransaksiModel();
        $model->insert([
            'id_customer' => $this->request->getPost('id_customer'),
            'id_barang'   => $this->request->getPost('id_barang'),
            'qty'         => $this->request->getPost('qty'),
            'date_time'   => date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/transaksi');
    }

    public function delete($id)
    {
        (new TransaksiModel())->delete($id);
        return redirect()->to('/transaksi');
    }
}
