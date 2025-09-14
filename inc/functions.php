<?php
function h($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, 'UTF-8'); }

function redirect($path, $params = []) {
  $q = http_build_query($params);
  if ($q) $path .= (str_contains($path,'?') ? '&' : '?') . $q;
  header("Location: $path");
  exit;
}
