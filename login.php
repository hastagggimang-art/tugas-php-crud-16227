<?php
// mulai atau lanjutkan session
session_start();

include "koneksi.php";

// jika sudah login, langsung ke halaman admin
if (isset($_SESSION['username'])) {
    header("location:admin.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    // validasi sisi server
    if ($userInput === "") {
        $pesan = "Username tidak boleh kosong!";
    } elseif ($passInput === "") {
        $pesan = "Password tidak boleh kosong!";
    } else {
        $username = $userInput;
        $password = md5($passInput); // sama dengan enkripsi di database

        // prepared statement
        $stmt = $conn->prepare("SELECT * FROM user WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $hasil = $stmt->get_result();
        $row = $hasil->fetch_array(MYSQLI_ASSOC);

        if (!empty($row)) {
            // berhasil: simpan username ke session
            $_SESSION['username'] = $row['username'];
            header("location:admin.php");
        } else {
            // gagal: tetap di halaman login
            header("location:login.php");
        }
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
  </head>
  <body class="bg-danger-subtle">
    <div class="container mt-5 pt-5">
      <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">
          <div class="card border-0 shadow rounded-5">
            <div class="card-body">
              <div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p>My Daily Journal</p>
                <hr />
              </div>
              <?php if ($pesan !== "") { echo "<p class='text-center text-danger'>$pesan</p>"; } ?>
              <form action="" method="post" id="loginForm">
                <input type="text" name="user" id="user"
                  class="form-control my-4 py-2 rounded-4" placeholder="Username" />

                <input type="password" name="pass" id="pass"
                  class="form-control my-4 py-2 rounded-4" placeholder="Password" />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      // validasi sisi client
      document.getElementById("loginForm").addEventListener("submit", function (event) {
        const user = document.getElementById("user").value.trim();
        const pass = document.getElementById("pass").value.trim();

        if (user === "") {
          alert("Username tidak boleh kosong!");
          event.preventDefault();
          return;
        }

        if (pass === "") {
          alert("Password tidak boleh kosong!");
          event.preventDefault();
        }
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
