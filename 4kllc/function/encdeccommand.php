<?php
if (file_exists("C:/xampp/htdocs/debug.txt")) { //FOR DEBUG
  include_once 'function.php';
} else {
  include_once '/usr/share/apache2/default-site/htdocs/4kllc/function/function.php';
}

function Delete($id, $layer = 0)
{
  global $obj;
  if ($obj["mode"] == "Dec") {
    $tmp = $obj["Dec"]["data"];
    $no_p = array_column($tmp, 'id');
    $key_p = array_search($id, $no_p);
    if ($key_p === false || $key_p === null) {
      return false;
    }
    $mydata_p =  $obj["Dec"]["data"][$key_p];
    $no = array_column($mydata_p['layer'], 'id');
    $key = array_search($layer, $no);
    if ($key === null || $key === false) {
      return false;
    }
    $mydata =  $mydata_p['layer'][$key];

    if ($id == 1 || $id == 2 || $id == 3 || $id == 4) {
      $mydata = $obj["Dec"]["default_data"]["P2P"];
    } else if ($id == 21 || $id == 22) {
      $mydata = $obj["Dec"]["default_data"]["SRT"];
    } else {
      return false;
    }
    $mydata["id"] = (int)$layer;
    $obj["Dec"]["data"][$key_p]['layer'][$key] = $mydata;
  } else {
    $tmp = $obj["Enc"]["data"];
    $no = array_column($tmp, 'id');
    $key = array_search($id, $no);
    if ($key === null || $key === false) {
      return false;
    }
    $mydata =  $obj[$obj['mode']]["data"][$key];
    if ($id >= 1 && $id <= 4) {
      $mydata = $obj["Enc"]["default_data"]["P2P"];
    } else if ($id == 11 || $id == 12) {
      $mydata = $obj["Enc"]["default_data"]["RTSP"];
    } else if ($id == 21 || $id == 22) {
      $mydata = $obj["Enc"]["default_data"]["SRT"];
    } else if ($id == 31 || $id == 32) {
      $mydata = $obj["Enc"]["default_data"]["WEBRTC"];
    } else {
      return false;
    }
    $mydata["id"] = (int)$id;
    $obj["Enc"]["data"][$key] = $mydata;
  }
  if($obj[$obj["mode"]]["active_id"] == $id){
    $obj[$obj["mode"]]["active_id"] = 0;
  }
  writeSettingData($obj);
  return true;
}

/**
 * P2P_enc P2P Encord
 * @param [id] 実行ID
 */
function P2P_enc($id)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $mydata = isExistIDdata("P2P_enc", $id);
  if (!$mydata) {
    return $result_false;
  }
  if (
    !array_key_exists('v_codec', $mydata) ||
    !array_key_exists('function', $mydata) ||
    !array_key_exists('storage_file', $mydata) ||
    !array_key_exists('storage_path', $mydata) ||
    !array_key_exists('encryption', $mydata) ||
    !array_key_exists('ip_dscp', $mydata) ||
    !array_key_exists('ttl', $mydata) ||
    !array_key_exists('coding_mode', $mydata) ||
    !array_key_exists('intra_type', $mydata) ||
    !array_key_exists('resolution', $mydata) ||
    !array_key_exists('resolution_w', $mydata) ||
    !array_key_exists('resolution_h', $mydata) ||
    !array_key_exists('v_framerate', $mydata) ||
    !array_key_exists('v_bitrate', $mydata) ||
    !array_key_exists('v_bitrate_custom', $mydata) ||
    !array_key_exists('minq', $mydata) ||
    !array_key_exists('rtp_mtu', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    !array_key_exists('ip1_sport', $mydata) ||
    !array_key_exists('ip1_ipaddress', $mydata) ||
    !array_key_exists('ip1_dport', $mydata) ||
    !array_key_exists('ip2_ipaddress', $mydata) ||
    !array_key_exists('ip2_dport', $mydata) ||
    !array_key_exists('ip3_ipaddress', $mydata) ||
    !array_key_exists('ip3_dport', $mydata) ||
    !array_key_exists('ip4_ipaddress', $mydata) ||
    !array_key_exists('ip4_dport', $mydata) ||
    $mydata["v_codec"] === ""
  ) {
    return $result_false;
  }
  $defaults = [
    'multiple_delivery'=> false,
    'roi1_area' => '',
    'roi2_area' => '',
    'roi3_area' => '',
    'roi1_quality' => 1,
    'roi2_quality' => 1,
    'roi3_quality' => 1,
    'intra_cycle'=> 0.5,
    'cngc'      => "off",
    'storage_file'=>"off",
    'storage_path'=>"",
    'storage_bit' => 1000
  ];
  $mydata = array_merge($defaults, $mydata);
  if (!array_key_exists("audio_volume", $obj["Enc"])) {
    $obj["Enc"]["audio_volume"] = 100;
  }
  if ($mydata["storage_file"] === "") {
    $mydata["storage_file"] == "off";
  }
  if ($mydata["intra_type"] === "") {
    $mydata["intra_type"] = "slice";
  }
  if($mydata["v_framerate"] === ""){
    $mydata["v_framerate"] = "auto";
  }else if (strpos($mydata["v_framerate"], '/') !== false) {
    $mydata["cngc"] = "off";
    $mydata["storage_file"] = "off";
  }
  if ($mydata["resolution"] === ""){
    $mydata["resolution"] = "auto";
  }
  if($mydata["cngc"] === true){
    $mydata["cngc"] = "on4";
  }else if($mydata["cngc"] === false){
    $mydata["cngc"] = "off";
  }
  $paramTxt = "";
  if ((int)$mydata["function"] > 0) {
    switch ($mydata["function"]) {
      case 1:
        $paramTxt .= " --rtcp=norm";
        break;
      case 2:
        $paramTxt .= " --rtcp=feed";
        break;
      case 3:
        $paramTxt .= " --fec=on:10";
        break;
      case 4:
        $paramTxt .= " --fec=on:30";
        break;
      case 5:
        $paramTxt .= " --fec=on:50";
        break;
      case 6:
        $paramTxt .= " --fec=on:10 --rtcp=norm";
        break;
      case 7:
        $paramTxt .= " --fec=on:30 --rtcp=norm";
        break;
      case 8:
        $paramTxt .= " --fec=on:50 --rtcp=norm";
        break;
    }
  }
  if(($mydata["function"] <= 2 || $mydata["function"] >= 6) && $mydata["cngc"] != "off"){
    $paramTxt .= " --cngc=".$mydata["cngc"];
  }
  if($mydata["function"] == 1 || $mydata["function"] > 5){
    if ($mydata["encryption"] == "on") {
      $paramTxt .= " --encryp=on";
    }
  }
  if ($mydata["ip_dscp"] !== "") {
    $paramTxt .= " --tos=" . $mydata["ip_dscp"];
  }
  if ($mydata["v_codec"] != "hevc") {
    $paramTxt .= " --video=" . $mydata["v_codec"];
  }
  if ($mydata["intra_type"] != "slice") {
    $paramTxt .= " --intra=" . $mydata["intra_type"] . ":" . ($mydata["intra_cycle"] * 2);
    if ($mydata["storage_file"] != "off") {
      $paramTxt .= " --stor=on:" . $mydata["storage_path"] . "," . $mydata["storage_file"];
    }
  }
  if ($mydata["v_codec"] != "none") {
    if ($mydata["coding_mode"] !== "") {
      if ($mydata["coding_mode"] != "nbs") {
        $paramTxt .= " --emode=" . $mydata["coding_mode"];
      }
    }
    if ($mydata["resolution"] == "custom") {
      $paramTxt .= " --width=" . $mydata["resolution_w"];
      $paramTxt .= " --hight=" . $mydata["resolution_h"];
    } else if ($mydata["resolution"] == "auto") {
    } else {
      $paramTxt .= " --width=" . mb_strstr($mydata["resolution"], 'x', true);
      $paramTxt .= " --hight=" . substr($mydata["resolution"], strpos($mydata["resolution"], 'x') + 1);
    }
    if ($mydata["v_framerate"] != "auto") {
      $paramTxt .= " --fps=" . $mydata["v_framerate"];
    }

    if ($mydata["v_bitrate"] == "custom") {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate_custom"];
    } else {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate"];
    }
    if ($mydata["minq"] == 0) {
      /*$paramTxt .= " --qp=auto";*/
    } else if ($mydata["minq"] !== "") {
      $paramTxt .= " --qp=" . $mydata["minq"];
    }
  }
  if ($mydata["rtp_mtu"] !== "") {
    $paramTxt .= " --mtu=" . $mydata["rtp_mtu"];
  }
  $roi_param = "";
  if ($mydata["roi1_area"] !== "") {
    $roi_param .= " --roi=" . $mydata["roi1_area"] . ":" . $mydata["roi1_quality"];
  }
  if ($mydata["roi2_area"] !== "") {
    if ($roi_param === "") {
      $roi_param .= " --roi=";
    } else {
      $roi_param .= ",";
    }
    $roi_param .= $mydata["roi2_area"] . ":" . $mydata["roi2_quality"];
  }
  if ($mydata["roi3_area"] !== "") {
    if ($roi_param === "") {
      $roi_param .= " --roi=";
    } else {
      $roi_param .= ",";
    }
    $roi_param .= $mydata["roi3_area"] . ":" . $mydata["roi3_quality"];
  }
  if ($roi_param !== "") {
    $paramTxt .= $roi_param;
  }
  if ($mydata["a_codec"] != "opus") {
    $paramTxt .= " --audio=" . $mydata["a_codec"];
  }
  if ($mydata["a_codec"] != "none") {
    if ($mydata["a_bitrate"] == "custom") {
      $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
    } else {
      if ($mydata["a_bitrate"] !== "") {
        $paramTxt .= " --rate=" . $mydata["a_bitrate"];
      }
    }
    if ($obj["Enc"]["input_id"] == "2") {
      $paramTxt .= " --dev=usb";
    } else {
      /*$paramTxt .= " --dev=hdmi";*/
    }
    $paramTxt .= " --vol=" . number_format(((int)$obj["Enc"]["audio_volume"]) / 100, 1);
  }
  if (isset($mydata["ttl"]) && $mydata["ttl"] !== "") {
    $paramTxt .= " --mttl=" . $mydata["ttl"];
  }
  if ($mydata["multiple_delivery"]) {
    $paramTxt .= " ";
    for ($i = 1; $i < 5; $i++) {
      if ($mydata["ip" . $i . "_ipaddress"] !== "") {
        if (substr($paramTxt, -1) != " ") {
          $paramTxt .= ",";
        }
        $paramTxt .= $mydata["ip" . $i . "_ipaddress"] . ":" . $mydata["ip" . $i . "_dport"];
      }
    }
  } else {
    $paramTxt .= " " . $mydata["ip1_ipaddress"] . ":" . $mydata["ip1_dport"];
    if ($mydata["ip1_sport"] !== "") {
      $paramTxt .= "::" . $mydata["ip1_sport"];
    }
  }
  $result[1] = $paramTxt;
  return $result;
}

