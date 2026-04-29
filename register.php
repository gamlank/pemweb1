<?php
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #213C51;
        }
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
    </style>
</head>
<body>
<div class="container register-container">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Buat Akun Baru</h3>
                
                <form method="POST" action="login.php">
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Nama Lengkap</label>
                        <input name="nama" type="text" class="form-control" id="fullName" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="emailRegister" class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" id="emailRegister" placeholder="example@gmail.com" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="passwordRegister" class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" id="passwordRegister" placeholder="Buat password" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                        <input name="confirm_password" type="password" class="form-control" id="confirmPassword" placeholder="Ulangi password" required>
                    </div>

					<div class="mb-3">
                        <label for="birthDate" class="form-label">Tanggal Lahir</label>
                        <input name="nama" type="date" class="form-control" id="birthDate" required>
                    </div>
					
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Status Perkawinan</button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="#">Sudah Kawin</a>
                            <a class="dropdown-item" href="#">Belum Kawin</a>
                        </div>
                    </div><br>
                    <label for="gender" class="form-label">Jenis Kelamin</label>
					<div class="form-check">
							<input class="form-check-input" type="radio" name="gender" id="gender1" checked>
							<label class="form-check-label" for="gender2">Laki-Laki</label>
					</div>
					<div class="form-check">
							<input class="form-check-input" type="radio" name="gender" id="gender2">
							<label class="form-check-label" for="gender2">Perempuan</label>
					</div><br>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-dark">Daftar Sekarang</button><br>
                        <small style="font-size: 12px; text-align: center;">
                        Sudah memiliki akun? <a href="login.php">Login di sini</a></small>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>