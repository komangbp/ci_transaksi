<?= $this->include('layout/header') ?>

<h3>Data Transaksi</h3>
<a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary mb-3">
    Add Transaksi
</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Customer</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>
    <?php foreach ($transaksi as $t): ?>
        <tr>
            <td><?= $t['id_transaksi'] ?></td>
            <td><?= $t['nama_customer'] ?></td>
            <td><?= $t['nama_barang'] ?></td>
            <td><?= number_format($t['harga_barang']) ?></td>
            <td><?= $t['qty'] ?></td>
            <td><?= number_format($t['harga_barang'] * $t['qty']) ?></td>

            <td>
                <a href="<?= base_url('transaksi/delete/' . $t['id_transaksi']) ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Hapus data ini?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach ?>
</table>

<?= $this->include('layout/footer') ?>