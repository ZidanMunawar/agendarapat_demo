<?php
session_start();
include("koneksi.php");
$msg = "";

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $password = md5($password);
  $level = $_POST['level'];

  $sql = "SELECT * FROM user WHERE username=? AND password=? AND level=?";
  $stmt = $koneksi->prepare($sql);
  $stmt->bind_param("sss", $username, $password, $level);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();

  if ($row) {
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['level'];
    $_SESSION['nama'] = $row['nama'];
    $_SESSION['jabat'] = $row['jabatan'];
  }

  if ($result->num_rows == 1 && $_SESSION['role'] == "Admin") {
    header("location:admin");
  } elseif ($result->num_rows == 1 && $_SESSION['role'] == "User") {
    header("location:user");
  } else {
    echo "<h6 class='alert alert-danger' role='alert'> Username atau Password Anda Salah!</h6>";
  }
}

if (isset($_SESSION['username']) && $_SESSION['role'] == "Admin") {
  header("location:admin");
} elseif (isset($_SESSION['username']) && $_SESSION['role'] == "User") {
  header("location:user");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Halaman Login - Sistem Informasi Agenda Rapat Internal</title>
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

    .login-wrapper {
      width: 100%;
      max-width: 450px;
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

    .login-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      padding: 40px 35px;
      animation: fadeInUp 0.8s ease;
    }

    .login-card h4 {
      color: #2c3e50;
      font-weight: 700;
      margin-bottom: 25px;
      text-align: center;
      font-size: 1.8rem;
    }

    .form-group {
      margin-bottom: 20px;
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
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }

    .input-group {
      position: relative;
    }

    .input-group i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #7f8c8d;
    }

    .btn-login {
      background: linear-gradient(135deg, #3498db, #2980b9);
      border: none;
      border-radius: 10px;
      padding: 14px;
      font-size: 1.1rem;
      font-weight: 600;
      color: white;
      width: 100%;
      margin-top: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }

    .btn-login:hover {
      background: linear-gradient(135deg, #2980b9, #21618c);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }

    .btn-login:active {
      transform: translateY(0);
    }

    .alert {
      border-radius: 10px;
      margin-bottom: 20px;
      animation: shake 0.5s ease;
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

    @keyframes shake {

      0%,
      100% {
        transform: translateX(0);
      }

      25% {
        transform: translateX(-10px);
      }

      75% {
        transform: translateX(10px);
      }
    }

    @media (max-width: 576px) {
      .header-section h3 {
        font-size: 1.5rem;
      }

      .header-section p {
        font-size: 0.95rem;
      }

      .login-card {
        padding: 30px 25px;
      }

      .login-card h4 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <div class="login-wrapper">
    <div class="header-section">
      <h3>
        <i class="fas fa-calendar-alt"></i>
        Sistem Informasi
      </h3>
      <p>Agenda Rapat Internal</p>
    </div>

    <div class="login-card">
      <?php echo $msg; ?>
      <h4><i class="fas fa-user-circle"></i> Login</h4>

      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
        <div class="form-group">
          <label><i class="fas fa-user"></i> Username</label>
          <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-lock"></i> Password</label>
          <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
        </div>

        <div class="form-group">
          <label><i class="fas fa-user-tag"></i> Level</label>
          <select class="form-select" name="level" required>
            <option value="" disabled selected>Pilih Level Akses</option>
            <option value="Admin">Admin</option>
            <option value="User">User</option>
          </select>
        </div>

        <button type="submit" name="login" class="btn btn-login">
          <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
    crossorigin="anonymous"></script>
</body>

</html>