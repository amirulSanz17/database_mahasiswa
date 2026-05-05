
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="/data_mahasiswa/assets/css/layout.css">
    <?php if (!empty($page_css)): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($page_css, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
</head>
<body>

<header class="site-header">
    <h1 class="site-title">Sistem Data Mahasiswa</h1>
    <?php include 'navbar.php'; ?>
</header>
<main>
