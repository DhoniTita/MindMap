<?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/set.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <title>Note</title>
</head>

<body>
    <!-- <div class="background">
        <video autoplay muted loop playsinline>
            <source src="./img/bg/main.mp4" />
        </video>
    </div> -->

    <nav class="show">
        <button class="tittle"><i class="bi bi-ubuntu"></i> MindMap</button>
        <ul>
            <li><a href="account"><i class="bi bi-person-fill"></i><span>account</span></a></li>
            <li><a href="./pages/theme.php"><i class="bi bi-palette-fill"></i><span>color pallate</span></a></li>
            <li><a href="grid"><i class="bi bi-grid-3x3"></i><span>grid</span></a></li>
            <li><a href="connection"><i class="bi bi-share"></i><span>connection</span></a></li>
            <li><a href="data-backup"><i class="bi bi-database-fill"></i><span>data & backup</span></a></li>
            <li><a href="settings"><i class="bi bi-gear-fill"></i><span>settings</span></a></li>
        </ul>
    </nav>
    <main>

        <div class="alerto"></div>

        <div class="theme-container">
            <h2>Select default icon</h2>
            <div class="icon_picker">
                <div class="add icon">Add</div>
                <input
                    type="file"
                    id="iconFile"
                    accept=".svg,image/svg+xml"
                    hidden>
            </div>
            <div class="result">
                <div class="folder_exmp"></div>
            </div>
        </div>
    </main>
    <script src="../assets/js/icon.js"></script>
    <script src="../assets/js/theme.js"></script>
</body>

</html>