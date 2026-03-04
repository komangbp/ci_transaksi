<?= $this->include('layout/header') ?>

<h3>Add Transaksi</h3>

<form method="post" action="<?php echo base_url('transaksi/store') ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Customer</label>
        <select name="id_customer" class="form-control" required>
            <?php foreach ($customer as $c): ?>
                <option value="<?= $c['id_customer'] ?>">
                    <?= $c['nama_customer'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Nama Barang</label>
        <select name="id_barang" class="form-control" required>
            <?php foreach ($barang as $b): ?>
                <option value="<?= $b['id_barang'] ?>">
                    <?= $b['nama_barang'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Qty</label>
        <input type="number" name="qty" class="form-control" required>
    </div>

    <button class="btn btn-success">Tambah Data</button>
    <a href="<?= base_url('transaksi') ?>" class="btn btn-secondary">Kembali</a>
</form>