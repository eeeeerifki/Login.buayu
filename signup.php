<?php

include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";


/* =========================
   VALIDASI
========================= */

if ($username === "" || $email === "" || $password === "") {
    die("Semua data wajib diisi.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}


/* =========================
   CEK USERNAME
========================= */

$cek_username = mysqli_prepare(
    $koneksi,
    "SELECT id FROM users WHERE username = ?"
);

mysqli_stmt_bind_param(
    $cek_username,
    "s",
    $username
);

mysqli_stmt_execute($cek_username);

$hasil_username = mysqli_stmt_get_result($cek_username);

if (mysqli_num_rows($hasil_username) > 0) {
    die("Username sudah digunakan.");
}


/* =========================
   CEK EMAIL
========================= */

$cek_email = mysqli_prepare(
    $koneksi,
    "SELECT id FROM users WHERE email = ?"
);

mysqli_stmt_bind_param(
    $cek_email,
    "s",
    $email
);

mysqli_stmt_execute($cek_email);

$hasil_email = mysqli_stmt_get_result($cek_email);

if (mysqli_num_rows($hasil_email) > 0) {
    die("Email sudah digunakan.");
}


/* =========================
   PASSWORD
========================= */

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


/* =========================
   SIMPAN KE DATABASE
========================= */

$query = mysqli_prepare(
    $koneksi,
    "INSERT INTO users (username, email, password)
     VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param(
    $query,
    "sss",
    $username,
    $email,
    $password_hash
);


if (mysqli_stmt_execute($query)) {

    /*
     * Akun berhasil dibuat.
     * TIDAK login otomatis.
     * Kembali ke halaman Sign In.
     */

    header("Location: index.php?signup=success");
    exit;

} else {

    die("Pendaftaran gagal: " . mysqli_error($koneksi));

}

?>