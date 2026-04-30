<?php
include_once 'function.php';
/*session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}*/
header("Content-type: text/html; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo "Invalid Access!";
  exit;
}

/////debug////////////
if (file_exists("C:/xampp/htdocs/4kllc_config/cng.php")) { //FOR DEBUG
  include_once 'C:/xampp/htdocs/4kllc_config/cng.php';
} else {
  $data = getCngData();
}

header("Content-type: application/json; charset=UTF-8");
echo json_encode($data);
exit;