/**
 * TS2_enc P2P Encord
 * @param [id] 実行ID
 */
function TS2_enc($id)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $mydata = isExistIDdata("TS2_enc", $id);
  if (!$mydata) {
    return $result_false;
  }
  if (
    !array_key_exists('v_codec', $mydata) ||
    !array_key_exists('storage_file', $mydata) ||
    !array_key_exists('storage_path', $mydata) ||
    !array_key_exists('ip_dscp', $mydata) ||
    !array_key_exists('ttl', $mydata) ||
    !array_key_exists('coding_mode', $mydata) ||
    !array_key_exists('intra_type', $mydata) ||
    !array_key_exists('resolution', $mydata) ||
    !array_key_exists('resolution_w', $mydata) ||
    !array_key_exists('resolution_h', $mydata) ||
    !array_key_exists('v_framerate', $mydata) ||
    !array_key_exists('v_bitrate', $mydata) ||
    !array_key_exists('v_bitrate_custom', $mydata) ||
    !array_key_exists('minq', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    !array_key_exists('ip1_sport', $mydata) ||
    !array_key_exists('ip1_ipaddress', $mydata) ||
    !array_key_exists('ip1_dport', $mydata) ||
    !array_key_exists('ip2_ipaddress', $mydata) ||
    !array_key_exists('ip2_dport', $mydata) ||
    !array_key_exists('ip3_ipaddress', $mydata) ||
    !array_key_exists('ip3_dport', $mydata) ||
    !array_key_exists('ip4_ipaddress', $mydata) ||
    !array_key_exists('ip4_dport', $mydata) ||
    $mydata["v_codec"] === ""
  ) {
    return $result_false;
  }
  if (!array_key_exists("multiple_delivery", $mydata)) {
    $mydata["multiple_delivery"] = false;
  }
  if (!array_key_exists("ts_alignment", $mydata)) {
    $mydata["ts_alignment"] = "";
  }
  if (!array_key_exists("audio_volume", $obj["Enc"])) {
    $obj["Enc"]["audio_volume"] = 100;
  }
  if ($mydata["storage_file"] === "") {
    $mydata["storage_file"] = "off";
  }
  if ($mydata["intra_type"] === "") {
    $mydata["intra_type"] = "slice";
  }
  if ($mydata["coding_mode"] === "") {
    $mydata["coding_mode"] = "nbs";
  }
  if($mydata["v_framerate"] === ""){
    $mydata["v_framerate"] = "auto";
  }
  if ($mydata["resolution"] === ""){
    $mydata["resolution"] = "auto";
  }
  $paramTxt = "";
  if ($mydata["ip_dscp"] !== "") {
    $paramTxt .= " --tos=" . $mydata["ip_dscp"];
  }
  if (isset($mydata["ttl"]) && $mydata["ttl"] !== "") {
    $paramTxt .= " --mttl=" . $mydata["ttl"];
  }
  if ($mydata["ts_alignment"] !== "") {
    $paramTxt .= " --mtu=" . $mydata["ts_alignment"];
  }
  if ($mydata["v_codec"] != "hevc") {
    $paramTxt .= " --video=" . $mydata["v_codec"];
  }
  if ($mydata["intra_type"] != "slice") {
    $paramTxt .= " --intra=" . $mydata["intra_type"];
    if ($mydata["storage_file"] != "off") {
      $paramTxt .= " --stor=on:" . $mydata["storage_path"] . "," . $mydata["storage_file"];
    }
  }
  if ($mydata["v_codec"] != "none") {
    if ($mydata["coding_mode"] != "nbs") {
      $paramTxt .= " --emode=" . $mydata["coding_mode"];
    }
    if ($mydata["resolution"] == "custom") {
      $paramTxt .= " --width=" . $mydata["resolution_w"];
      $paramTxt .= " --hight=" . $mydata["resolution_h"];
    } else if ($mydata["resolution"] == "auto") {
    } else {
      $paramTxt .= " --width=" . mb_strstr($mydata["resolution"], 'x', true);
      $paramTxt .= " --hight=" . substr($mydata["resolution"], strpos($mydata["resolution"], 'x') + 1);
    }
    if ($mydata["v_framerate"] != "auto") {
      $paramTxt .= " --fps=" . $mydata["v_framerate"];
    }
    if ($mydata["v_bitrate"] == "custom") {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate_custom"];
    } else {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate"];
    }
    if ($mydata["minq"] == 0) {
      $paramTxt .= " --qp=auto";
    } else if ($mydata["minq"] !== "") {
      $paramTxt .= " --qp=" . $mydata["minq"];
    }
  }

  if ($mydata["a_codec"] != "opus") {
    $paramTxt .= " --audio=" . $mydata["a_codec"];
  }
  if ($mydata["a_codec"] != "none") {
    if ($mydata["a_bitrate"] == "custom") {
      $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
    } else {
      if ($mydata["a_bitrate"] !== "") {
        $paramTxt .= " --rate=" . $mydata["a_bitrate"];
      }
    }
    if ($obj["Enc"]["input_id"] == "2") {
      $paramTxt .= " --dev=usb";
    } else {
      /*$paramTxt .= " --dev=hdmi";*/
    }
    $paramTxt .= " --vol=" . number_format(((int)$obj["Enc"]["audio_volume"]) / 100, 1);
  }

  if ($mydata["multiple_delivery"]) {
    $paramTxt .= " ";
    for ($i = 1; $i < 5; $i++) {
      if ($mydata["ip" . $i . "_ipaddress"] !== "") {
        if (substr($paramTxt, -1) != " ") {
          $paramTxt .= ",";
        }
        $paramTxt .= $mydata["ip" . $i . "_ipaddress"] . ":" . $mydata["ip" . $i . "_dport"];
      }
    }
  } else {
    $paramTxt .= " " . $mydata["ip1_ipaddress"] . ":" . $mydata["ip1_dport"];
    if ($mydata["ip1_sport"] !== "") {
      $paramTxt .= "::" . $mydata["ip1_sport"];
    }
  }

  $result[1] = $paramTxt;
  return $result;
}

