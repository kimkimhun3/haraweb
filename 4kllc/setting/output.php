<?php
include_once '../header.php';
//Get a Status of USB Audio
$usb_status = getUsbAudio("out");
$display_setup_txt = $arrLang["contents"]["common"]["auto"];
if ($obj[$obj["mode"]]["display_setup"] != "auto") {
  $display_setup_txt = $obj[$obj["mode"]]["display_setup"];
}

$isRun = checkStatus("");
$moniList = getMonilist();
$moniSts = getMonists()[0];
$audio_volume = 100;
$backcolor = 1;
$resize = "true";
$max_display = "1920x1080";
if (array_key_exists('audio_volume', $obj["Dec"])) {
  $audio_volume = $obj["Dec"]["audio_volume"];
}
if (array_key_exists("backcolor", $obj["Dec"])) {
  $backcolor = $obj["Dec"]["backcolor"];
}
if (array_key_exists("resize", $obj["Dec"])) {
  if(!$obj["Dec"]["resize"]){
    $resize = "false";
  }
}
if (array_key_exists("max_display", $obj["Dec"])) {
  $max_display = $obj["Dec"]["max_display"];
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_output.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_output.js') . $obj["version"]; ?>"></script>
<script>
  var isRun = <?php var_export((bool)$isRun); ?>;
  var usb_status = <?php var_export((bool)$usb_status); ?>;
  var settingUrl = '<?php echo $root; ?>/function/ajaxOutputSetting.php';
  var isHdmiOn = <?php var_export((bool)$moniSts); ?>;
  $(function() {
    if (isRun) {
      btnabled(true, "#displistbtn");
    }
    $('input[name="output_id"]').val(["<?php echo $obj["Dec"]["output_id"]; ?>"]);
    $("#audio_volume").val("<?php echo $audio_volume; ?>");
    $("#backcolor").val("<?php echo $backcolor; ?>");
    $("#display_setup").append($('<option>').html("<?php echo $display_setup_txt; ?>").val("<?php echo $obj[$obj["mode"]]["display_setup"]; ?>"));
    $("#resize").val("<?php echo $resize; ?>").change();
    $("#max_display").val("<?php echo $max_display; ?>");
    const inputElem = document.getElementById('audio_volume');
    const setCurrentValue = (val) => {
      $("#volume").text(val);
      var slider_width = $("#audio_volume").prop("offsetWidth") - 20;
      var left = (slider_width / 200 * val);
      $("#volume").css("left", left);
    }
    const rangeOnChange = (e) => {
      setCurrentValue(e.target.value);
    }
    // 変更に合わせてイベントを発火する
    inputElem.addEventListener('input', rangeOnChange);
    // ページ読み込み時の値をセット
    setCurrentValue(inputElem.value);
    <?php if (!$moniSts) { ?>
      $("#detectionArea").removeClass("is-hidden");
    <?php } ?>
    <?php if ($moniList[0]) { ?>
      $("select[name='monilist']").removeClass("is-hidden");
      $("select[name='monilist']").append($('<option>').html("---select---").val(""));
      $("select[name='monilist']").append($('<option>').html("<?php echo $arrLang["contents"]["common"]["auto"]; ?>").val("auto"));
      $.each(<?php echo json_encode($moniList[1]); ?>, function(index, moni) {
        $("select[name='monilist']").append($('<option>').html(moni).val(moni));
      });
    <?php } else { ?>
      $("select[name='monilist']").addClass("is-hidden");
      $("#moni_ng").removeClass("is-hidden");
    <?php } ?>

    if ("<?php echo $obj["Dec"]["output_id"]; ?>" == "2" && usb_status === false) {
      viewUsbMsg(false);
    }
    parent.removeLoading();
  });
</script>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents" style="min-width:740px;">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["output"]["output_setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div id="errmsg" class="errorMsg is-hidden" style="padding:5px;"></div>
        <form id="output" method="post">
          <table class="table1">
            <tr id="detectionArea" class="is-hidden">
              <th style="width:200px;"><?php echo $arrLang["contents"]["output"]["detection"]; ?></th>
              <td>
                <div id="detection" style="text-align: left;" class="errorMsg"><?php echo $arrLang["message"]["hdmi_out_faile"]; ?></div>
              </td>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["output"]["video_audio_source"]; ?></th>
                <td style="text-align: left;">
                  <div class="form-check" style="margin-right: 50px;">
                    <input type="radio" class="form-check-input" name="output_id" id="hdmi" value="1">
                    <label class="form-check-label" for="hdmi">HDMI / HDMI</label>
                  </div>
                  <div class="form-check" id="device_usb">
                    <input type="radio" class="form-check-input" name="output_id" id="usb" value="2">
                    <label class="form-check-label" for="usb">HDMI / USB</label>
                  </div>
                </td>
              </div>
            </tr>
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["audio_volume"]; ?></th>
              <td style="text-align: left;">
                <div class="tooltip_volume">
                  <div class="description_volume" id="volume"></div>
                </div>
                <div>
                  <input style="margin-left:10px;width: 50%;" type="range" id="audio_volume" name="audio_volume" min="0" max="200" step="10" class="volume">
                </div>
                <div style="margin-left:10px;width:calc(50% + 20px);display:flex;justify-content:space-between;">
                  <div>0%</div>
                  <div>100%</div>
                  <div>200%</div>
                </div>
              </td>
            </tr>
            <tr>
              <th><?php echo $arrLang["contents"]["output"]["display_setup"]; ?></th>
              <td style="text-align: left;">
                <div style="margin-bottom:5px;">
                  <label style="width:120px;"><?php echo $arrLang["contents"]["output"]["settingdata"]; ?></label>
                  <select style="width: 180px;" name="display_setup" id="display_setup"></select>
                </div>
                <div>
                  <label style="width:120px;"><?php echo $arrLang["contents"]["output"]["monitor_available_list"]; ?></label>
                  <select class="is-hidden" style="width: 180px;" name="monilist" id="monilist"></select>
                  <labael class="is-hidden" id="moni_ng">--</label>
                </div>
              </td>
            </tr>
            <tr>
              <th><?php echo $arrLang["contents"]["output"]["monitor_detect"]; ?></th>
              <td style="text-align: left;">
                <button name="displistbtn" type="button" id="displistbtn" class="btn btn-primary btn-sm" style="width:200px;"><?php echo $arrLang["contents"]["output"]["monitor_list"]; ?></button>
              </td>
            </tr>
            <tr>
              <th><?php echo $arrLang["contents"]["output"]["backcolor"]; ?></th>
              <td style="text-align: left;">
                <select name="backcolor" id="backcolor" style="width: 100px;">
                  <option value="1"><?php echo $arrLang["contents"]["output"]["color_blue"]; ?></option>
                  <option value="2"><?php echo $arrLang["contents"]["output"]["color_black"]; ?></option>
                </select>
              </td>
            </tr>
            <tr>
              <th>
                <?php echo $arrLang["contents"]["output"]["resize"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question" style="color:white"></i>
                  <div class="description1" id="info-latency"><?php echo $arrLang["info_message"]["resize"]; ?></div>
                </div>
              </th>
              <td style="text-align: left;">
                <select name="resize" id="resize" style="width: 100px;">
                  <option value="true" selected>ON</option>
                  <option value="false">OFF</option>
                </select>
              </td>
            </tr>
            <tr id="max_display_area" class="is-hidden">
              <th>
                <?php echo $arrLang["contents"]["output"]["max_display"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question" style="color:white"></i>
                  <div class="description1" id="info-latency"><?php echo $arrLang["info_message"]["max_display"]; ?></div>
                </div>
              </th>
              <td style="text-align: left;">
                <select name="max_display" id="max_display" style="width: 150px;"></select>
              </td>
            </tr>
          </table>
          <div style="width:100%;text-align:center;margin-top:20px;"><button type="button" class="btn btn300 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
        </form>
      </div>
    </div>
  </div>
  <div id="monilist_dialog" style="display: none;">
    <p></p>
  </div>
</body>

</html>