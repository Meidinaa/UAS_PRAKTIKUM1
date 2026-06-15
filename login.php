<!DOCTYPE html>
<html lang="id">
<head>
    <form method="post" action="proses.php?action=login">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Gudang</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #0d6efd, #4e73df);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card{
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .login-title{
            text-align: center;
            margin-bottom: 25px;
        }

        .btn-login{
            width: 100%;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-title">
        <h3>Sistem Informasi Gudang Barang</h3>
        <p class="text-muted">Login User</p>
    </div>

    <form method="post" action="proses.php?action=login">

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text"
                   name="username"
                   class="form-control"
                   placeholder="Masukkan Username"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Masukkan Password"
                   required>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input"
                   type="checkbox"
                   id="remember">
            <label class="form-check-label" for="remember">
                Remember Me
            </label>
        </div>

        <div class="d-grid gap-2">
            <input type="submit"
                   class="btn btn-primary"
                   value="LOGIN">

            <input type="reset"
                   class="btn btn-secondary"
                   value="RESET">
        </div>

        <div class="text-center mt-3">
            <a href="#">Lupa Password?</a>
            <br><br>
            <a href="index.php">Kembali ke Beranda</a>
        </div>

    </form>
</div>

</body>
</html>