function RTSP_srv($id)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $mydata = isExistIDdata("RTSP_srv", $id);
  if (!$mydata) {
    return $result_false;
  }
  if (
    !array_key_exists('v_codec', $mydata) ||
    !array_key_exists('port', $mydata) ||
    !array_key_exists('username', $mydata) ||
    !array_key_exists('password', $mydata) ||
    !array_key_exists('coding_mode', $mydata) ||
    !array_key_exists('minq', $mydata) ||
    !array_key_exists('intra_type', $mydata) ||
    !array_key_exists('resolution', $mydata) ||
    !array_key_exists('resolution_w', $mydata) ||
    !array_key_exists('resolution_h', $mydata) ||
    !array_key_exists('v_framerate', $mydata) ||
    !array_key_exists('v_bitrate', $mydata) ||
    !array_key_exists('v_bitrate_custom', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    $mydata["v_codec"] === ""
  ) {
    return $result_false;
  }
  if (!array_key_exists("audio_volume", $obj["Enc"])) {
    $obj["Enc"]["audio_volume"] = 100;
  }
  $paramTxt = "";

  $paramTxt .= " --port=" . $mydata["port"];
  if ($mydata["username"] !== "" && $mydata["password"] !== "") {
    $paramTxt .= " --discert=false";
    $paramTxt .= " --login=" . $mydata["username"];
    $paramTxt .= " --pass=" . $mydata["password"];
  }
  if ($mydata["intra_type"] === "") {
    $mydata["intra_type"] = "slice";
  }
  if ($mydata["coding_mode"] === "") {
    $mydata["coding_mode"] = "nbn";
  }
  if($mydata["v_framerate"] === ""){
    $mydata["v_framerate"] = "auto";
  }
  if ($mydata["resolution"] === ""){
    $mydata["resolution"] = "auto";
  }
  if ($mydata["v_codec"] != "hevc") {
    $paramTxt .= " --video=" . $mydata["v_codec"];
  }
  if ($mydata["intra_type"] != "slice") {
    $paramTxt .= " --intra=" . $mydata["intra_type"];
  }
  $paramTxt .= " --emode=" . $mydata["coding_mode"];
  if ($mydata["v_codec"] != "none") {
    if ($mydata["minq"] == 0) {
      $paramTxt .= " --qp=auto";
    } else if ($mydata["minq"] !== "") {
      $paramTxt .= " --qp=" . $mydata["minq"];
    }
    if ($mydata["resolution"] == "custom") {
      $paramTxt .= " --width=" . $mydata["resolution_w"];
      $paramTxt .= " --hight=" . $mydata["resolution_h"];
    } else if ($mydata["resolution"] == "auto") {
    } else {
      $paramTxt .= " --width=" . mb_strstr($mydata["resolution"], 'x', true);
      $paramTxt .= " --hight=" . substr($mydata["resolution"], strpos($mydata["resolution"], 'x') + 1);
    }
    if ($mydata["v_framerate"] != "auto") {
      $paramTxt .= " --fps=" . $mydata["v_framerate"];
    }
    if ($mydata["v_bitrate"] == "custom") {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate_custom"];
    } else {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate"];
    }
  }
  if ($mydata["a_codec"] != "opus") {
    $paramTxt .= " --audio=" . $mydata["a_codec"];
  }
  if ($mydata["a_codec"] != "none") {
    if ($mydata["a_bitrate"] == "custom") {
      $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
    } else {
      $paramTxt .= " --rate=" . $mydata["a_bitrate"];
    }
    if ($obj["Enc"]["input_id"] == "2") {
      $paramTxt .= " --dev=usb";
    } else {
      /*$paramTxt .= " --dev=hdmi";*/
    }
    $paramTxt .= " --vol=" . number_format(((int)$obj["Enc"]["audio_volume"]) / 100, 1);
  }
  $result[1] = $paramTxt;
  return $result;
}

