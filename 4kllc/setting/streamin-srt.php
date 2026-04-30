<?php
include_once '../header.php';
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_dec_srt.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_dec_srt.js') . $obj["version"]; ?>"></script>
<script>
  var id = window.parent.selectid;
  var layer = window.parent.selectlayer;
  var settingUrl = '<?php echo $root; ?>/function/ajaxDecSrtSetting.php';
  var show_pattern = "1";
  if (layer > 0) {
    show_pattern = "4";
  }
  $(function() {
    if (window.parent.isRun_settingid && id == "<?php echo $obj["Dec"]["active_id"] ?>") {
      $("#save").prop("disabled", true);
    }
    $("#id_text").append(id);
    $("#layername").children("img").attr("src", "<?php echo $root; ?>/image/view_" + layer + ".png");
    if (layer <= 1) {
      for (value of arrACodec["value"]) {
        if ($("#a_codec option[value=" + value["cd"] + "]").length == 0) {
          $("#a_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>").change();
        }
      }
      $("#a_codec option[value=" + arrACodec["default"]["cd"] + "]").attr('selected', 'selected').change();
    } else {
      if ($('#a_codec option[value="none"]').length == 0) {
        $("#a_codec").append('$<option value="none">' + arrLangCommon["none"] + '</option>');
      }
      $("#a_codec option[value='none']").attr('selected', 'selected').change();
    }
    getData("", id);
    parent.removeLoading();
    $($(parent.iframe.parentNode).find(".modaal-container")).height($(this.body).height());
  });
</script>
</head>

<body style="overflow: auto;">
  <div class="modal-header setting_page_title">
    <h5 class="modal-title" id="modalTitle">
      <div style="display:flex;justify-content: flex-start;">
        <div class="sub_category">SRT </div>
        <div class="sub_category"><?php echo $arrLang["contents"]["streamin"]["client"]; ?></div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
      </div>
    </h5>
    <button type="button" class="modaal-close inline_close" style="border:none;top:0px;" data-iframe="srt" data-bs-dismiss="modal" aria-label="Close"><span>Close</span></button>
  </div>
  <div id="errorMsg" class="errorMsg is-hidden"></div>
  <form name="basic" id="basic" method="post">
    <input type="hidden" name="id" value="">
    <input type="hidden" name="layerid" value="">
    <input type="hidden" name="settingType">
    <div class="modal-body">
      <div id="basicArea">
        <div class="flex">
          <div class="layer_view">
            <div style="margin-right:5px;"><?php echo $arrLang["contents"]["common"]["select"]; ?></div>
            <div style="margin-right:15px;" id="id_text">ID :</div>
          </div>
          <div id="layername" style="margin-left:20px;">
            <img src="" width="100%" height="100%">
          </div>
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
                <input required class="form-control-sm widIpDomain inText ttip" type="text" name="ip" id="ip" oninput="ipdomainInput(this);" placeholder="192.168.25.90" maxlength="32">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
              <div class="col-sm">
                <input required class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="7010" value="" id="port" name="port">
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
              <div class="valtxt" id="passinfo"></div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label" name="jitter">
                <?php echo $arrLang["contents"]["streamin-srt"]["jitter"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["srt_clt_latency"]; ?></div>
                </div>
              </label>
              <div class="col-sm-3">
                <select id="jitter" name="jitter" required></select>
              </div>
            </div>
          </div>
          <div class="input_category"><?php echo $arrLang["contents"]["streamin"]["vcoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["codec"]; ?></label>
              <div class="col-sm-3">
                <select id="v_codec" name="v_codec"></select>
              </div>
            </div>
          </div>
          <div class="input_category"><?php echo $arrLang["contents"]["streamin"]["acoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["codec"]; ?></label>
              <div class="col-sm-3"><select id="a_codec" name="a_codec"></select></div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label" name="audio_sync"><?php echo $arrLang["contents"]["streamin-srt"]["audio_sync"]; ?></label>
              <div class="col-sm-3">
                <select id="audio_sync" name="audio_sync" required>
                  <option value="on">ON</option>
                  <option value="off">OFF</option>
                </select>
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