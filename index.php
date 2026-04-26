<?php
// Объявляем переменные для частей сайта
$head = '<head>
    <title>Мой сайт</title>
</head>';

$header = '<header>
    <h1>Привет, мир!</h1>
</header>';

$content = '<div>
    <p>Это мой первый сайт на PHP!</p>
</div>';

$footer = '<footer>
    <p>&copy; 2024 Мой сайт</p>
</footer>';
?>

<!DOCTYPE html>
<html>
<?php echo $head; ?>
<body>
<?php echo $header; ?>
<?php echo $content; ?>
<?php echo $footer; ?>
</body>
</html>