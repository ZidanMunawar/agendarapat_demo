<?php
include("koneksi.php");
session_start();

// Uncomment untuk proteksi halaman
// if (isset($_SESSION['username']) && $_SESSION['role'] != "Admin") {
//     header("location:../index.php");
// } elseif (!isset($_SESSION['username'])) {
//     header("location:../index.php");
// }

$msg = "";

if (isset($_POST['daftar'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $nama = $_POST['nama'];
    $bidang = $_POST['bidang'];
    $jabatan = $_POST['jabatan'];
    $level = $_POST['level'];

    // Menggunakan prepared statement untuk keamanan
    $stmt = $koneksi->prepare("INSERT INTO user (username, password, nama, bidang, jabatan, level) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $password, $nama, $bidang, $jabatan, $level);

    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success' role='alert'><i class='fas fa-check-circle'></i> Registrasi berhasil! Silakan login.</div>";
        header("refresh:2;url=index.php");
    } else {
        $msg = "<div class='alert alert-danger' role='alert'><i class='fas fa-exclamation-circle'></i> Registrasi gagal! Username mungkin sudah digunakan.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Informasi Agenda Rapat Internal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            padding: 20px;
        }

        .registration-wrapper {
            width: 100%;
            max-width: 550px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeInDown 0.8s ease;
        }

        .header-section h3 {
            color: #ffffff;
            font-weight: 700;
            font-size: 2rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
            margin-bottom: 10px;
        }

        .header-section p {
            color: #f0f0f0;
            font-size: 1.1rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        }

        .registration-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            padding: 40px 35px;
            animation: fadeInUp 0.8s ease;
        }

        .registration-card h4 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            color: #34495e;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .btn-register {
            background: linear-gradient(135deg, #27ae60, #229954);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #229954, #1e8449);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
            color: white;
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-back {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(149, 165, 166, 0.3);
        }

        .btn-back:hover {
            background: linear-gradient(135deg, #7f8c8d, #6c7a7b);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(149, 165, 166, 0.4);
            color: white;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease;
        }

        .row-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 576px) {
            .header-section h3 {
                font-size: 1.5rem;
            }

            .header-section p {
                font-size: 0.95rem;
            }

            .registration-card {
                padding: 30px 25px;
            }

            .registration-card h4 {
                font-size: 1.5rem;
            }

            .row-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="registration-wrapper">
        <div class="header-section">
            <h3>
                <i class="fas fa-calendar-alt"></i>
                Sistem Informasi
            </h3>
            <p>Agenda Rapat Internal</p>
        </div>

        <div class="registration-card">
            <?php echo $msg; ?>
            <h4><i class="fas fa-user-plus"></i> Registrasi</h4>

            <form action="" method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required
                        minlength="3">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required
                        minlength="6">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-building"></i> Bidang</label>
                    <input type="text" name="bidang" class="form-control" placeholder="Masukkan Bidang/Unit Kerja"
                        required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-briefcase"></i> Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Masukkan Jabatan" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user-tag"></i> Level Akses</label>
                    <select class="form-select" name="level" required>
                        <option value="" disabled selected>Pilih Level Akses</option>
                        <option value="Admin">Admin</option>
                        <option value="User">User</option>
                    </select>
                </div>

                <div class="row-buttons">
                    <button type="submit" name="daftar" class="btn btn-register">
                        <i class="fas fa-user-plus"></i> Daftar
                    </button>
                    <a href="index.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
</body>

</html>