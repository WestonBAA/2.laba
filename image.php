<?php
$src = isset($_GET['src']) ? trim($_GET['src']) : '';
if ($src === '') {
  header('Content-Type: image/svg+xml; charset=utf-8');
  echo '<svg xmlns="http://www.w3.org/2000/svg" width="960" height="640" viewBox="0 0 960 640"><rect fill="#eef2f7" width="960" height="640"/><text x="50%" y="50%" font-family="system-ui" font-size="24" fill="#7b8794" text-anchor="middle">Фото недоступно</text></svg>';
  exit;
}
$cacheDir = __DIR__ . '/cache/images';
if (!is_dir($cacheDir)) { @mkdir($cacheDir, 0777, true); }
$hash = sha1($src);
$cachePath = $cacheDir . '/' . $hash . '.img';
if (is_file($cachePath)) {
  $mime = mime_content_type($cachePath) ?: 'image/jpeg';
  header('Content-Type: '.$mime);
  header('Cache-Control: public, max-age=864000');
  readfile($cachePath); exit;
}
function dl($url, $headers=[]) {
  if (function_exists('curl_init')) {
    $ch = curl_init($url);
    $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124 Safari/537.36';
    $defaultHeaders = ['User-Agent: '.$ua,'Accept: image/avif,image/webp,image/*,*/*;q=0.8'];
    $headers = array_merge($defaultHeaders, $headers);
    curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_TIMEOUT=>15,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_HTTPHEADER=>$headers,CURLOPT_SSL_VERIFYHOST=>0,CURLOPT_SSL_VERIFYPEER=>0]);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $ctype = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch); return [$code,$ctype,$data];
  } else {
    $opts = ['http'=>['method'=>'GET','timeout'=>15,'header'=>"Accept: image/*\r\n"]];
    if ($headers) $opts['http']['header'] .= implode("\r\n", $headers)."\r\n";
    $ctx = stream_context_create($opts);
    $data = @file_get_contents($url,false,$ctx);
    $code = 200; $ctype = 'image/jpeg';
    if (isset($http_response_header)) {
      foreach ($http_response_header as $h) {
        if (preg_match('~HTTP/\d\.\d\s+(\d{3})~',$h,$m)) $code=(int)$m[1];
        if (stripos($h,'Content-Type:')===0) $ctype=trim(substr($h,13));
      }
    }
    return [$code,$ctype,$data];
  }
}
$tries = [[], ['Referer: https://volgograd.velostrana.ru/'], ['Referer: '.(parse_url($src,PHP_URL_SCHEME).'://'.parse_url($src,PHP_URL_HOST).'/')]];
foreach ($tries as $h) {
  [$code,$ctype,$data] = dl($src,$h);
  if ($code===200 && $data) {
    file_put_contents($cachePath,$data);
    header('Content-Type: '.($ctype?:'image/jpeg')); header('Cache-Control: public, max-age=864000'); echo $data; exit;
  }
}
header('Content-Type: image/svg+xml; charset=utf-8');
echo '<svg xmlns="http://www.w3.org/2000/svg" width="960" height="640" viewBox="0 0 960 640"><rect fill="#f3f6fb" width="960" height="640"/><text x="50%" y="50%" font-family="system-ui" font-size="22" fill="#8a98a6" text-anchor="middle">Фото недоступно</text></svg>';
