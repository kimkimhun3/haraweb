<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
$rtn = array("result" => false, "msg" => "Invalid Access!");
header("Content-type: application/json; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($rtn);
  exit;
}
if(isset($_POST["type"]) && $_POST["type"] == "clear"){
  LogOut("INFO", "Statistics Clear Start");
  $result = clearStatistics();
  if($result[0]){
    $rtn["result"] = true;
    $rtn["msg"]="";
  }else{
    $rtn["msg"] = $result[2];
  }
  LogOut("INFO", "Statistics Clear End");
  echo json_encode($rtn);
}else{
  LogOut("INFO", "Statistics Getting Start");
  $rtn = getStatistics_new();
  LogOut("INFO", "Statistics Getting End");
  echo json_encode(array("result" => true, "data" => $rtn));
}


exit;