function SRT_srv($id)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $mydata = isExistIDdata("SRT_srv", $id);
  if (!$mydata) {
    return $result_false;
  }
  if (
    !array_key_exists('v_codec', $mydata) ||
    !array_key_exists('latency', $mydata) ||
    !array_key_exists('aes_select', $mydata) ||
    !array_key_exists('password', $mydata) ||
    !array_key_exists('cnct_mode', $mydata) ||
    !array_key_exists('ts_alignment', $mydata) ||
    !array_key_exists('coding_mode', $mydata) ||
    !array_key_exists('intra_type', $mydata) ||
    !array_key_exists('resolution', $mydata) ||
    !array_key_exists('resolution_w', $mydata) ||
    !array_key_exists('resolution_h', $mydata) ||
    !array_key_exists('v_framerate', $mydata) ||
    !array_key_exists('v_bitrate', $mydata) ||
    !array_key_exists('v_bitrate_custom', $mydata) ||
    !array_key_exists('minq', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    $mydata["v_codec"] === ""
  ) {
    return $result_false;
  }
  if ($mydata["intra_type"] === "") {
    $mydata["intra_type"] = "slice";
  }
  if ($mydata["coding_mode"] === "") {
    $mydata["coding_mode"] = "nbn";
  }
  if($mydata["v_framerate"] === ""){
    $mydata["v_framerate"] = "auto";
  }
  if ($mydata["resolution"] === ""){
    $mydata["resolution"] = "auto";
  }
  $paramTxt = "";
  if ($mydata["latency"] !== "") {
    $paramTxt .= " --late=" . $mydata["latency"];
  }
  if ($mydata["aes_select"] != "none") {
    $paramTxt .= " --key=" . $mydata["password"];
  }
  if ($mydata["cnct_mode"] == "caller") {
    $paramTxt .= " --mode=caller";
  }
  if ($mydata["ts_alignment"] !== "") {
    $paramTxt .= " --mtu=" . $mydata["ts_alignment"];
  }
  if (!array_key_exists("audio_volume", $obj["Enc"])) {
    $obj["Enc"]["audio_volume"] = 100;
  }
  if ($mydata["v_codec"] != "hevc") {
    $paramTxt .= " --video=" . $mydata["v_codec"];
  }
  if ($mydata["intra_type"] != "slice") {
    $paramTxt .= " --intra=" . $mydata["intra_type"];
  }
  $paramTxt .= " --emode=" . $mydata["coding_mode"];
  if ($mydata["v_codec"] != "none") {
    if ($mydata["resolution"] == "custom") {
      $paramTxt .= " --width=" . $mydata["resolution_w"];
      $paramTxt .= " --hight=" . $mydata["resolution_h"];
    } else if ($mydata["resolution"] == "auto") {
    } else {
      $paramTxt .= " --width=" . mb_strstr($mydata["resolution"], 'x', true);
      $paramTxt .= " --hight=" . substr($mydata["resolution"], strpos($mydata["resolution"], 'x') + 1);
    }
    if ($mydata["v_framerate"] != "auto") {
      $paramTxt .= " --fps=" . $mydata["v_framerate"];
    }
    if ($mydata["v_bitrate"] == "custom") {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate_custom"];
    } else {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate"];
    }
    if ($mydata["minq"] == 0) {
      $paramTxt .= " --qp=auto";
    } else if ($mydata["minq"] !== "") {
      $paramTxt .= " --qp=" . $mydata["minq"];
    }
  }
  if ($mydata["a_codec"] != "opus") {
    $paramTxt .= " --audio=" . $mydata["a_codec"];
  }
  if ($mydata["a_codec"] != "none") {
    if ($mydata["a_bitrate"] == "custom") {
      $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
    } else {
      if ($mydata["a_bitrate"] !== "") {
        $paramTxt .= " --rate=" . $mydata["a_bitrate"];
      }
    }
    if ($obj["Enc"]["input_id"] == "2") {
      $paramTxt .= " --dev=usb";
    } else {
      /*$paramTxt .= " --dev=hdmi";*/
    }
    $paramTxt .= " --vol=" . number_format(((int)$obj["Enc"]["audio_volume"]) / 100, 1);
  }
  if ($mydata["cnct_mode"] == "caller") {
    $paramTxt .= " " . $mydata["ip"] . ":" . $mydata["port"];
  } else {
    $paramTxt .= " :" . $mydata["port"];
  }
  $result[1] = $paramTxt;
  return $result;
}

