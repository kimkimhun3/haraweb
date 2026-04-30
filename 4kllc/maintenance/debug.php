<?php
include_once '../header.php';
if (GetAuthType() == "user") {
  echo "<script>top.location.href='/';</script>";
  die();
}
$mode = $obj["mode"];
if ($mode == "Enc") {
  $inputInfo = getDevCtl(1);
  if (!$inputInfo["status"]) {
    $inputInfo["fps"] = "auto";
  }
  $dmc = getsetDMCctl("");
  $isP2PRun = $dmc["set"];
}
$isRun = checkStatus("");
$ssh = 1;
if ($obj["debug"]["ssh"]) {
  $ssh = 0;
}

?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_update.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_update.js').$obj["version"] ; ?>"></script>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_debug.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_debug.js').$obj["version"] ; ?>"></script>
<script>
  var isRun = <?php var_export((bool)$isRun); ?>;
  var settingUrl = '<?php echo $root; ?>/function/ajaxDebug.php';
  var startbit = 25000;
  var startfps = 60;
  <?php if ($mode == "Enc") { ?>
  var isP2PRun = <?php var_export((bool)$isP2PRun); ?>;
  <?php }; ?>
  $(function() {
    $("input[name='ssh_use']:eq(<?php echo $ssh; ?>)").prop('checked', true);
    <?php if ($mode == "Enc") { ?>
      let myarrFps;
      if (typeof arrFps_<?php echo $inputInfo["fps"]; ?> === 'undefined') {
        $("#disperror").removeClass("is-hidden");
        myarrFps = arrFps_auto;
      } else {
        myarrFps = arrFps_<?php echo $inputInfo["fps"]; ?>;
      }
      for (value of myarrFps["value"]) {
        $("#v_framerate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      if($("#v_framerate option[value='"+myarrFps["default"]["cd"]+"']").length > 0){
        $("#v_framerate").val(myarrFps["default"]["cd"]).change();
      }
      setDataDmc(<?php echo json_encode($dmc); ?>);
    <?php }; ?>
    parent.removeLoading();
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents" style="min-width:920px;">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["debug"]["debug"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div class="setting_area">
          <?php if ($mode == "Enc") { ?>
            <div class="input_category">
              <div><?php echo $arrLang["contents"]["debug"]["dynamic_ctl"]; ?></div>
            </div>
            <div class="input_parent_area waku">
              <form name="dynamic_ctl_param" id="dynamic_ctl_param" method="post">
                <input type="hidden" name="dmcctl">
                <div class="input_middle_category flex">
                  <div style="width:80%;">ROI</div>
                  <input type="radio" value="roi" id="roi" name="type" checked>
                </div>
                <div style="width:calc(100% - 100px);margin-left:100px;">
                  <?php for ($i = 1; $i < 4; $i++) { ?>
                    <div class="form-group form-row">
                      <div style="width:150px;">
                        <label class="control-label" style="text-align:right;"><?php echo $arrLang["contents"]["debug"]["region"]; ?></label>
                        <label><?php echo $i; ?></label>
                      </div>
                      <div style="width:20px;"><input type="checkbox" value="<?php echo $i; ?>" name="roi_data[]" id="roi_data<?php echo $i; ?>" data-isset="false"></div>
                      <div style="width:110px;">
                        <select id="region_<?php echo $i; ?>" name="region_<?php echo $i; ?>" style="width:100px;" class="is-readonly">
                          <option value="0">0</option>
                          <option value="1">1</option>
                          <option value="2">2</option>
                          <option value="3">3</option>
                          <option value="4">4</option>
                          <option value="5">5</option>
                          <option value="6">6</option>
                          <option value="7">7</option>
                          <option value="8">8</option>
                        </select>
                      </div>
                      <select id="quality_<?php echo $i; ?>" name="quality_<?php echo $i; ?>" class="is-readonly">
                        <option value="1"><?php echo $arrLang["contents"]["common"]["quality_high"]; ?></option>
                        <option value="2"><?php echo $arrLang["contents"]["common"]["quality_middle"]; ?></option>
                        <option value="3"><?php echo $arrLang["contents"]["common"]["quality_low"]; ?></option>
                      </select>
                    </div>
                  <?php }; ?>
                </div>
                <div class="input_middle_category flex" style="margin-top: 30px;">
                  <div style="width:80%;"><?php echo $arrLang["contents"]["debug"]["video_dynamic_change"]; ?></div>
                  <input type="radio" value="video" id="video" name="type">
                </div>
                <div class="errorMsg is-hidden" id="disperror"><?php echo $arrLang["message"]["resolution_notfound"]; ?></div>
                <div style="width:100%;margin-left:100px;">
                  <div class="form-group form-row">
                    <label class="control-label" style="width:150px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></label>
                    <div style="width:20px;"><input type="checkbox" value="bit" name="video_data[]" id="video_data_bit" data-isset="false"></div>
                    <div>
                      <input class="inText ttip is-readonly" type="text" value="" oninput="value = onlyNumber(value)" style="width:100px;" id="v_bitrate" name="v_bitrate" placeholder="40-25000">
                      <div class="tooltip4kllc">40-25000</div>
                    </div>
                  </div>
                  <div class="form-group form-row">
                    <label class="control-label" style="width:150px;"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></label>
                    <div style="width:20px;"><input type="checkbox" value="fps" name="video_data[]" id="video_data_fps" data-isset="false"></div>
                    <div id="framediv">
                      <select id="v_framerate" name="v_framerate" class="is-readonly" style="width:100px;"></select>
                    </div>
                  </div>
                </div>
                <div style="width:100%;text-align:center;margin-top:20px;"><button type="button" class="btn btn1 btn-primary" name="dmc_param_button" id="dmc_param_button" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["setting"]; ?></button></div>
            </div>
            </form>
          <?php }; ?>
          <form name="threshold_form" id="threshold_form" method="post">
            <div class="input_category" style="display: flex;justify-content:space-between;align-items:center;margin-top:10px;">
              <div><?php echo $arrLang["contents"]["debug"]["threshold_write"]; ?></div>
              <div>
                <button type="button" class="btn btn1 btn-primary" name="thresh_read" style="width: 100px;" value="read"><?php echo $arrLang["contents"]["common"]["read"]; ?></button>
                <button type="button" class="btn btn1 btn-primary" name="thresh_setting" style="width: 100px;" value="setting"><?php echo $arrLang["contents"]["common"]["setting"]; ?></button>
                <button type="button" class="btn btn1 btn-primary" name="thresh_delete" style="width: 100px;" value="delete"><?php echo $arrLang["contents"]["common"]["delete"]; ?></button>
              </div>
            </div>
            <div class="input_parent_area waku">
              <div class="form-group form-row">
                <label style="margin-left:100px;width: 150px;" class="control-label"><?php echo $arrLang["contents"]["debug"]["data"]; ?></label>
                <div style="width:400px;"><input class="form-control-sm inText" type="text" name="threshold" id="threshold" value="" placeholder="xx,xx,xx"></div>
              </div>
            </div>
          </form>
          <form name="ssh_form" id="ssh_form" method="post">
            <div class="input_category" style="display: flex;justify-content:space-between;align-items:center;margin-top:10px;">
              <div><?php echo $arrLang["contents"]["debug"]["ssh_server"]; ?></div>
              <div><button type="button" class="btn btn1 btn-primary" name="setting" style="width: 100px;"><?php echo $arrLang["contents"]["common"]["setting"]; ?></button></div>
            </div>
            <div class="input_parent_area waku">
              <div class="form-group form-row">
                <div style="width: 250px;"></div>
                <div style="display:flex;align-items:center;margin-top:10px;">
                  <input type="radio" name="ssh_use" class="form-check" style="margin-right: 5px;" value="on">
                  <label for="ssh_use" class="form-check-label" name="use" value="on" style="margin-right: 15px;"><?php echo $arrLang["contents"]["debug"]["use"]; ?></label>
                  <input type="radio" name="ssh_use" class="form-check" style="margin-right: 5px;" value="off">
                  <label for="ssh_use" class="form-check-label" name="nouse"><?php echo $arrLang["contents"]["debug"]["nouse"]; ?></label>
                </div>
              </div>
            </div>
          </form>


          <div class="input_category" style="display: flex;justify-content:space-between;align-items:center;margin-top:10px;">
            <div><?php echo $arrLang["contents"]["debug"]["boot_update"]; ?></div>
          </div>
          <div class="input_parent_area waku">
            <div class="contentArea">
              <form name="bootupdate" id="update">
                <input type="hidden" name="debug">
                <input type="hidden" name="MAX_FILE_SIZE" value="367001600" />
                <table class="table1">
                  <tr>
                    <th style="width:200px;"><?php echo $arrLang["contents"]["update"]["fileselect"]; ?></th>
                    <td>
                      <div class="form-group form-row fileselect">
                        <label class="input-group-btn">
                          <span class="btn btn1 btn-secondary btn-sm choose"><?php echo $arrLang["contents"]["common"]["choose"]; ?></span>
                          <input type="file" style="display:none;" name="selectfiles[]" id="selectfile" multiple />
                        </label>
                        <input type="text" class="form-control form-control-sm" readonly="" id="filetext" style="width:70%;">
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <th><?php echo $arrLang["contents"]["update"]["upload_status"]; ?></th>
                    <td style="text-align: left;">
                      <progress value="0" id="prog" max=100 style="width: 80%;"></progress>(<span id="pv" style="color:#00b200">0%</span>)
                    </td>
                  </tr>
                  <tr>
                    <th><?php echo $arrLang["contents"]["update"]["update_status"]; ?></th>
                    <td style="text-align: left;">
                      <progress value="0" id="prog2" max=100 style="width: 80%;"></progress>(<span id="pv2" style="color:#00b200">0%</span>)
                    </td>
                  </tr>
                </table>
                <div style="width:100%;text-align:center;margin-top:20px;"><button type="submit" class="btn btn300 btn-primary" name="button" id="upload" style="width: 300px;" disabled><?php echo $arrLang["contents"]["update"]["button"]; ?></button></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div id="msg_dialog">
    <span class="ui-helper-hidden-accessible"><input type="image" /></span>
    <div></div>
  </div>
</body>
</html>