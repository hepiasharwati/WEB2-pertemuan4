<?php
include "koneksi.php";

$id = $_GET['id'];

// ambil data penjualan
$q = mysqli_query($koneksi, "
    SELECT p.*, pl.nama_pelanggan 
    FROM tb_penjualan p 
    JOIN tb_pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
    WHERE p.id_penjualan = '$id'
");
$data = mysqli_fetch_array($q);

// ambil detail produk
$detail = mysqli_query($koneksi, "
    SELECT dp.*, pr.nama_produk, pr.harga_produk 
    FROM tb_detailpenjualan dp
    JOIN tb_produk pr ON dp.id_produk = pr.id_produk
    WHERE dp.id_penjualan = '$id'
");
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Detail Penjualan</li>
    </ol>

    <a href="?page=penjualan" class="btn btn-warning mb-3">Kembali</a>

    <table class="table table-bordered">
        <tr>
            <td width="200">Nama Pelanggan</td>
            <td width="1">:</td>
            <td><?php echo $data['nama_pelanggan']; ?></td>
        </tr>

        <?php
        $total = 0;
        while ($d = mysqli_fetch_array($detail)) {
            $total += $d['sub_total'];
        ?>
            <tr>
                <td><?php echo $d['nama_produk']; ?></td>
                <td>:</td>
                <td>
                    Harga Satuan <?php echo number_format($d['harga_produk']); ?><br>
                    Jumlah <?php echo $d['jumlah_produk']; ?><br>
                    Sub Total <?php echo number_format($d['sub_total']); ?>
                </td>
            </tr>
        <?php } ?>

        <tr>
            <td><strong>Total</strong></td>
            <td>:</td>
            <td><strong><?php echo number_format($total); ?></strong></td>
        </tr>
    </table>
</div>