// Webrtc 
function Webrtc_enc($id)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $mydata = isExistIDdata("Webrtc_enc", $id);
  if (!$mydata) {
    return $result_false;
  }
  
  // Validate required fields (WebRTC specific)
  if (
    !array_key_exists('v_codec', $mydata) ||
    !array_key_exists('function', $mydata) ||
    !array_key_exists('coding_mode', $mydata) ||
    !array_key_exists('intra_type', $mydata) ||
    !array_key_exists('resolution', $mydata) ||
    !array_key_exists('resolution_w', $mydata) ||
    !array_key_exists('resolution_h', $mydata) ||
    !array_key_exists('v_framerate', $mydata) ||
    !array_key_exists('v_bitrate', $mydata) ||
    !array_key_exists('v_bitrate_custom', $mydata) ||
    !array_key_exists('minq', $mydata) ||
    !array_key_exists('mtu', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    $mydata["v_codec"] === ""
  ) {
    return $result_false;
  }
  
  // Set defaults for optional fields
  $defaults = [
    'intra_cycle' => 1
  ];
  $mydata = array_merge($defaults, $mydata);
  
  // Read server_port, TURN, and STUN from webrtc_parameters.conf
  $server_port = 8081; // Default fallback
  $turn_server = '';
  $stun_server = '';
  $configFile = '/shell/webrtc_parameters.conf';
  
  if (file_exists($configFile)) {
    $lines = @file($configFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines) {
      foreach ($lines as $line) {
        $trimmedLine = trim($line);
        // Skip comments
        if (empty($trimmedLine) || $trimmedLine[0] === '#') {
          continue;
        }
        
        // Parse key=value
        if (strpos($trimmedLine, '=') !== false) {
          list($key, $value) = explode('=', $trimmedLine, 2);
          $key = trim($key);
          $value = trim($value);
          
          if ($key === 'server_port' && !empty($value)) {
            $server_port = (int)$value;
          } elseif ($key === 'turn_url' && !empty($value)) {
            $turn_server = $value;
          } elseif ($key === 'stun_url' && !empty($value)) {
            $stun_server = $value;
          }
        }
      }
    }
  }
  
  // Get global audio volume
  if (!array_key_exists("audio_volume", $obj["Enc"])) {
    $obj["Enc"]["audio_volume"] = 100;
  }
  
  // Default values handling
  if ($mydata["intra_type"] === "") {
    $mydata["intra_type"] = "slice";
  }
  if ($mydata["v_framerate"] === "") {
    $mydata["v_framerate"] = "auto";
  }
  if ($mydata["resolution"] === "") {
    $mydata["resolution"] = "auto";
  }
  
  $paramTxt = "";
  
  // RTP Function (same mapping as P2P)
  if ((int)$mydata["function"] > 0) {
    switch ($mydata["function"]) {
      case 1:
        $paramTxt .= " --function=1";
        break;
    }
  }
  
  // Video codec (hevc is default)
  if ($mydata["v_codec"] != "hevc") {
    $paramTxt .= " --video=" . $mydata["v_codec"];
  }
  
  // Intra type and cycle
  if ($mydata["intra_type"] != "slice") {
    $paramTxt .= " --intra=" . $mydata["intra_type"] . ":" . ($mydata["intra_cycle"] * 2);
  }
  
  // Video encoding parameters (only if video codec is not "none")
  if ($mydata["v_codec"] != "none") {
    // Coding mode (nbs is default)
    if ($mydata["coding_mode"] !== "") {
      if ($mydata["coding_mode"] != "nbs") {
        $paramTxt .= " --emode=" . $mydata["coding_mode"];
      }
    }
    
    // Resolution
    if ($mydata["resolution"] == "custom") {
      $paramTxt .= " --width=" . $mydata["resolution_w"];
      $paramTxt .= " --hight=" . $mydata["resolution_h"];
    } else if ($mydata["resolution"] == "auto") {
      // Auto-detect from HDMI, don't add parameters
    } else {
      // Parse resolution like "1920x1080"
      $paramTxt .= " --width=" . mb_strstr($mydata["resolution"], 'x', true);
      $paramTxt .= " --hight=" . substr($mydata["resolution"], strpos($mydata["resolution"], 'x') + 1);
    }
    
    // Framerate
    if ($mydata["v_framerate"] != "auto") {
      $paramTxt .= " --fps=" . $mydata["v_framerate"];
    }
    
    // Video bitrate
    if ($mydata["v_bitrate"] == "custom") {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate_custom"];
    } else {
      $paramTxt .= " --bitrate=" . $mydata["v_bitrate"];
    }
    
    // Min QP
    if ($mydata["minq"] == 0) {
      /* Default/auto QP */
    } else if ($mydata["minq"] !== "") {
      $paramTxt .= " --qp=" . $mydata["minq"];
    }
  }
  
  // MTU
  if ($mydata["mtu"] !== "") {
    $paramTxt .= " --mtu=" . $mydata["mtu"];
  }
  
  // Audio codec (opus is default for WebRTC)
  if ($mydata["a_codec"] != "none") {
    $paramTxt .= " --audio=" . $mydata["a_codec"];
  }
  
  // Audio parameters (only if audio codec is not "none")
  if ($mydata["a_codec"] != "none") {
    if ($mydata["a_bitrate"] == "custom") {
      $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
    } else {
      $paramTxt .= " --rate=" . $mydata["a_bitrate"];
    }
    if ($obj["Enc"]["input_id"] == "2") {
      $paramTxt .= " --dev=usb";
    } else {
      /*$paramTxt .= " --dev=hdmi";*/
    }
    $paramTxt .= " --vol=" . number_format(((int)$obj["Enc"]["audio_volume"]) / 100, 1);
  }

  
  // Server port (from config file)
  if ($server_port !== "") {
    $paramTxt .= " --port=" . $server_port;
  }
  
  // TURN server (from config file)
  if ($turn_server !== "") {
    $paramTxt .= " --turn=" . $turn_server;
  }
  
  // STUN server (from config file)
  if ($stun_server !== "") {
    $paramTxt .= " --stun=" . $stun_server;
  }
  
  $result[1] = $paramTxt;
  return $result;
}

