<?php

$status = $_SERVER['REDIRECT_STATUS'] ?? 404;
http_response_code((int)$status);

$errors = [
    403 => [
        'title' => '403 - Acces denied',
        'message' => 'Sorry dude, u are not have the access.'
    ],
    404 => [
        'title' => '404 - The page is not available',
        'message' => 'The page you are looking for is not available, or the author still make it.'
    ],
    500 => [
        'title' => '500 - Server in trouble',
        'message' => 'The server and the author is in problem, so Please try again in a little while.'
    ]
];

$currentError = $errors[$status] ?? [
    'title' => "Error $status",
    'message' => 'Terjadi kesalahan saat memproses permintaan kamu.'
];

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($currentError['title']) ?></title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 60px 20px;
            color: #333;
        }

        h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        p {
            color: #666;
            margin-bottom: 24px;
        }

        a {
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <h1><?= htmlspecialchars($currentError['title']) ?></h1>
    <p><?= htmlspecialchars($currentError['message']) ?></p>

    <a href="./">Back to Home</a>
</body>

</html>