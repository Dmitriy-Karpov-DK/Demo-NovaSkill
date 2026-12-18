<?php
if (!isset($message)) {
    $message = 'Error';
}

if (!isset($code)) {
    $code = 500;
}

http_response_code($code);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $message . ' ' . $code; ?></title>
    <style>
        h1, p {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1><?php echo $message . ' ' . $code; ?></h1>
    <hr/>
    <p>&copy; <?php echo date('Y'); ?> All rights reserved</p>
</body>
</html>