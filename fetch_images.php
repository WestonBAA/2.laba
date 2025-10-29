<?php
// fetch_images.php — v2 (жёсткий прокси-URL + расширенные таймауты + толерантная проверка)
set_time_limit(0);
$root = __DIR__;
require_once $root . '/db.php';
$dir = $root . '/assets/products';
if (!is_dir($dir)) mkdir($dir,0777,true);

$fallbacks = include $root . '/img_fallbacks.php';

// ЖЁСТКАЯ ССЫЛКА НА ПРОКСИ (если папка называется иначе — поправьте путь один раз):
$proxyBase = 'http://localhost/LR2.2/image.php?src=';

function fetch_via_proxy($proxyBase, $src) {
  $url = $proxyBase . rawurlencode($src);
  if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch,[
      CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>true,
      CURLOPT_TIMEOUT=>60, CURLOPT_CONNECTTIMEOUT=>20,
      CURLOPT_SSL_VERIFYPEER=>false, CURLOPT_SSL_VERIFYHOST=>false,
      CURLOPT_HEADER=>true,
      CURLOPT_HTTPHEADER=>['User-Agent: Mozilla/5.0','Accept: image/avif,image/webp,image/*,*/*;q=0.8']
    ]);
    $resp = curl_exec($ch);
    if ($resp === false) { curl_close($ch); return [null,null]; }
    $hsz = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $headers = substr($resp,0,$hsz); $body = substr($resp,$hsz);
    $ctype = 'image/jpeg';
    foreach (explode("\r\n",$headers) as $h) if (stripos($h,'Content-Type:')===0) { $ctype=trim(substr($h,13)); break; }
    curl_close($ch);
    return [$body,$ctype];
  }
  $ctx = stream_context_create(['http'=>['timeout'=>60,'header'=>"Accept: image/*\r\nUser-Agent: Mozilla/5.0\r\n"]]);
  $body = @file_get_contents($url,false,$ctx);
  $ctype = 'image/jpeg';
  if (isset($http_response_header)) foreach($http_response_header as $h){ if (stripos($h,'Content-Type:')===0) { $ctype=trim(substr($h,13)); break; } }
  return [$body,$ctype];
}

$res = $mysqli->query("SELECT id,name,image_url FROM products ORDER BY id");
echo "<pre>Скачивание изображений в assets/products ...\n";
$ok=0; $fail=0;
while ($row=$res->fetch_assoc()) {
  $id=(int)$row['id']; $name=$row['name'];
  $candidates = [];
  if (!empty($row['image_url'])) $candidates[] = $row['image_url'];
  if (isset($fallbacks[$name])) $candidates = array_merge($candidates, $fallbacks[$name]);
  echo "#{$id} {$name}: ";
  $saved=false;
  foreach ($candidates as $src) {
    [$bytes,$ctype] = fetch_via_proxy($proxyBase,$src);
    if ($bytes && strlen($bytes) > 1024) {
      $ext='.jpg';
      if (stripos($ctype,'webp')!==false) $ext='.webp';
      elseif (stripos($ctype,'png')!==false) $ext='.png';
      elseif (stripos($ctype,'gif')!==false) $ext='.gif';
      file_put_contents($dir . "/{$id}{$ext}", $bytes);
      echo "OK ({$ext})\n"; $ok++; $saved=true; break;
    }
  }
  if (!$saved) { echo "ошибка\n"; $fail++; }
}
echo "\nГотово: {$ok} успешно, {$fail} ошибок.\n</pre>";
