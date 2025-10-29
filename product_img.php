<?php
function product_img_src(array $row): string {
  $id = (int)$row['id'];
  $base = __DIR__ . '/assets/products/';
  foreach (['.webp','.jpg','.jpeg','.png','.gif','.svg'] as $ext) {
    $p = $base . $id . $ext;
    if (is_file($p)) return 'assets/products/' . $id . $ext;
  }
  $u = $row['image_url'] ?? '';
  if ($u === '') return 'image.php?src=' . rawurlencode('about:blank') . '&alt=' . rawurlencode($row['name']);
  return 'image.php?src=' . rawurlencode($u) . '&alt=' . rawurlencode($row['name']);
}