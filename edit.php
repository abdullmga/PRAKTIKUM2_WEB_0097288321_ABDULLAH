<?php
session_start();
require 'koneksi/koneksi.php';

$error = '';
$id = $_GET['id'] ?? $_POST['id'] ?? '';

$queryLama = "SELECT * FROM tb_menu WHERE id_menu = :id_menu_lama LIMIT 1";
$commandLama = $koneksi->prepare($queryLama);
$commandLama->execute([":id_menu_lama" => $id]);
$result = $commandLama->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['btn-update'])) {
    $kode_menu = $_POST['kode_menu'];
    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $status_promo = $_POST['status_promo'];

    if (empty($kode_menu) || empty($nama_menu) || empty($kategori) || empty($harga) || empty($status_promo)) {
        $error = "Semua field wajib diisi !";
    } else if ($harga <= 0) {
        $error = "Harga harus lebih dari 0 !";
    } else {
        try {
            $query = "UPDATE tb_menu SET kode_menu = :kode_menu, nama_menu = :nama_menu, kategori = :kategori, harga = :harga, status_promo = :status_promo WHERE id_menu = :id_menu_lama";
            $command = $koneksi->prepare($query);
            $command->execute([
                ":kode_menu" => $kode_menu,
                ":nama_menu" => $nama_menu,
                ":kategori" => $kategori,
                ":harga" => $harga,
                ":status_promo" => $status_promo,
                ":id_menu_lama" => $id
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $error = "Kode '$kode_menu' menu sudah digunakan !";
            } else {
                $error = "Terjadi kesalahan pada " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Menu - Kopi Nusantara</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f7f5f0;
            color: #333333;
            padding: 35px 20px;
        }

        .form-card {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #e0d5c1;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .form-header {
            margin-bottom: 25px;
            border-bottom: 1px solid #efebe9;
            padding-bottom: 15px;
        }

        .form-header h2 {
            color: #4e342e;
            font-size: 22px;
            margin-bottom: 5px;
        }

        .form-header p {
            color: #795548;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #4e342e;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #d7ccc8;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #6d4c41;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-update {
            flex: 2;
            padding: 11px;
            background-color: #1976d2;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-update:hover {
            background-color: #1565c0;
        }

        .btn-back {
            flex: 1;
            padding: 11px;
            background-color: #efebe9;
            color: #5d4037;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-back:hover {
            background-color: #d7ccc8;
        }
    </style>
</head>

<body>

    <div class="form-card">
        <div class="form-header">
            <h2>Perbarui Data Menu</h2>
            <p>Perbarui rincian informasi dan status promo menu terpilih</p>
        </div>

        <?php if ($error) : ?>
            <div class="error-box" role="alert">
                <strong><span><?= $error ?></span></strong>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="hidden" value="">

            <div class="form-group">
                <label>Kode Menu</label>
                <input type="text" name="kode_menu" class="form-control" value="<?= $result['kode_menu'] ?>" required>
            </div>

            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control" value="<?= $result['nama_menu'] ?>" required>
            </div>

            <div class="form-group">
                <label>Kategori Sajian</label>
                <select name="kategori" class="form-control" required>
                    <option value="<?= $result['kategori'] ?>" selected><?= $result['kategori'] ?></option>
                    <option value="Kopi">Kopi</option>
                    <option value="Non-Kopi">Non-Kopi</option>
                    <option value="Makanan Ringan">Makanan Ringan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga Normal (Rupiah)</label>
                <input name="harga" type="number" class="form-control" value="<?= $result['harga'] ?>" min="1000" required>
            </div>

            <div class="form-group">
                <label>Status Program Promo</label>
                <select name="status_promo" class="form-control" required>
                    <option value="<?= $result['status_promo'] ?>" selected><?= $result['status_promo'] ?></option>
                    <option value="Tidak">Tidak Ada Promo</option>
                    <option value="Ya">Promo Aktif (Diskon 10%)</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" name="btn-update" class="btn-update">Perbarui Menu</button>
                <a href="index.php" class="btn-back">Batal</a>
            </div>
        </form>
    </div>

</body>

</html>