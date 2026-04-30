<?php
require_once '../header.php';
$mode = $obj["mode"];
$modetext = $mode . "oder";
$rtcptext_kind = "rtcp_status_info_d";
if($mode == "Enc"){
  $rtcptext_kind = "rtcp_status_info_e";
}
//Get Run Status
$run_status = getRunStatus();
$run_status_txt = "";
$rtcp_status = getRTCPsts();
$rtcp_status_txt = "";
$show_pattern = 1;
$active_id = $run_status["active_id"];
$two_way_sts_txt = "";
if($run_status["twoway"] != "IS" && $run_status["twoway"] != "RN"){
  if($run_status["twoway"] == "EC"){
    $stsmsg = $run_status["twoway"]."_".$obj["mode"];
  }else{
    $stsmsg = $run_status["twoway"]."2";
  }
  $two_way_sts_txt .= " ( ".$arrLang["contents"]["common"]["two_way_audio"]." : ".$arrLang["contents"]["encdec_status"][$stsmsg] . " )";
}
if ($mode == "Dec") {
  if ($obj["Dec"]["active_id"] > 0) {
    $key = array_search($obj["Dec"]["active_id"], array_column($obj["Dec"]["data"], 'id'));
    if (!array_key_exists('show_pattern', $obj["Dec"]["data"][$key])) {
      $obj["Dec"]["data"][$key]["show_pattern"] = 1;
    }
    $show_pattern = $obj["Dec"]["active_sp"];
  }
  $stm_sts = getStmsts();
}
$run_status_txt = "";
$rtcp_status_txt = "";
if ($run_status["active_id"] == 0) {
  $run_status_txt = $arrLang["contents"]["encdec_status"]["IS"];
  $rtcp_status_txt = '<i class="fa-solid fa-xmark fa-sm" style="color: #2c516d;"></i>';
}else{
  $active_view = $obj["Dec"]["active_view"]??0;
  if($mode == "Dec" && $active_view > 0){
    $img = "<img src='$root/image/view_0.png' style='width:45px;height:34px;margin-right:10px;'>";
    if ($run_status["active_status"][0] == "EC") {
      $txt = $arrLang["contents"]["encdec_status"][$run_status["active_status"][0] ."_". $mode];
    } else {
      $txt = $arrLang["contents"]["encdec_status"][$run_status["active_status"][0]];
    }
    if($obj["Dec"]["active_view"] == 1){
      $txt .= $two_way_sts_txt;
    }
    $disp = $stm_sts[0];
    $run_status_txt = $img.$txt."<label class='stm'>".$disp."</label><br>";
    $img = "<img src='$root/image/view_0.png' style='width:45px;height:34px;margin-right:10px;'>";
    $rtcp_status_txt = generateRTCPStatusText($rtcp_status[0], $root, $img);
  }else{
    for ($i = 0; $i < $show_pattern; $i++) {
      $txt = "";
      $img = "";
      $disp = "";
      if ($run_status["active_status"][$i] == "EC") {
        $txt .= $arrLang["contents"]["encdec_status"][$run_status["active_status"][$i] ."_". $mode];
      } else {
        $txt .= $arrLang["contents"]["encdec_status"][$run_status["active_status"][$i]];
      }
      if($i == 0){
        $txt .= $two_way_sts_txt;
      }
      if($mode == "Dec"){
        if($show_pattern == 1){
          $img .= "<img src='$root/image/view_0.png' style='width:45px;height:34px;margin-right:10px;'>";
        }else{
          $img .= "<img src='$root/image/view_" . ($i + 1).".png' style='width:45px;height:34px;margin-right:10px;'>";
        }
        $disp = $stm_sts[$i];
      }
      $run_status_txt .= $img.$txt."<label class='stm'>".$disp."</label><br>";
      $rtcp_status_txt .= generateRTCPStatusText($rtcp_status[$i], $root, $img);
    }
  }
}
$devstatus = "";
if ($mode == "Dec") {
  $hdmi_out = "";
  $hdmi_in_txt = "--";
  $monitorstatus = getMonists();
  $inputstatus["status"] = true;
  if (!$monitorstatus[0]) {
    $devstatus = $monitorstatus[2];
  } else {
    if ($monitorstatus[2] == "--") {
      $hdmi_out = $arrLang["message"]["output_nosetting"];
    } else {
      $hdmi_out = $monitorstatus[2] . "x" . $monitorstatus[3] . "@" . $monitorstatus[4];
    }
  }
} else {
  $hdmi_out = "--";
  $inputstatus = getDevCtl();
  $hdmi_in_txt = $inputstatus["txt"];
}

