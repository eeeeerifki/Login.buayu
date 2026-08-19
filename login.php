<?php

session_start();

include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";


/* =========================
   VALIDASI
========================= */

if ($username === "" || $password === "") {
    die("Username dan password wajib diisi.");
}


/* =========================
   CARI USER
========================= */

$query = mysqli_prepare(
    $koneksi,
    "SELECT id, username, email, password
     FROM users
     WHERE username = ?
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $query,
    "s",
    $username
);

mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);


/* =========================
   USER TIDAK DITEMUKAN
========================= */

if (mysqli_num_rows($result) === 0) {
    die("Username atau password salah.");
}


/* =========================
   AMBIL DATA USER
========================= */

$user = mysqli_fetch_assoc($result);


/* =========================
   CEK PASSWORD
========================= */

if (!password_verify($password, $user["password"])) {
    die("Username atau password salah.");
}


/* =========================
   LOGIN BERHASIL
========================= */

$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = $user["username"];
$_SESSION["email"] = $user["email"];


/* =========================
   MASUK KE HALAMAN WELCOME
========================= */

header("Location: welcome.php");
exit;

?>