function P2P_dec($id, $auto_disp_w = 0, $auto_disp_h = 0, $auto_disp_fps = 0)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $myiddata = isExistIDdata("P2P_dec", $id);
  if (!$myiddata) {
    return $result_false;
  }
  $paramTxtArray = array();
  $startlayer = 0;
  $endlayer = 1;
  $show_pattern = $myiddata["show_pattern"];
  if ($show_pattern == 4) {
    $startlayer = 1;
    $endlayer = 5;
  }
  $isDataExistFlg = false;
  for ($i = $startlayer; $i < $endlayer; $i++) {
    $mydata = $myiddata["layer"][$i];
    $paramTxt = "";

    //get 1 data when show pattern is no split
    if ($show_pattern == 1 && $mydata["id"] != 0) {
      break;
    }
    //Setting Data is invalid!
    if (
      !array_key_exists('ip_multi', $mydata) ||
      !array_key_exists('recv_ip', $mydata) ||
      !array_key_exists('recv_port', $mydata) ||
      !array_key_exists('v_codec', $mydata) ||
      !array_key_exists('a_codec', $mydata) ||
      !array_key_exists('two_way_audio', $mydata) ||
      !array_key_exists('two_way_ip', $mydata) ||
      !array_key_exists('two_way_port', $mydata) ||
      !array_key_exists('a_bitrate', $mydata) ||
      !array_key_exists('a_bitrate_custom', $mydata) ||
      !array_key_exists('function', $mydata) ||
      !array_key_exists('encoder_ip', $mydata) ||
      !array_key_exists('encoder_port', $mydata) ||
      !array_key_exists('encryption', $mydata) ||
      !array_key_exists('jitter', $mydata)
    ) {
      return $result_false;
    }
    //No Setting
    if ($mydata["v_codec"] === "") {
      continue;
    } else {
      $isDataExistFlg = true;
    }
    $defaults = [
      'sync'=> 2,
      'switch'=> 0,
      'switch_time'=> 10,
      'novideo' => 1,
      'delay_time'=> 1000,
      'delay_time_custom'=>1000,
      'ip_multi2' => false,
      'ip_multi3' => false,
      'ip_multi4' => false,
      'dlyrc'     => 'on',
      'cngc'      => false,
      'storage_file'=>"off",
      'storage_path'=>"",
      'storage_bit' => 1000
    ];
    $mydata = array_merge($defaults, $mydata);
    if ($mydata["id"] == 0) {
      if ($mydata["storage_file"] != "off") {
        $paramTxt .= " --stor=on:" . $mydata["storage_path"] . "," . $mydata["storage_file"] . "," . $mydata["storage_bit"];
      }
    }
    $buffer = $mydata["jitter"];
    if($mydata["function"] == 2){
      if($mydata["delay_time"] == "custom"){
        $buffer = $mydata["delay_time_custom"];
      }else{
        $buffer = $mydata["delay_time"];
      }
    }
    if($mydata["cngc"] === true){
      $mydata["cngc"] = "on";
    }else{
      $mydata["cngc"] = "off";
    }
    if ($mydata["sync"] == "2") {
      $paramTxt .= " --sync=off:" . $buffer;
      if ($mydata["novideo"] == 1) {
        $paramTxt .= " --timeout=off";
      }
    } else {
      $paramTxt .= " --sync=on:" . $buffer;
    }

    if ($mydata["function"] == "3" || $mydata["function"] == "4") {
      $paramTxt .= " --fec=on";
    }

    if ($mydata["function"] == "2") {
      $paramTxt .= " --rtcp=feed:" . $mydata["encoder_ip"];
    } else if ($mydata["function"] == "1" || $mydata["function"] == "4") {
      $paramTxt .= " --rtcp=norm:" . $mydata["encoder_ip"];
    }

    if ($mydata["encryption"] == "on") {
      $paramTxt .= " --encryp=" . $mydata["encryption"];
    }

    if ($mydata["v_codec"] != "hevc") {
      $paramTxt .= " --video=" . $mydata["v_codec"];
    }
    if ($mydata["v_codec"] != "none") {
      if ($obj["Dec"]["display_setup"] == "auto") {
        if ($auto_disp_w !== 0 && $auto_disp_h !== 0) {
          $paramTxt .= " --region=" . getRegion($mydata["id"], $show_pattern, $auto_disp_w, $auto_disp_h);
        }
      } else {
        $paramTxt .= " --region=" . getRegion($mydata["id"], $show_pattern);
      }
    }
    if ($obj["Dec"]["display_setup"] == "auto") {
      if ($auto_disp_w !== 0 && $auto_disp_h !== 0 && $auto_disp_fps !== 0) {
        $paramTxt .= " --disp=" . $auto_disp_w . "x" . $auto_disp_h . "-" . $auto_disp_fps;
      }
    } else {
      $paramTxt .= " --disp=" . $obj["Dec"]["display_setup"];
    }
    if ($show_pattern == 4) {
      $paramTxt .= " --layer=" . $mydata["id"];
    }

    if ($mydata["id"] == "0") {
      if ($mydata["sync"] != "0") {
        $paramTxt .= " --fast=off";
      }
    } else {
      $paramTxt .= " --fast=off";
    }
    if(($mydata["function"] <= 2 || $mydata["function"] >= 6) && $mydata["cngc"] != "off"){
      $paramTxt .= " --cngc=".$mydata["cngc"];
    }
    if ($mydata["id"] == "0" || $mydata["id"] == "1") {
      if ($mydata["a_codec"] == "aac" || $mydata["a_codec"] == "opus") {
        $paramTxt .= " --audio=" . $mydata["a_codec"];
        if ($obj["Dec"]["output_id"] == "2") {
          $paramTxt .= " --dev=usb";
        }
        $paramTxt .= " --vol=" . number_format(((int)$obj["Dec"]["audio_volume"]) / 100, 1);
      } else {
        $paramTxt .= " --audio=none";
      }
    } else {
      $paramTxt .= " --audio=none";
    }

    if ($mydata["switch"] == 1) {
      $paramTxt .= " --swtime=" . $mydata["switch_time"];
    }

    if($mydata["sync"] == 2){
      if ($mydata["dlyrc"] == "off") {
        $paramTxt .= " --dlyrc=" . $mydata["dlyrc"];
      }
    }
    if ($obj["Dec"]["network"]["ip_auto_select"] == "static") {
      $uni_ip = $obj["Dec"]["network"]["my_ip"];
    } else {
      $uni_ip = "0.0.0.0";
    }

    //multicast ip
    if ($mydata["ip_multi"]) {
      $paramTxt .= " " . $mydata["recv_ip"] . ":" . $mydata["recv_port"];
      //unicast ip
    } else {
      $paramTxt .= " " . $uni_ip . ":" . $mydata["recv_port"];
    }
    if ($mydata["switch"] == 1 || $mydata["switch"] == 2) {
      if ($mydata["recv_port2"] !== "") {
        if ($mydata["ip_multi2"]) {
          $paramTxt .= "," . $mydata["recv_ip2"] . ":" . $mydata["recv_port2"];
        } else {
          $paramTxt .= "," . $uni_ip . ":" . $mydata["recv_port2"];
        }
        if ($mydata["recv_port3"] !== "") {
          if ($mydata["ip_multi3"]) {
            $paramTxt .= "," . $mydata["recv_ip3"] . ":" . $mydata["recv_port3"];
          } else {
            $paramTxt .= "," . $uni_ip . ":" . $mydata["recv_port3"];
          }
          if ($mydata["recv_port4"] !== "") {
            if ($mydata["ip_multi4"]) {
              $paramTxt .= "," . $mydata["recv_ip4"] . ":" . $mydata["recv_port4"];
            } else {
              $paramTxt .= "," . $uni_ip . ":" . $mydata["recv_port4"];
            }
          }
        }
      }
    } else {
      if ($mydata["function"] == "1" || $mydata["function"] == "2" || $mydata["function"] == "4") {
        $paramTxt .= "::" . $mydata["encoder_port"];
      }
    }

    if ($show_pattern == 1) {
      $array = array(1, $paramTxt);
    } else {
      $array = array($mydata["id"], $paramTxt);
    }
    array_push($paramTxtArray, $array);
  }
  if (!$isDataExistFlg) {
    $result_false[1] = "Setting Data is all empty.";
    return $result_false;
  }
  $result[1] = $paramTxtArray;
  return $result;
}

