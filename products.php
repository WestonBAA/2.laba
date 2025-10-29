<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/product_img.php';
$fallbacks = include __DIR__ . '/img_fallbacks.php';

$q = trim($_GET['q'] ?? '');
$type = (int)($_GET['type'] ?? 0);
$brand = (int)($_GET['brand'] ?? 0);

$where = [];
if ($q !== '') {
  $qq = '%' . $mysqli->real_escape_string($q) . '%';
  $where[] = "(p.name LIKE '$qq' OR b.name LIKE '$qq' OR p.description LIKE '$qq')";
}
if ($type > 0) $where[] = "p.type_id = $type";
if ($brand > 0) $where[] = "p.brand_id = $brand";

$sql = "SELECT p.*, b.name AS brand_name, t.name AS type_name
        FROM products p JOIN brands b ON b.id=p.brand_id JOIN types t ON t.id=p.type_id";
if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY p.name";
$res = $mysqli->query($sql);
$types = $mysqli->query("SELECT id, name FROM types ORDER BY name");
$brands = $mysqli->query("SELECT id, name FROM brands ORDER BY name");

include __DIR__ . '/partials/header.php';
?>
<main class="container my-4">
  <h1 class="h3">Каталог</h1>
  <form class="row g-2 align-items-end mb-3" method="get">
    <div class="col-12 col-md-5">
      <label class="form-label small text-muted">Поиск</label>
      <input class="form-control" type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Название модели, бренд, описание…">
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label small text-muted">Тип</label>
      <select class="form-select" name="type">
        <option value="">Все типы</option>
        <?php while($t=$types->fetch_assoc()): ?>
          <option value="<?= (int)$t['id'] ?>" <?= $type==(int)$t['id']?'selected':'' ?>><?= htmlspecialchars($t['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label small text-muted">Бренд</label>
      <select class="form-select" name="brand">
        <option value="">Все бренды</option>
        <?php while($b=$brands->fetch_assoc()): ?>
          <option value="<?= (int)$b['id'] ?>" <?= $brand==(int)$b['id']?'selected':'' ?>><?= htmlspecialchars($b['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-12 col-md-1 d-grid"><button class="btn btn-primary">Найти</button></div>
  </form>

  <div class="d-flex align-items-center gap-2 mb-2">
    <span class="text-muted small">Вид:</span>
    <div class="btn-group btn-group-sm" role="group">
      <button type="button" class="btn btn-outline-secondary active" data-view="table">Таблица</button>
      <button type="button" class="btn btn-outline-secondary" data-view="cards">Карточки</button>
    </div>
    <span class="ms-auto small text-muted"><?= $res->num_rows ?> поз.</span>
  </div>

  <div data-view-panel="table">
    <div class="table-responsive rounded border bg-white">
      <table class="table align-middle mb-0">
        <thead class="table-light">
          <tr><th style="width:120px">Фото</th><th>Модель</th><th style="width:140px">Бренд</th><th style="width:160px">Тип</th><th>Описание</th><th style="width:130px" class="text-end">Цена</th></tr>
        </thead>
        <tbody>
          <?php while($p=$res->fetch_assoc()): $alts=$fallbacks[$p['name']]??[]; $alts_json=htmlspecialchars(json_encode($alts),ENT_QUOTES); ?>
          <tr>
            <td><img loading="lazy" class="rounded" style="width:112px;height:64px;object-fit:contain"
                 alt="<?= htmlspecialchars($p['name']) ?>" src="<?= product_img_src($p) ?>" data-alts='<?= $alts_json ?>'></td>
            <td><a href="?q=<?= urlencode($p['name']) ?>" class="fw-semibold text-decoration-none"><?= htmlspecialchars($p['name']) ?></a></td>
            <td><?= htmlspecialchars($p['brand_name']) ?></td>
            <td><?= htmlspecialchars($p['type_name']) ?></td>
            <td class="text-muted"><?= htmlspecialchars($p['description']) ?></td>
            <td class="text-end fw-semibold"><?= number_format($p['price'],0,',',' ') ?> ₽</td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php $res2=$mysqli->query($sql); ?>
  <div class="row g-3 mt-2 d-none" data-view-panel="cards">
    <?php while($p=$res2->fetch_assoc()): $alts=$fallbacks[$p['name']]??[]; $alts_json=htmlspecialchars(json_encode($alts),ENT_QUOTES); ?>
      <div class="col-sm-6 col-lg-3">
        <div class="product-card card h-100">
          <div class="thumb">
            <img loading="lazy" alt="<?= htmlspecialchars($p['name']) ?>" src="<?= product_img_src($p) ?>" data-alts='<?= $alts_json ?>'>
          </div>
          <div class="card-body">
            <div class="text-muted small mb-1"><?= htmlspecialchars($p['brand_name']) ?> • <?= htmlspecialchars($p['type_name']) ?></div>
            <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
            <div class="mt-2 h5 mb-0"><?= number_format($p['price'],0,',',' ') ?> ₽</div>
          </div>
          <div class="card-footer bg-white border-0 pt-0">
            <a class="btn btn-primary w-100" href="?q=<?= urlencode($p['name']) ?>">Подробнее</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
