<?php
// Memastikan halaman hanya menerima data dari form dengan metode POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Mengambil dan membersihkan data yang dikirim dari form.
$nama  = isset($_POST["nama"]) && is_string($_POST["nama"]) ? trim($_POST["nama"]) : "";
$email = isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "";
$pesan = isset($_POST["pesan"]) && is_string($_POST["pesan"]) ? trim($_POST["pesan"]) : "";

$errors = array();

// Memeriksa apakah setiap kolom sudah diisi.
if ($nama === "") {
    $errors[] = "Kolom nama belum diisi.";
} elseif (strlen($nama) > 80) {
    $errors[] = "Nama maksimal 80 karakter.";
}

if ($email === "") {
    $errors[] = "Kolom email belum diisi.";
} elseif (strlen($email) > 120) {
    $errors[] = "Email maksimal 120 karakter.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if ($pesan === "") {
    $errors[] = "Kolom pesan belum diisi.";
} elseif (strlen($pesan) > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

// Mengamankan teks sebelum ditampilkan ke halaman.
function aman($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

if (!empty($errors)) {
    http_response_code(422);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="result-card">
            <?php if (!empty($errors)) : ?>
                <div class="message error">
                    <h1>Data Tidak Valid</h1>
                    <p>Mohon periksa kembali data yang kamu masukkan:</p>
                    <ul>
                        <?php foreach ($errors as $error) : ?>
                            <li><?php echo aman($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a class="back-link" href="index.html">Kembali ke Formulir</a>
            <?php else : ?>
                <div class="message success">
                    <h1>Terima Kasih!</h1>
                    <p>Pesan kamu berhasil dikirim.</p>
                </div>

                <div class="submitted-data">
                    <h2>Data yang Dikirim</h2>
                    <p><strong>Nama:</strong> <?php echo aman($nama); ?></p>
                    <p><strong>Email:</strong> <?php echo aman($email); ?></p>
                    <p><strong>Pesan:</strong><br><?php echo nl2br(aman($pesan)); ?></p>
                </div>
                <a class="back-link" href="index.html">Kembali ke Formulir</a>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
