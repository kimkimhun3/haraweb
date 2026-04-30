<?php
include_once '../header.php';
$inputInfo = getDevCtl();
$reso = "";
$errmsg = $arrLang["message"]["resolution_notfound"];
if ($inputInfo["status"]) {
  $resolution = $inputInfo["txt"];
  if ($obj["submode"] == "ME" && $inputInfo["width"] == 3840 && $inputInfo["height"] == 2160 && $inputInfo["fps"] > 30) {
    $errmsg .= "($resolution)";
    $inputInfo["status"] = false;
    $inputInfo["width"] = $inputInfo["fps"] = "auto";
  } else {
    $reso = $resolution;
  }
} else {
  $inputInfo["width"] = $inputInfo["fps"] = "auto";
}
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_enc_srt.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_enc_srt.js') . $obj["version"]; ?>"></script>
<script>
  var id = window.parent.selectid;
  var settingUrl = '<?php echo $root; ?>/function/ajaxEncSrtSetting.php';
  var inputInfo = <?php echo json_encode($inputInfo); ?>;
  $(function() {
    <?php if (!$inputInfo["status"]): ?>
      $("#errorMsg").html("<?php echo $errmsg; ?>");
    <?php else: ?>
    if (typeof arrResolution_<?php echo $inputInfo["width"]; ?> === 'undefined' || typeof arrFps_<?php echo $inputInfo["fps"]; ?> === 'undefined') {
      $("#errorMsg").html(arrLangMessage["resolution_notfound"] + "(<?php echo $reso; ?>)");
    }
    <?php endif; ?>
    if($("#errorMsg").html() !== null)$("#errorMsg").removeClass("is-hidden");
    if (window.parent.isRun && id == "<?php echo $obj["Enc"]["active_id"] ?>") {
      $("#save").prop("disabled", true);
    }
    let myarrReso = arrResolution_auto;
    if (typeof arrResolution_<?php echo $inputInfo["width"]; ?> !== 'undefined') {
      myarrReso = arrResolution_<?php echo $inputInfo["width"]; ?>;
    }else{
      inputInfo["width"] = "auto";
    }
    for (value of myarrReso["value"]) {
      $("#resolution").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
    $("#resolution option[value=" + myarrReso["default"]["cd"] + "]").attr('selected', 'selected').change();

    let myarrFps = arrFps_auto;
    if (typeof arrFps_<?php echo $inputInfo["fps"]; ?> !== 'undefined') {
      myarrFps = arrFps_<?php echo $inputInfo["fps"]; ?>;
    }else{
      inputInfo["fps"] = "auto";
    }
    for (value of myarrFps["value"]) {
      if(value["cd"].indexOf("/") < 0){
        $("#v_framerate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
    }
    $("#v_framerate option[value=" + myarrFps["default"]["cd"] + "]").attr('selected', 'selected').change();
    getData("", id);
    $($(parent.iframe.parentNode).find(".modaal-container")).height($(this.body).height());
  });
</script>
</head>

<body style="overflow: auto;">
  <div class="modal-header setting_page_title">
    <h5 class="modal-title" id="modalTitle">
      <div style="display:flex;justify-content: flex-start;">
        <div class="sub_category">SRT </div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["server"]; ?></div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
      </div>
    </h5>
    <button type="button" class="modaal-close inline_close" style="border:none;top:0px;" data-iframe="srt" data-bs-dismiss="modal" aria-label="Close"><span>Close</span></button>
  </div>
  <div id="errorMsg" class="errorMsg is-hidden"></div>
  <form name="basic" id="basic" method="post">
    <input type="hidden" name="id" value="">
    <input type="hidden" name="settingType">
    <div class="modal-body">
      <div id="basicArea">
        <div class="id_view">
          <div style="margin-right:5px;"><?php echo $arrLang["contents"]["common"]["select"]; ?></div>
          <div style="margin-right:5px;" id="id_text">ID :</div>
        </div>
        <div style="display:flex;font-size:20px;">
          <div class="m5_right">1.</div>
          <div class="m5_right"><?php echo $arrLang["contents"]["common"]["basic"]; ?></div>
          <div><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
        </div>

        <div class="setting_area">
          <div class="input_parent_area" style="background-color: #efefd7;">
            <div class="form-group form-row">
              <label class="control-label"><?php echo $arrLang["contents"]["common"]["label"]; ?></label>
              <div class="col-sm"><textarea rows="1" class="form-control-sm inText desc" name="desc" id="desc" maxlength="16"></textarea></div>
            </div>
          </div>
          <div class="input_category"><?php echo $arrLang["contents"]["common"]["cnctinfo"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["cnctmode"]; ?></label>
              <div class="col-sm-3">
                <select id="cnct_mode" name="cnct_mode"></select>
              </div>
            </div>
            <div class="form-group form-row caller">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["ip_domain"]; ?></label>
              <div class="col-sm">
                <input required class="form-control-sm widIpDomain inText ttip" type="text" name="ip" id="ip" oninput="ipdomainInput(this);" placeholder="192.168.25.89" maxlength="32">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
              <div class="col-sm">
                <input required class="form-control-sm inText ttip" type="text" name="port" id="port" value="" placeholder="7010" oninput="value = onlyNumber(value)" autocomplete="port">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["aes_select"]; ?></label>
              <div class="col-sm-3">
                <select id="aes_select" name="aes_select"></select>
              </div>
            </div>
            <div class="form-group form-row aes_select">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["password"]; ?></label>
              <div class="col-sm-8 input-wrap">
                <input class="form-control-sm inText" type="password" style="width:400px;" name="password" id="password" maxlength="32" oninput="value = onlyAlphaNumber(value)" data-error_placement="#password_error" autocomplete="new-password">
                <input type="password" name="dummy" style="display:none;" disabled>
                <i class="toggle-pass fa-solid fa-eye-slash" style="right: 5px;"></i>
              </div>
            </div>
            <div class="flex">
              <div class="col-sm-4"></div>
              <label id="password_error" class="error_label"></label>
            </div>
            <div class="flex">
              <div class="col-sm-4"></div>
              <div class="col-sm valtxt" id="passinfo"></div>
            </div>
          </div>
          <div class="input_category"><?php echo $arrLang["contents"]["delivery"]["vcoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["codec"]; ?></label>
              <div class="col-sm-3">
                <select id="v_codec" name="v_codec"></select>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["delivery"]["coding_mode"]; ?>
                <i onclick="viewWindow('coding')" class="fa-solid fa-file-excel hover" style="cursor: pointer;font-size:small"></i>
              </label>
              <div class="col-sm">
                <select id="coding_mode" name="coding_mode" style="width: 440px;"></select>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label" name="resolution"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></label>
              <div class="col-sm">
                <select id="resolution" name="resolution"></select>
              </div>
            </div>
            <div id="reso_custom" class="is-hidden">
              <div class="form-group form-row">
                <label class="col-sm-4 control-label"></label>
                <div style="width:50px;text-align: right;">(W)</div>
                <div class="col-sm">
                  <input class="inText ttip" type="text" id="resolution_w" name="resolution_w" data-error_placement="#reso_w_error" oninput="value = onlyNumber(value)">
                  <div class="tooltip4kllc"></div>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label"></label>
                <div style="width:50px;text-align: right;">(H)</div>
                <div class="col-sm">
                  <input class="inText ttip" type="text" id="resolution_h" name="resolution_h" data-error_placement="#reso_h_error" oninput="value = onlyNumber(value)">
                  <div class="tooltip4kllc"></div>
                </div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></label>
              <div class="col-sm-3">
                <select id="v_bitrate" name="v_bitrate"></select>
              </div>
            </div>
            <div class="form-group form-row is-hidden" id="vbit_custom">
              <label class="col-sm-4 control-label"></label>
              <div style="width:50px;"></div>
              <div class="col-sm">
                <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" id="v_bitrate_custom" name="v_bitrate_custom">
                <div class="tooltip4kllc"></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></label>
              <div class="col-sm-3">
                <select id="v_framerate" name="v_framerate"></select>
              </div>
            </div>
          </div>

          <div class="input_category"><?php echo $arrLang["contents"]["delivery"]["acoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["codec"]; ?></label>
              <div class="col-sm-3"><select id="a_codec" name="a_codec"></select></div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></label>
              <div class="col-sm-3">
                <select id="a_bitrate" name="a_bitrate"></select>
              </div>
            </div>
            <div id="abit_custom" class="form-group form-row is-hidden">
              <label class="col-sm-4 control-label"></label>
              <div style="width:50px;"></div>
              <div class="col-sm">
                <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" id="a_bitrate_custom" name="a_bitrate_custom">
                <div class="tooltip4kllc"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
  </form>
  <div style="text-align:right;padding:10px;" id="detailbtnarea">
    <button type="button" class="btn btn150 btn-primary" name="open_detail_setting" id="detailBtn_go"><?php echo $arrLang["contents"]["common"]["open_detail_setting"]; ?></button>
    <button type="button" class="btn btn150 btn-primary" name="back_detail_setting" id="detailBtn_back"><?php echo $arrLang["contents"]["common"]["back_detail_setting"]; ?></button>
  </div>
  <!--/////////////Detail Setting Area///////////////-->
  <form name="detail" id="detail" method="post">
    <div id="detailArea" style="display:none;">
      <div style="display:flex;font-size:20px;">
        <div class="m5_right">2.</div>
        <div class="m5_right"><?php echo $arrLang["contents"]["common"]["detail"]; ?></div>
        <div><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
      </div>
      <div class="setting_area">
        <div class="input_category" style="display: flex;">
          <div><?php echo $arrLang["contents"]["delivery-srt"]["srtop"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["latency"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["srt_srv_latency"]; ?></div>
              </div>
            </label>
            <div class="col-sm-3">
              <select id="latency" name="latency" required></select>
            </div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery"]["ts_alignment"]; ?></label>
            <div class="col-sm-3">
              <select id="ts_alignment" name="ts_alignment" required>
              </select>
            </div>
          </div>
        </div>
        <div class="input_category" style="display: flex;">
          <div><?php echo $arrLang["contents"]["delivery"]["vcodingop"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label" name="intra_type"><?php echo $arrLang["contents"]["delivery"]["intra_type"]; ?></label>
            <div class="col-sm-4"><select id="intra_type" name="intra_type"></select></div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label" name="min_q_value">
              <?php echo $arrLang["contents"]["delivery"]["min_q_value"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["minq"]; ?></div>
              </div>
            </label>
            <div class="col-sm-8">
              <input class="inText ttip" placeholder="0-51" type="text" value="" oninput="value = onlyNumber(value)" id="minq" name="minq">
              <div class="tooltip4kllc">0-51</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn1 btn-secondary inline_close" data-iframe="srt" data-dismiss="modal" name="close"><?php echo $arrLang["contents"]["common"]["close"]; ?></button>
      <button type="button" class="btn btn1 btn-primary" name="save" id="save"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
    </div>
  </form>
</body>

</html>