function SRT_clt($id, $auto_disp_w = 0, $auto_disp_h = 0, $auto_disp_fps = 0)
{
  global $obj;
  $result_false = array(false, "Setting Data Error!");
  $result = array(true, array());
  $myiddata = isExistIDdata("SRT_clt", $id);
  if (!$myiddata) {
    return $result_false;
  }
  $paramTxtArray = array();
  $startlayer = 0;
  $endlayer = 1;
  $show_pattern = $myiddata["show_pattern"];
  if ($show_pattern == 4) {
    $startlayer = 1;
    $endlayer = 5;
  }
  $isDataExistFlg = false;
  for ($i = $startlayer; $i < $endlayer; $i++) {
    $mydata = $myiddata["layer"][$i];
    $paramTxt = "";
    //get 1 data when show pattern is no split
    if ($myiddata["show_pattern"] == 1 && $mydata["id"] != 0) {
      break;
    }
    //Setting Data is invalid!
    if (
      !array_key_exists('cnct_mode', $mydata) ||
      !array_key_exists('ip', $mydata) ||
      !array_key_exists('port', $mydata) ||
      !array_key_exists('aes_select', $mydata) ||
      !array_key_exists('password', $mydata) ||
      !array_key_exists('jitter', $mydata) ||
      !array_key_exists('audio_sync', $mydata) ||
      !array_key_exists('v_codec', $mydata) ||
      !array_key_exists('a_codec', $mydata)
    ) {
      return $result_false;
    }
    //No Setting
    if ($mydata["v_codec"] === "") {
      continue;
    } else {
      $isDataExistFlg = true;
    }
    if ($mydata["jitter"] !== "") {
      $paramTxt .= " --buft=" . $mydata["jitter"];
    }
    if ($mydata["aes_select"] != "none" && $mydata["aes_select"] !== "") {
      $paramTxt .= " --key=" . $mydata["password"];
    }

    if ($mydata["cnct_mode"] == "listener") {
      $paramTxt .= " --mode=listener";
    }

    if ($mydata["v_codec"] != "hevc") {
      $paramTxt .= " --video=" . $mydata["v_codec"];
    }
    if ($mydata["v_codec"] != "none") {
      if ($obj["Dec"]["display_setup"] == "auto") {
        if ($auto_disp_w !== 0 && $auto_disp_h !== 0) {
          $paramTxt .= " --region=" . getRegion($mydata["id"], $show_pattern, $auto_disp_w, $auto_disp_h);
        }
      } else {
        $paramTxt .= " --region=" . getRegion($mydata["id"], $show_pattern);
      }
    }
    if ($obj["Dec"]["display_setup"] == "auto") {
      if ($auto_disp_w !== 0 && $auto_disp_h !== 0) {
        $paramTxt .= " --disp=" . $auto_disp_w . "x" . $auto_disp_h . "-" . $auto_disp_fps;
      }
    } else {
      $paramTxt .= " --disp=" . $obj["Dec"]["display_setup"];
    }
    if ($show_pattern == 4) {
      $paramTxt .= " --layer=" . $mydata["id"];
    }

    if ($mydata["id"] == "0" || $mydata["id"] == "1") {
      if ($mydata["a_codec"] == "aac" || $mydata["a_codec"] == "opus") {
        $paramTxt .= " --audio=" . $mydata["a_codec"];
        if ($obj["Dec"]["output_id"] == "2") {
          $paramTxt .= " --dev=usb";
        }
        $paramTxt .= " --vol=" . number_format(((int)$obj["Dec"]["audio_volume"]) / 100, 1);
        if ($mydata["audio_sync"] != "on") {
          $paramTxt .= " --sync=off";
        }
      } else {
        $paramTxt .= " --audio=none";
      }
    } else {
      $paramTxt .= " --audio=none";
      $paramTxt .= " --sync=off";
    }

    if ($mydata["cnct_mode"] == "caller") {
      $paramTxt .= " " . $mydata["ip"] . ":" . $mydata["port"];
    } else {
      $paramTxt .= " :" . $mydata["port"];
    }

    if ($show_pattern == 1) {
      $array = array(1, $paramTxt);
    } else {
      $array = array($mydata["id"], $paramTxt);
    }
    array_push($paramTxtArray, $array);
  }

  if (!$isDataExistFlg) {
    $result_false[1] = "Setting Data is all empty.";
    return $result_false;
  }
  $result[1] = $paramTxtArray;
  return $result;
}

function setP2PencForDec($id)
{
  global $obj;
  $myiddata = isExistIDdata("2Way_dec", $id);
  $result_false = array(false, "[ID:$id] Two Way Param Invalid");
  $result = array(true, "");
  if ($myiddata["show_pattern"] == 4) {
    $mydata = $myiddata["layer"][1];
  } else {
    $mydata = $myiddata["layer"][0];
  }
  if (
    !array_key_exists('two_way_audio', $mydata) ||
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('a_bitrate', $mydata) ||
    !array_key_exists('a_bitrate_custom', $mydata) ||
    !array_key_exists('two_way_ip', $mydata) ||
    !array_key_exists('two_way_port', $mydata)
  ) {
    $result_false[1] = -9;
    $result_false[2] = "[ID:" . $id . "]Setting data is invalid!";
    return $result_false;
  }
  if ($mydata["two_way_audio"] == "on") {
    if (!array_key_exists('two_way_volume', $mydata) || !numberCheck($mydata["two_way_volume"], 0, 200)) {
      $mydata["two_way_volume"] = 100;
    }
  }
  $paramTxt = "";
  if ($mydata["a_codec"] == "aac" || $mydata["a_codec"] == "opus") {
    if ($mydata["two_way_audio"] == "on") {
      $paramTxt .= " --video=none --dev=usb --audio=" . $mydata["a_codec"];
      if ($mydata["a_bitrate"] == "custom") {
        $paramTxt .= " --rate=" . $mydata["a_bitrate_custom"];
      } else {
        $paramTxt .= " --rate=" . $mydata["a_bitrate"];
      }
      if (isset($mydata["ttl"]) && $mydata["ttl"] !=="") {
        $paramTxt .= " --mttl=" . $mydata["ttl"];
      }
      $paramTxt .= " --vol=" . number_format(((int)$mydata["two_way_volume"]) / 100, 1);
      $paramTxt .= " " . $mydata["two_way_ip"] . ":" . $mydata["two_way_port"];
      $result[1] = $paramTxt;
      return $result;
    } else {
      $result_false[2] = "[ID:$id] two_way_audio is off.";
    }
  } else {
    $result_false[2] = "[ID:$id] a_codec is none.";
  }
  return $result_false;
}

function setP2PdecForEnc($id)
{
  global $obj;
  $mydata = isExistIDdata("2Way_enc", $id);
  $result_false = array(false, "[ID:$id] Two Way Param Invalid");
  $result = array(true, "");
  if (
    !array_key_exists('a_codec', $mydata) ||
    !array_key_exists('two_way_audio', $mydata) ||
    !array_key_exists('two_way_ip_multi', $mydata) ||
    !array_key_exists('two_way_ip', $mydata) ||
    !array_key_exists('two_way_port', $mydata) ||
    !array_key_exists('two_way_latency', $mydata)
  ) {
    $result_false[1] = -9;
    $result_false[2] = "[ID:$id] Setting data is invalid!";
    return $result_false;
  }
  $paramTxt = "";
  if ($mydata["a_codec"] == "aac" || $mydata["a_codec"] == "opus") {
    if ($mydata["two_way_audio"] == "on") {
      $paramTxt .= " --video=none --dev=usb --audio=" . $mydata["a_codec"];
      $paramTxt .= " --sync=on:" . $mydata["two_way_latency"];
      if (array_key_exists('two_way_volume', $mydata) && $mydata['two_way_volume'] !== "") {
        $paramTxt .= " --vol=" . number_format(((int)$mydata['two_way_volume']) / 100, 1);
      }
      if ($mydata["two_way_ip_multi"]) {
        $paramTxt .= " " . $mydata["two_way_ip"] . ":" . $mydata["two_way_port"];
      } else {
        if ($obj["Enc"]["network"]["ip_auto_select"] == "static") {
          $paramTxt .= " " . $obj["Enc"]["network"]["my_ip"] . ":" . $mydata["two_way_port"];
        } else {
          $paramTxt .= " 0.0.0.0:" . $mydata["two_way_port"];
        }
      }
      $result[1] = $paramTxt;
      return $result;
    } else {
      $result_false[2] = "[ID:$id] two_way_audio is off.";
    }
  } else {
    $result_false[2] = "[ID:$id] a_codec is none.";
  }
  return $result_false;
}

