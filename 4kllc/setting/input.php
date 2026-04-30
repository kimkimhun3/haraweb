<?php
include_once '../header.php';
//Get a Status of USB Audio
$usb_status = getUsbAudio("in");
$moniSts = getDevCtl()["status"];
$isRun = checkStatus("");
$audio_volume = 100;
if (array_key_exists('audio_volume', $obj["Enc"]) && numberCheck($obj["Enc"]["audio_volume"],0,200)) {
  $audio_volume = $obj["Enc"]["audio_volume"];
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_input.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_input.js').$obj["version"]; ?>"></script>
<script>
  var isRun = <?php var_export((bool)$isRun); ?>;
  var usb_status = <?php var_export((bool)$usb_status); ?>;
  var settingUrl = '<?php echo $root; ?>/function/ajaxInputSetting.php';
  $(function() {
    <?php if (!$moniSts) { ?>
      $("#detectionArea").removeClass("is-hidden");
    <?php } ?>
    <?php if ($obj["Enc"]["input_id"] == 2 && !$usb_status) { ?>
      viewUsbMsg(false);
    <?php } ?>
    $('input[name="input_id"]').val(["<?php echo $obj["Enc"]["input_id"]; ?>"]);
    $("#audio_volume").val("<?php echo $audio_volume; ?>");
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
    setCurrentValue(inputElem.value);
    parent.removeLoading();
  });
</script>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["input"]["input_setting"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <form id="input" method="post">
          <table class="table1">
            <tr id="detectionArea" class="is-hidden">
              <th style="width:200px;"><?php echo $arrLang["contents"]["input"]["detection"]; ?></th>
              <td>
                <div id="detection" style="text-align: left;" class="errorMsg"><?php echo $arrLang["message"]["resolution_notfound"]; ?></div>
              </td>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["input"]["video_audio_source"]; ?></th>
                <td style="text-align: left;">
                  <div class="form-check" style="margin-right: 50px;">
                    <input type="radio" class="form-check-input" name="input_id" id="hdmi" value="1">
                    <label class="form-check-label" for="hdmi">HDMI / HDMI</label>
                  </div>
                  <div class="form-check" id="device_usb">
                    <input type="radio" class="form-check-input" name="input_id" id="usb" value="2">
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
          </table>
          <div style="width:100%;text-align:center;margin-top:20px;"><button type="button" class="btn btn1 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>