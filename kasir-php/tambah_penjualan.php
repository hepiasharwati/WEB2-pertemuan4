<?php 
include "koneksi.php";

if (isset($_POST['id_pelanggan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $produk = isset($_POST['produk']) ? $_POST['produk'] : [];  // mencegah undefined array key
    $total = 0;
    $tanggal = date('Y-m-d'); // format tanggal yang benar

    // insert data penjualan
    $insertPenjualan = mysqli_query($koneksi, "INSERT INTO tb_penjualan (tanggal_penjualan, id_pelanggan) VALUES ('$tanggal', '$id_pelanggan')");

    // ambil id terakhir
    $id_penjualan = mysqli_insert_id($koneksi);

    // loop setiap produk
    foreach ($produk as $key => $value) {
        if ($value > 0) {
            $pr = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk=$key"));
            if ($pr) {
                $stok = $pr['stok_produk'];
                $harga = $pr['harga_produk'];
                $nama_produk = $pr['nama_produk'];

                // validasi stok tidak boleh kurang dari 0
                if ($value > $stok) {
                    echo "<script>alert('Stok $nama_produk tidak mencukupi! Stok tersedia: $stok');location.href='?page=tambah_penjualan';</script>";
                    exit();
                }

                $sub = $value * $harga;
                $total += $sub;

                // insert detail penjualan
                mysqli_query($koneksi, "INSERT INTO tb_detailpenjualan (id_penjualan, id_produk, jumlah_produk, sub_total)
                    VALUES ('$id_penjualan', '$key', '$value', '$sub')");

                // update stok produk
                mysqli_query($koneksi, "UPDATE tb_produk SET stok_produk = stok_produk - $value WHERE id_produk = $key");
            }
        }
    }

    // update total harga di tabel penjualan
    mysqli_query($koneksi, "UPDATE tb_penjualan SET total_harga = '$total' WHERE id_penjualan = '$id_penjualan'");

    echo "<script>alert('Data penjualan berhasil disimpan');location.href='?page=penjualan';</script>";
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Penjualan</li>
    </ol>
    <a href="?page=penjualan" class="btn btn-warning mb-3">Kembali</a>

    <form method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td>
                    <select class="form-control form-select" name="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php 
                        $plg = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan");
                        while ($pel = mysqli_fetch_array($plg)) { ?>
                            <option value="<?php echo $pel['id_pelanggan']; ?>">
                                <?php echo $pel['nama_pelanggan']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>

            <?php 
            $prod = mysqli_query($koneksi, "SELECT * FROM tb_produk");
            while ($produk = mysqli_fetch_array($prod)) { ?>
                <tr>
                    <td>
                        <?php echo $produk['nama_produk']; ?><br>
                        <small>(Stok: <?php echo $produk['stok_produk']; ?> | Harga: Rp<?php echo number_format($produk['harga_produk']); ?>)</small>
                    </td>
                    <td>:</td>
                    <td>
                        <input 
                            class="form-control" 
                            type="number" 
                            min="0" 
                            max="<?php echo $produk['stok_produk']; ?>" 
                            value="0" 
                            name="produk[<?php echo $produk['id_produk']; ?>]"
                        >
                    </td>
                </tr>
            <?php } ?>

            <tr>
                <td colspan="3" class="text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Batal</button>
                </td>
            </tr>
        </table>
    </form>
</div>
