<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $allowedFields = ['id_customer','id_barang','qty','date_time'];

    public function getTransaksi()
    {
        return $this->select('transaksi.*, customer.nama_customer, barang.nama_barang, barang.harga_barang')
            ->join('customer','customer.id_customer=transaksi.id_customer')
            ->join('barang','barang.id_barang=transaksi.id_barang')
            ->findAll();
    }
}
