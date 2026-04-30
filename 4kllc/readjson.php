<?php
require_once(dirname(__FILE__) . "/function/function.php");
header('Content-Type: application/json');
echo file_get_contents($language_filepath . $obj["language"] . ".json");
?>