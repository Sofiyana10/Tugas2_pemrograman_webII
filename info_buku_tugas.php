<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Informasi Buku</h1>

        <?php
        // Data buku 1
        $judul1 = "Pemrograman Web dengan php";
        $pengarang1 = "Budi Raharjo";
        $penerbit1 = "Informatika";
        $tahun_terbit1 = 2023;
        $harga1 = 85000;
        $stok1 = 15;
        $isbn1 = "978-602-1234-56-7";
        $kategori_buku1 = "Programming";
        $bahasa1 = "Indonesia";
        $halaman1 = 450;
        $berat1 = 700;
        $badge1 = "primary";

        // Data buku 2
        $judul2 = "Python untuk Pemula";
        $pengarang2 = "Hadi Zakaria";
        $penerbit2 = "eurekamediaaksara";
        $tahun_terbit2 = 2022;
        $harga2 = 90000;
        $stok2 = 10;
        $isbn2 = "978-602-1514-88-7";
        $kategori_buku2 = "Programming";
        $bahasa2 = "Indonesia";
        $halaman2 = 360;
        $berat2 = 560;
        $badge2 = "primary";

        // Data buku 3
        $judul3 = "Learning SQL";
        $pengarang3 = "Alan Beaulieu";
        $penerbit3 = "O'Reilly Media";
        $tahun_terbit3 = 2020;
        $harga3 = 120000;
        $stok3 = 18;
        $isbn3 = "978-149-2057-61-1";
        $kategori_buku3 = "Database";
        $bahasa3 = "Inggris";
        $halaman3 = 338;
        $berat3 = 530;
        $badge3 = "success";

        // Data buku 4
        $judul4 = "Web Design with HTML, CSS, and JavaScript";
        $pengarang4 = "Jennifer Robbins";
        $penerbit4 = "O'Reilly Media";
        $tahun_terbit4 = 2021;
        $harga4 = 110000;
        $stok4 = 16;
        $isbn4 = "978-149-1918-05-0";
        $kategori_buku4 = "Web Design";
        $bahasa4 = "Inggris";
        $halaman4 = 520;
        $berat4 = 800;
        $badge4 = "warning";
        ?>

        <!-- buku 1 -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?php echo $judul1; ?></h5>
            </div>
            <div class="card-body">
                <span class="badge bg-<?php echo $badge1; ?>">
                    <?php echo $kategori_buku1; ?>
                </span>
                <table class="table table-borderless mt-2">
                    <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang1; ?></td>
                    </tr>

                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit1; ?></td>
                    </tr>

                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit1; ?></td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td>: <?php echo $isbn1; ?></td>
                    </tr>

                    <tr>
                        <th>Bahasa</th>
                        <td>: <?php echo $bahasa1; ?></td>
                    </tr>

                    <tr>
                        <th>Jumlah Halaman</th>
                        <td>: <?php echo $halaman1; ?> halaman</td>
                    </tr>

                    <tr>
                        <th>Berat Buku</th>
                        <td>: <?php echo $berat1; ?> gram</td>
                    </tr>

                    <tr>
                        <th>Harga</th>
                        <td>: Rp <?php echo number_format($harga1,0,',','.'); ?></td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>: <?php echo $stok1; ?> buku</td>
                    </tr>

                </table>
            </div>
        </div>

        <!-- buku 2 -->
        <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?php echo $judul2; ?></h5>
                </div>
                <div class="card-body">
                    <span class="badge bg-<?php echo $badge2; ?>">
                        <?php echo $kategori_buku2; ?>
                    </span>
                    <table class="table table-borderless mt-2">
                        <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang2; ?></td>
                    </tr>

                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit2; ?></td>
                    </tr>

                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit2; ?></td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td>: <?php echo $isbn2; ?></td>
                    </tr>

                    <tr>
                        <th>Bahasa</th>
                        <td>: <?php echo $bahasa2; ?></td>
                    </tr>

                    <tr>
                        <th>Jumlah Halaman</th>
                        <td>: <?php echo $halaman2; ?> halaman</td>
                    </tr>

                    <tr>
                        <th>Berat Buku</th>
                        <td>: <?php echo $berat2; ?> gram</td>
                    </tr>

                    <tr>
                        <th>Harga</th>
                        <td>: Rp <?php echo number_format($harga2,0,',','.'); ?></td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>: <?php echo $stok2; ?> buku</td>
                    </tr>

                </table>
            </div>
        </div>

        <!-- buku 3 -->
        <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><?php echo $judul3; ?></h5>
                </div>
                <div class="card-body">
                    <span class="badge bg-<?php echo $badge3; ?> ">
                        <?php echo $kategori_buku3; ?>
                    </span>
                    <table class="table table-borderless mt-2">
                        <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang3; ?></td>
                    </tr>

                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit3; ?></td>
                    </tr>

                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit3; ?></td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td>: <?php echo $isbn3; ?></td>
                    </tr>

                    <tr>
                        <th>Bahasa</th>
                        <td>: <?php echo $bahasa3; ?></td>
                    </tr>

                    <tr>
                        <th>Jumlah Halaman</th>
                        <td>: <?php echo $halaman3; ?> halaman</td>
                    </tr>

                    <tr>
                        <th>Berat Buku</th>
                        <td>: <?php echo $berat3; ?> gram</td>
                    </tr>

                    <tr>
                        <th>Harga</th>
                        <td>: Rp <?php echo number_format($harga3,0,',','.'); ?></td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>: <?php echo $stok3; ?> buku</td>
                    </tr>

                </table>
            </div>
        </div>

        <!-- buku 4 -->
        <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><?php echo $judul4; ?></h5>
                </div>
                <div class="card-body">
                    <span class="badge bg-<?php echo $badge4; ?>">
                        <?php echo $kategori_buku4; ?>
                    </span>
                    <table class="table table-borderless mt-2">
                        <tr>
                        <th width="200">Pengarang</th>
                        <td>: <?php echo $pengarang4; ?></td>
                    </tr>

                    <tr>
                        <th>Penerbit</th>
                        <td>: <?php echo $penerbit4; ?></td>
                    </tr>

                    <tr>
                        <th>Tahun Terbit</th>
                        <td>: <?php echo $tahun_terbit4; ?></td>
                    </tr>

                    <tr>
                        <th>ISBN</th>
                        <td>: <?php echo $isbn4; ?></td>
                    </tr>

                    <tr>
                        <th>Bahasa</th>
                        <td>: <?php echo $bahasa4; ?></td>
                    </tr>

                    <tr>
                        <th>Jumlah Halaman</th>
                        <td>: <?php echo $halaman4; ?> halaman</td>
                    </tr>

                    <tr>
                        <th>Berat Buku</th>
                        <td>: <?php echo $berat4; ?> gram</td>
                    </tr>

                    <tr>
                        <th>Harga</th>
                        <td>: Rp <?php echo number_format($harga4,0,',','.'); ?></td>
                    </tr>

                    <tr>
                        <th>Stok</th>
                        <td>: <?php echo $stok4; ?> buku</td>
                    </tr>

                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>