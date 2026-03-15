<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Diskon - Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Sistem Perhitungan Diskon Bertingkat</h1>

        <?php
        // Data Pembeli
        $nama_pembeli = "Ariana devina";
        $judul_buku = "0 MDPL";
        $harga_satuan = 105000;
        $jumlah_beli = 4;
        $is_member = true; // true atau false

        // Hitung subtotal
        $subtotal = $harga_satuan * $jumlah_beli;

        // Tentukan persentase diskon berdasarkan jumlah buku
        if ($jumlah_beli <= 2) {
            $persentase_diskon = 0;
        } elseif ($jumlah_beli <= 5) {
            $persentase_diskon = 10;
        } elseif ($jumlah_beli <= 10) {
            $persentase_diskon = 15;
        } else {
            $persentase_diskon = 20;
        }

        // Hitung diskon
        $diskon = $subtotal * ($persentase_diskon / 100);

        // Total setelah diskon pertama
        $total_setelah_diskon1 = $subtotal - $diskon;

        // Hitung diskon member jika member
        $diskon_member = 0;
        if ($is_member) {
            $diskon_member = $total_setelah_diskon1 * 0.05;
        }

        // Total setelah semua diskon
        $total_setelah_diskon = $total_setelah_diskon1 - $diskon_member;

        // Hitung ppn
        $ppn = $total_setelah_diskon1 * 0.11;

        // Total akhir
        $total_akhir = $total_setelah_diskon + $ppn;

        // Total penghematan
        $total_hemat = $diskon + $diskon_member;
        ?>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detail Pembelian</h5>
            </div>

            <div class="card-body">
                <table class="table table-borderless mt-2">
                    <tr>
                        <th>Nama Pembeli</th>
                        <td>: <?php echo $nama_pembeli; ?></td>
                    </tr>
                    <tr>
                        <th>Judul Buku</th>
                        <td>: <?php echo $judul_buku; ?></td>
                    </tr>
                    <tr>
                        <th>Harga Satuan</th>
                        <td>: Rp <?php echo number_format($harga_satuan, 0, ",", "."); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah Buku</th>
                        <td>: <?php echo $jumlah_beli; ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>:
                            <?php
                            if ($is_member) {
                                echo '<span class="badge bg-success">Member</span>';
                            } else {
                                echo '<span class="badge bg-secondary">Non Member</span>';
                            }
                            ?>
                        </td>
                    </tr>
                </table>
                <h5 class="mt-4">Perhitungan</h5>
                <table class="table table-borderless mt-2">
                    <tr>
                        <th>Subtotal</th>
                        <td>:
                            Rp <?php echo number_format($subtotal, 0, ",", "."); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Diskon (<?php echo $persentase_diskon; ?>%)</th>
                        <td>:
                            - Rp <?php echo number_format($diskon, 0, ",", "."); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Total Setelah Diskon</th>
                        <td>:
                            Rp <?php echo number_format($total_setelah_diskon, 0, ",", "."); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>PPN 11%</th>
                        <td>:
                            Rp <?php echo number_format($ppn, 0, ",", "."); ?>
                        </td>
                    </tr>
                    <tr class="table-success">
                        <th>Total Akhir</th>
                        <td>:
                            <strong>
                                Rp <?php echo number_format($total_akhir, 0, ",", "."); ?>
                            </strong>
                        </td>
                    </tr>
                    <tr class="table-warning">
                        <th>Total Penghematan</th>
                        <td>:
                            <strong>
                                Rp <?php echo number_format($total_hemat, 0, ",", "."); ?>
                            </strong>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>