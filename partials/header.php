<?php ?>
<!doctype html>
<html lang="ru" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ВелоСтрана — ЛР2.2</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<header class="sticky-top bg-white border-bottom">
  <nav class="navbar navbar-expand-lg container">
    <a class="navbar-brand fw-bold" href="index.php"><span class="text-primary">Вело</span>Страна <span class="text-muted small">учебный</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Главная</a></li>
        <li class="nav-item"><a class="nav-link" href="products.php">Товары</a></li>
        <li class="nav-item"><span class="nav-link disabled">Доставка</span></li>
        <li class="nav-item"><span class="nav-link disabled">Сервис</span></li>
        <li class="nav-item"><span class="nav-link disabled">Контакты</span></li>
      </ul>
      <a href="products.php" class="btn btn-primary btn-sm">Каталог</a>
    </div>
  </nav>
</header>
