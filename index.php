<?php require_once __DIR__ . '/db.php'; require_once __DIR__ . '/product_img.php'; include __DIR__ . '/partials/header.php'; ?>
<section class="hero py-5">
  <div class="container py-4">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h1 class="display-5">Магазин для велоспорта<br><span class="text-primary">ВелоСтрана</span></h1>
        <p class="lead text-muted">Главная страница по мотивам volgograd.velostrana.ru: поиск по товарам, типам и брендам. Учебный проект.</p>
        <form action="products.php" method="get" class="row g-2">
          <div class="col-12 col-md-7"><input class="form-control form-control-lg" name="q" placeholder="Найти велосипед…"></div>
          <div class="col-6 col-md-3">
            <select class="form-select form-select-lg" name="type">
              <option value="">Тип</option>
              <?php $res=$mysqli->query("SELECT id,name FROM types ORDER BY name"); while($r=$res->fetch_assoc()): ?>
                <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-6 col-md-2 d-grid"><button class="btn btn-primary btn-lg">Искать</button></div>
        </form>
      </div>
      <div class="col-lg-6">
        <div class="rounded shadow-sm" style="aspect-ratio:16/9;">
          <img src="assets/img/banner.svg" class="img-fluid w-100 h-100" style="object-fit:contain" alt="Баннер">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container my-5">
  <h2 class="h4 mb-3">Категории</h2>
  <div class="row g-3">
    <div class="col-md-4"><a class="text-decoration-none" href="products.php?type=1">
      <div class="category-card">
        <div class="category-thumb"><img src="assets/img/cat_mtb.svg" class="w-100" alt="Горные"></div>
        <div class="p-3"><div class="fw-semibold">Горные велосипеды</div><div class="text-muted small">Трейлы и парки.</div></div>
      </div></a>
    </div>
    <div class="col-md-4"><a class="text-decoration-none" href="products.php?type=2">
      <div class="category-card">
        <div class="category-thumb"><img src="assets/img/cat_city.svg" class="w-100" alt="Городские"></div>
        <div class="p-3"><div class="fw-semibold">Городские велосипеды</div><div class="text-muted small">Поездки и фитнес.</div></div>
      </div></a>
    </div>
    <div class="col-md-4"><a class="text-decoration-none" href="products.php?type=3">
      <div class="category-card">
        <div class="category-thumb"><img src="assets/img/cat_gravel.svg" class="w-100" alt="Гравийные"></div>
        <div class="p-3"><div class="fw-semibold">Гравийные велосипеды</div><div class="text-muted small">Смешанное покрытие.</div></div>
      </div></a>
    </div>
  </div>
</section>

<section class="container my-5">
  <h2 class="h4 mb-3">Новинки каталога</h2>
  <div class="row g-4">
    <?php
      $res = $mysqli->query("SELECT p.*, b.name AS brand, t.name AS type FROM products p JOIN brands b ON b.id=p.brand_id JOIN types t ON t.id=p.type_id ORDER BY p.id DESC LIMIT 8");
      $fallbacks = include __DIR__ . '/img_fallbacks.php';
      while($p=$res->fetch_assoc()): $alts = $fallbacks[$p['name']] ?? []; $alts_json = htmlspecialchars(json_encode($alts), ENT_QUOTES); ?>
      <div class="col-sm-6 col-lg-3">
        <div class="product-card card h-100 shadow-sm">
          <div class="thumb">
            <img loading="lazy" alt="<?= htmlspecialchars($p['name']) ?>"
                 src="<?= product_img_src($p) ?>" data-alts='<?= $alts_json ?>'>
          </div>
          <div class="card-body">
            <div class="text-muted small mb-1"><?= htmlspecialchars($p['brand']) ?> • <?= htmlspecialchars($p['type']) ?></div>
            <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
            <div class="mt-2 h5 mb-0"><?= number_format($p['price'],0,',',' ') ?> ₽</div>
          </div>
          <div class="card-footer bg-white border-0 pt-0">
            <a href="products.php?q=<?= urlencode($p['name']) ?>" class="btn btn-primary w-100">Подробнее</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
