<?php
// Judul halaman dikirim dari controller, fallback aman
$pageTitle = $pageTitle ?? 'Dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($pageTitle) ?> | Wishy Washy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="background:#f6f9fc">

<!-- HEADER VIEW -->
 
<div
    class="d-flex align-items-center justify-content-between px-4 app-header no-print"
    style="
        position: fixed;
        top: 0;
        left: 240px;
        right: 0;
        height: 81px;
        background: #f6f9fc;
        border-bottom: 1px solid #e5e7eb;
        z-index: 1030;
    "
>  

    <!-- LEFT : PAGE TITLE -->
    <div class="d-flex align-items-center gap-2 app-header no-print">
    
    <i class="bi bi-grid fs-5 text-secondary"></i>

    <h3 class="fw-semibold mb-0">
        <?= esc($pageTitle ?? '') ?>
    </h3>
</div>



    <!-- RIGHT : DATE -->
     
    <div class="d-flex align-items-center gap-2 text-secondary app-header no-print">

        <span id="headerDate"></span>
    </div>
</div>

<script>
function updateHeaderDate() {
    const now = new Date();
    const options = {
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    };

    document.getElementById('headerDate').innerText =
        now.toLocaleDateString('en-EN', options);
}

updateHeaderDate();
</script>
