<?php
header("Content-type: text/html; charset=UTF-8");
if (
  !isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest'
  || !isset($_POST["id"]) || !isset($_POST['category'])
) {
  echo "Invalid Access!";
  exit;
}
include_once 'function.php';

header("Content-type: application/json; charset=UTF-8");
if ($_POST['id'] !== "") {
  $tmp = $obj[$obj["mode"]]["data"];
  $no = array_column($tmp, 'id');
  $key = array_search((string)$_POST['id'], $no);
  $rtn = array(false, "", $arrLang["message"]["result_error"]);
  if ($key === false) {
    echo json_encode($rtn);
  } else {
    echo json_encode($obj[$obj['mode']]["data"][$key]);
  }
} else if ($_POST['category'] !== "") {
  if ($_POST['category'] == "network") {
    echo json_encode($obj[$obj["mode"]][$_POST['category']]);
  } else {
    echo json_encode($obj[$_POST['category']]);
  }
} else {
  echo json_encode($obj[$obj['mode']]);
}
exit;