function getShaper($shap)
{
  $a = 1;
  $b = 1;
  switch ($shap) {
    case "x2.0":
      $a = 2;
      break;
    case "x1.9":
      $a = 19;
      $b = 10;
      break;
    case "x1.8":
      $a = 9;
      $b = 5;
      break;
    case "x1.7":
      $a = 17;
      $b = 10;
      break;
    case "x1.6":
      $a = 8;
      $b = 5;
      break;
    case "x1.5":
      $a = 3;
      $b = 2;
      break;
    case "x1.4":
      $a = 7;
      $b = 5;
      break;
    case "x1.3":
      $a = 13;
      $b = 10;
      break;
    case "x1.2":
      $a = 6;
      $b = 5;
      break;
    case "x1.1":
      $a = 11;
      $b = 10;
      break;
    case "x1.0":
      $a = 1;
      $b = 1;
      break;
  }
  return array($a, $b);
}

function getRegion($layer, $show_pattern, $d_w = 0, $d_h = 0)
{
  global $obj;
  if ($d_w == 0 && $d_h == 0) {
    $dispArr = preg_split("/[x-]/", $obj["Dec"]["display_setup"]);
    $d_w = $dispArr[0];
    $d_h = $dispArr[1];
  }

  if ($show_pattern == 1) {
    $x = 0;
    $y = 0;
  } else {
    $d_w = $d_w / 2;
    $d_h = $d_h / 2;
    switch ($layer) {
      case "1":
        $x = 0;
        $y = 0;
        break;
      case "2":
        $x = $d_w;
        $y = 0;
        break;
      case "3":
        $x = 0;
        $y = $d_h;
        break;
      case "4":
        $x = $d_w;
        $y = $d_h;
        break;
    }
  }
  return $x . "," . $y . "," . $d_w . "," . $d_h;
}

function isExistIDdata($shelltype, $id)
{
  global $obj;
  $mode = "Enc";
  if (!array_key_exists("Enc", $obj) || !array_key_exists("Dec", $obj)) {
    LogOut("FATAL", "no key 'Enc' or 'Dec' in obj");
    return false;
  }
  switch ($shelltype) {
    case "P2P_enc":
    case "TS2_enc":
      if ($id < 0 || $id > 4) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("input_id", $obj["Enc"])) {
        LogOut("FATAL", "no key 'input_id' in obj[Enc]");
        return false;
      }
      break;
    case "RTSP_srv":
      if ($id < 11 || $id > 12) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("input_id", $obj["Enc"])) {
        LogOut("FATAL", "no key 'input_id' in obj[Enc]");
        return false;
      }
      break;
    case "SRT_srv":
      if ($id < 21 || $id > 22) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("input_id", $obj["Enc"])) {
        LogOut("FATAL", "no key 'input_id' in obj[Enc]");
        return false;
      }
      break;
    case "Webrtc_enc":
      if ($id < 31 || $id > 32) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("input_id", $obj["Enc"])) {
        LogOut("FATAL", "no key 'input_id' in obj[Enc]");
        return false;
      }
      break;
    case "P2P_dec":
      $mode = "Dec";
      if ($id < 0 || $id > 4) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("network", $obj["Dec"])) {
        LogOut("FATAL", "no key 'network' in obj[Dec]");
        return false;
      }
      if (
        !array_key_exists("my_ip", $obj["Dec"]["network"]) ||
        !array_key_exists('ip_auto_select', $obj["Dec"]["network"])
      ) {
        LogOut("FATAL", "no key 'my_ip,ip_auto_select' in obj[Dec][network]");
        return false;
      }
      if (
        !array_key_exists('output_id', $obj["Dec"]) ||
        !array_key_exists('audio_volume', $obj["Dec"]) ||
        !array_key_exists('display_setup', $obj["Dec"])
      ) {
        LogOut("FATAL", "no key 'output_id,audio_volume,display_setup' in obj[Dec]");
        return false;
      }
      break;
    case "SRT_clt":
      $mode = "Dec";
      if ($id < 21 || $id > 22) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (
        !array_key_exists('output_id', $obj["Dec"]) ||
        !array_key_exists('audio_volume', $obj["Dec"]) ||
        !array_key_exists('display_setup', $obj["Dec"])
      ) {
        LogOut("FATAL", "no key 'output_id,audio_volume,display_setup' in obj[Dec]");
        return false;
      }
      break;
    case "2Way_enc":
      if ($id < 0 || $id > 4) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      if (!array_key_exists("network", $obj["Enc"])) {
        LogOut("FATAL", "no key 'network' in obj[Enc]");
        return false;
      }
      if (
        !array_key_exists("ip_auto_select", $obj["Enc"]["network"]) ||
        !array_key_exists("my_ip", $obj["Enc"]["network"])
      ) {
        LogOut("FATAL", "no key 'ip_auto_select or my_ip' in obj[Enc]");
        return false;
      }
      break;
    case "2Way_dec":
      $mode = "Dec";
      if ($id < 0 || $id > 4) {
        LogOut("FATAL", "Invalid ID ->" . $id);
        return false;
      }
      break;
    default:
      return false;
      break;
  }
  if (!array_key_exists($mode, $obj) || !array_key_exists('data', $obj[$mode])) {
    return false;
  }
  $tmp = $obj[$mode]["data"];
  $no = array_column($tmp, 'id');
  $key = array_search($id, $no);
  if ($key === false) {
    return false;
  } else {
    $mydata = $tmp[$key];
    if ($mode == "Dec") {
      if (!array_key_exists('layer', $mydata)) {
        LogOut("FATAL", "no key 'layer' in obj[$mode]");
        return false;
      }
      if (!array_key_exists('show_pattern', $mydata)) {
        $mydata["show_pattern"] == 1;
      }
      $layercnt = count($mydata["layer"]);
      if ($mydata["show_pattern"] == 4) {
        if ($layercnt < 5) {
          LogOut("FATAL", "layer count is $layercnt");
          return false;
        }
      } else {
        if ($layercnt < 1) {
          LogOut("FATAL", "layer count is $layercnt");
          return false;
        }
      }
    }
    return $mydata;
  }
}