$temp = getTemperature();
$time = getTime();
$usb_cap = getUsbcap();
function generateRTCPStatusText($rtcp_status, $root, $img = "") {
  if ($rtcp_status == 1) {
      $rtcp_status_txt_tmp = '<label class="rtcp_sts_div"><i class="fa-regular fa-circle fa-sm" style="color: #4675d2;"></i></label><br>';
  } elseif ($rtcp_status == "--") {
      $rtcp_status_txt_tmp = '<label class="rtcp_sts_div">' . $rtcp_status . "</label><br>";
  } else {
      $rtcp_status_txt_tmp = '<label class="rtcp_sts_div"><i class="fa-solid fa-xmark fa-sm" style="color: #2c516d;"></i></label><br>';
  }
  return $img . $rtcp_status_txt_tmp;
}
?>

<script>
  var temperature = <?php echo $temp; ?>;
  var devstatus = "<?php echo $devstatus; ?>";
  $(function() {
    if (temperature >= 80) {
      $("#temperature").css("color", "red");
    }
    if (devstatus != "") {
      $("#devstatus").text(devstatus);
      $("#devstatus").removeClass("is-hidden");
    }
    if (<?php var_export((bool)$inputstatus["status"]); ?> === false) {
      $("#hdmi_in").addClass("errorMsg");
    }
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["status"]["title"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <table class="table1">
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["mode"]; ?></th>
            <td style="text-align: left;"><?php echo $modetext; ?></td>
          </tr>
          <tr>
            <th style="width:200px;">
              <label>
                <?php echo $arrLang["contents"]["status"]["run_status"]; ?>
                <?php if ($obj["mode"] == "Dec") { ?>
                  <div class="tooltip1">
                    <i class="fa-solid fa-circle-question question" style="color:white"></i>
                    <div class="description1" id="info-latency">
                      <?php echo $arrLang["info_message"]["layer_status_info"]; ?></div>
                  </div>
                <?php }; ?>
              </label>
            </th>
            <td style="text-align: left;"><?php echo $run_status_txt; ?></td>
          </tr>
          <tr>
            <th>
              <label>
                <?php echo $arrLang["contents"]["status"]["rtcp"]; ?>
                <div class="tooltip1">
                    <i class="fa-solid fa-circle-question question" style="color:white"></i>
                    <div class="description1" id="info-rtcp">
                      <?php echo $arrLang["info_message"][$rtcptext_kind]; ?></div>
                  </div>
              </label>
            </th>
            <td style="text-align: left;"><?php echo $rtcp_status_txt; ?></td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["hdmi_in"]; ?></th>
            <td style="text-align: left;">
              <div class="flex">
                <div id="hdmi_in"><?php echo $hdmi_in_txt; ?></div>
              </div>
            </td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["hdmi_out"]; ?></th>
            <td style="text-align: left;">
              <div class="flex">
                <div id="hdmi_out_status" style="margin-right: 50px;"><?php echo $hdmi_out; ?></div>
                <div id="devstatus" class="errorMsg is-hidden"></div>
              </div>
            </td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["temperature"]; ?></th>
            <td style="text-align: left;">
              <div id="temperature"><?php echo $temp; ?>℃</div>
            </td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["time"]; ?></th>
            <td style="text-align: left;"><?php echo $time; ?></td>
          </tr>
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["status"]["storage_percent"]; ?></th>
            <td style="text-align: left;"><?php echo $usb_cap; ?></td>
          </tr>
        </table>
      </div>
</body>

</html>