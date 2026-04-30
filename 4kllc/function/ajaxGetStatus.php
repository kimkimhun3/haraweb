<?php
header("Content-type: text/html; charset=UTF-8");
if(!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest'){
  echo "Invalid Access!";
  exit;
}
include_once 'function.php';

$result = getRunStatus(true);
header("Content-type: application/json; charset=UTF-8");
echo json_encode($result);
exit;
?>
