<?php 
include "koneksi.php";

$id = $_GET['id'];

// ambil data penjualan utama
$q = mysqli_query($koneksi, "SELECT * FROM tb_penjualan WHERE id_penjualan='$id'");
$data = mysqli_fetch_array($q);

// ambil detail penjualan
$detail = mysqli_query($koneksi, "
    SELECT dp.*, p.nama_produk, p.stok_produk, p.harga_produk 
    FROM tb_detailpenjualan dp 
    JOIN tb_produk p ON dp.id_produk = p.id_produk 
    WHERE dp.id_penjualan='$id'
");

if (isset($_POST['id_pelanggan'])) {
    $id_pelanggan = $_POST['id_pelanggan'];
    $produk = isset($_POST['produk']) ? $_POST['produk'] : [];
    $total = 0;
    $tanggal = date('Y-m-d');

    $valid = true;

    // Kembalikan stok lama dulu
    $restore = mysqli_query($koneksi, "
        SELECT * FROM tb_detailpenjualan WHERE id_penjualan='$id'
    ");
    while ($r = mysqli_fetch_assoc($restore)) {
        mysqli_query($koneksi, "
            UPDATE tb_produk 
            SET stok_produk = stok_produk + {$r['jumlah_produk']} 
            WHERE id_produk = {$r['id_produk']}
        ");
    }

    // Hapus detail lama untuk diganti baru
    mysqli_query($koneksi, "DELETE FROM tb_detailpenjualan WHERE id_penjualan='$id'");

    // Loop produk baru
    foreach ($produk as $key => $value) {
        if ($value > 0) {
            $pr = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk=$key"));
            if ($pr) {
                $stok = $pr['stok_produk'];
                $harga = $pr['harga_produk'];
                $nama_produk = $pr['nama_produk'];

                if ($value > $stok) {
                    echo "<script>alert('Stok $nama_produk tidak mencukupi! Stok tersedia: $stok');location.href='?page=ubah_penjualan&id=$id';</script>";
                    $valid = false;
                    break;
                }

                $sub = $value * $harga;
                $total += $sub;

                mysqli_query($koneksi, "INSERT INTO tb_detailpenjualan (id_penjualan, id_produk, jumlah_produk, sub_total)
                    VALUES ('$id', '$key', '$value', '$sub')");

                mysqli_query($koneksi, "UPDATE tb_produk SET stok_produk = stok_produk - $value WHERE id_produk = $key");
            }
        }
    }

    if ($valid) {
        mysqli_query($koneksi, "UPDATE tb_penjualan 
            SET id_pelanggan='$id_pelanggan', total_harga='$total', tanggal_penjualan='$tanggal' 
            WHERE id_penjualan='$id'");

        echo "<script>alert('Data penjualan berhasil diubah');location.href='?page=penjualan';</script>";
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Penjualan</li>
    </ol>
    <a href="?page=penjualan" class="btn btn-warning mb-3">Kembali</a>

    <form method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td>
                    <select class="form-control form-select" name="id_pelanggan" required>
                        <?php 
                        $plg = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan");
                        while ($pel = mysqli_fetch_array($plg)) { 
                            $selected = ($pel['id_pelanggan'] == $data['id_pelanggan']) ? 'selected' : '';
                            echo "<option value='{$pel['id_pelanggan']}' $selected>{$pel['nama_pelanggan']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <?php 
            // ambil semua produk
            $prod = mysqli_query($koneksi, "SELECT * FROM tb_produk");
            while ($produk = mysqli_fetch_array($prod)) { 
                // cari jumlah sebelumnya
                $det = mysqli_fetch_assoc(mysqli_query($koneksi, "
                    SELECT jumlah_produk FROM tb_detailpenjualan 
                    WHERE id_penjualan='$id' AND id_produk='{$produk['id_produk']}'
                "));
                $jumlah_lama = $det ? $det['jumlah_produk'] : 0;
            ?>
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
                            max="<?php echo $produk['stok_produk'] + $jumlah_lama; ?>" 
                            value="<?php echo $jumlah_lama; ?>" 
                            name="produk[<?php echo $produk['id_produk']; ?>]"
                        >
                    </td>
                </tr>
            <?php } ?>

            <tr>
                <td colspan="3" class="text-end">
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    <a href="?page=penjualan" class="btn btn-secondary">Batal</a>
                </td>
            </tr>
        </table>
    </form>
</div>
