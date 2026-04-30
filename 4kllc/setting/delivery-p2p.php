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
$my_ip = getSettingIp();
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_enc_p2p.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_enc_p2p.js') . $obj["version"]; ?>"></script>
<script>
  var ip = "<?php echo $my_ip; ?>";
  var id = window.parent.selectid;
  var settingUrl = '<?php echo $root; ?>/function/ajaxEncP2PSetting.php';
  var inputInfo = <?php echo json_encode($inputInfo); ?>;
  var two_way_ip = "";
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
      if(value["cd"].indexOf("/") >= 0){
        $("#v_framerate").append('<option value="' + value["cd"] + '" class="sfps">' + value["label"] + "</option>");
      }else{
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
        <div class="sub_category" name="p2pencoder">P2P </div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["encoder"]; ?></div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
      </div>
    </h5>
    <button type="button" class="modaal-close inline_close" style="border:none;top:0px;" data-iframe="p2p" data-bs-dismiss="modal" aria-label="Close"><span>Close</span></button>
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
          <div class="input_category"><?php echo $arrLang["contents"]["common"]["dst"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["common"]["ip_domain"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["multiipdomain"]; ?></div>
                </div>
              </label>
              <div class="col-sm">
                <input required class="form-control-sm widIpDomain inText ttip" type="text" name="ip1_ipaddress" id="ip1_ipaddress" oninput="ipdomainInput(this);" placeholder="192.168.25.89" maxlength="32">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["port"]; ?></label>
              <div class="col-sm">
                <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="5004" value="" id="ip1_dport" name="ip1_dport">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery"]["delivery_format"]; ?></label>
              <div class="col-sm-3">
                <select id="format" name="format">
                  <option value="rtp">RTP</option>
                  <option value="ts">TS</option>
                </select>
              </div>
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
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></label>
              <div class="col-sm" id="resodiv">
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
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["common"]["framerate"]; ?>
                
                <div class="tooltip1 is-hidden for_ts">
                  <i class="fa-solid fa-circle-question question for_ts" style="display: none;"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["p2p_ts_fps"]; ?></div>
                </div>
                
                <div class="tooltip1 is-hidden for_1underfps">
                  <i class="fa-solid fa-circle-question question for_1underfps" style="display: none;"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["p2p_rtp_fps"]; ?></div>
                </div>
                
              </label>
              <div class="col-sm-3" id="framediv">
                <select id="v_framerate" name="v_framerate"></select>
              </div>
            </div>
          </div>
          <div class="input_category"><?php echo $arrLang["contents"]["delivery"]["acoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["common"]["codec"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question" style="display: none;"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["p2p_acodec"]; ?></div>
                </div>
              </label>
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
            <div class="form-group form-row for_rtp">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["two_way_audio"]; ?></label>
              <div class="col-sm-3">
                <select name="two_way_audio" id="two_way_audio">
                  <option value="on">ON</option>
                  <option value="off" selected>OFF</option>
                </select>
              </div>
            </div>
            <div id="two_way_custom" class="is-hidden">
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">
                  &emsp;<?php echo $arrLang["contents"]["common"]["audio_recieve"] . $arrLang["contents"]["common"]["ipaddress"]; ?>
                  <div class="tooltip1">
                    <i class="fa-solid fa-circle-question question"></i>
                    <div class="description1"><?php echo $arrLang["info_message"]["multiip"]; ?></div>
                  </div>
                </label>
                <div class="col-sm-3">
                  <input class="form-control-input" type="checkbox" id="two_way_ip_multi" name="two_way_ip_multi" value="multicast">
                  <label class="form-check-label" for="two_way_ip_multi"><?php echo $arrLang["contents"]["common"]["multicast"]; ?></label>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label"></label>
                <div class="col-sm-3">
                  <input required class="form-control-sm inText" type="text" name="two_way_ip" id="two_way_ip" value="" maxlength="15" oninput="ipInput(this);">
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["common"]["audio_recieve"] . $arrLang["contents"]["common"]["port"]; ?></label>
                <div class="col-sm">
                  <input class="inText ttip" type="text" style="width:100px;" oninput="value = onlyNumber(value)" id="two_way_port" name="two_way_port">
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">
                  &emsp;<?php echo $arrLang["contents"]["common"]["latency"]; ?>
                  <div class="tooltip1">
                    <i class="fa-solid fa-circle-question question"></i>
                    <div class="description1" id="info-latency"><?php echo $arrLang["info_message"]["p2p_dec_latency_sync"]; ?></div>
                  </div>
                </label>
                <div class="col-sm-3">
                  <select id="two_way_latency" name="two_way_latency" required></select>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">
                  &emsp;<?php echo $arrLang["contents"]["common"]["audio_volume"]; ?>
                </label>
                <div class="col-sm-3">
                  <select id="two_way_volume" name="two_way_volume" required>
                    <option value="0">0</option>
                    <option value="50">50%</option>
                    <option value="100" selected>100%</option>
                    <option value="150">150%</option>
                    <option value="200">200%</option>
                  </select>
                </div>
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
        <div class="input_category"><?php echo $arrLang["contents"]["common"]["dst"]; ?></div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery-p2p"]["multiple_delivery"]; ?></label>
            <div class="col-sm"><input class="form-control-input" type="checkbox" value="true" id="multiple_delivery" name="multiple_delivery">ON</div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <span style="width:40px;">No.1&nbsp;</span>
              <span><?php echo $arrLang["contents"]["common"]["sport"]; ?></span>
            </label>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="50004" value="" id="ip1_sport" name="ip1_sport" style="width:100px;">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;"></div>
              <div><?php echo $arrLang["contents"]["delivery-p2p"]["dip"]; ?></div>
            </div>
            <div class="col-sm" id="ip1_ipaddress_copy"></div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;"></div>
              <div><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></div>
            </div>
            <div class="col-sm" id="ip1_dport_copy"></div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;">No.2&nbsp;</div>
              <div><?php echo $arrLang["contents"]["delivery-p2p"]["dip"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText widIpDomain ttip" type="text" id="ip2_ipaddress" name="ip2_ipaddress" maxlength="32" oninput="ipdomainInput(this);">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;"></div>
              <div><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" value="" style="width:100px;" id="ip2_dport" name="ip2_dport">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;">No.3&nbsp;</div>
              <div><?php echo $arrLang["contents"]["delivery-p2p"]["dip"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText widIpDomain ttip" type="text" id="ip3_ipaddress" name="ip3_ipaddress" maxlength="32" oninput="ipdomainInput(this);">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;"></div>
              <div><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" value="" style="width:100px;" id="ip3_dport" name="ip3_dport">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;">No.4&nbsp;</div>
              <div><?php echo $arrLang["contents"]["delivery-p2p"]["dip"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText widIpDomain ttip" type="text" id="ip4_ipaddress" name="ip4_ipaddress" maxlength="32" oninput="ipdomainInput(this);">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
            </div>
          </div>
          <div class="form-group form-row">
            <div class="flex col-sm-4">
              <div style="width:40px;"></div>
              <div><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></div>
            </div>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" value="" style="width:100px;" id="ip4_dport" name="ip4_dport">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
            </div>
          </div>
        </div>

        <div class="input_category">
          <div><?php echo $arrLang["contents"]["delivery-p2p"]["delivery_option"]; ?></div>
        </div>

        <div class="input_parent_area">
          <div class="form-group form-row for_rtp">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["function"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["p2p_enc_func"]; ?></div>
              </div>
            </label>
            <div class="col-sm-4">
              <select id="function" name="function" style="width:300px;" required></select>
            </div>
          </div>
          <div class="form-group form-row for_rtp">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["cngc"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo str_replace('{0}', $arrLang["contents"]["common"]["decoder"], $arrLang["info_message"]["cngc"]); ?></div>
              </div>
            </label>
            <div class="col-sm-3">
              <select id="cngc" name="cngc" required>
                <option value="off">OFF</option>
                <option value="on1">ON (<?php echo $arrLang["contents"]["delivery"]["sensitive_s"]; ?>)</option>
                <option value="on2">ON (<?php echo $arrLang["contents"]["delivery"]["sensitive_m"]; ?>)</option>
                <option value="on3">ON (<?php echo $arrLang["contents"]["delivery"]["sensitive_l"]; ?>)</option>
                <option value="on4">ON (<?php echo $arrLang["contents"]["delivery"]["sensitive_a"]; ?>)</option>
              </select>
            </div>
          </div>
          <div class="form-group form-row for_rtp">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["encryption"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["encrypt"]; ?></div>
              </div>
            </label>
            <div class="col-sm-3">
              <select id="encryption" name="encryption" required>
                <option value="off">OFF</option>
                <option value="on">ON</option>
              </select>
            </div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery-p2p"]["ip_dscp"]; ?></label>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="0-63" value="" id="ip_dscp" name="ip_dscp" required>
              <div class="tooltip4kllc">0-63</div>
            </div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["multicast"]; ?> TTL</label>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="1-255" value="1" id="ttl" name="ttl" required>
              <div class="tooltip4kllc">1-255</div>
            </div>
          </div>
        </div>
        <div class="input_category">
          <div><?php echo $arrLang["contents"]["delivery"]["vcodingop"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery"]["intra_type"]; ?></label>
            <div class="col-sm-4"><select id="intra_type" name="intra_type"></select></div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["delivery"]["min_q_value"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["minq"]; ?></div>
              </div>
            </label>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="0-51" value="" id="minq" name="minq">
              <div class="tooltip4kllc">0-51</div>
            </div>
          </div>
          <div class="form-group form-row for_rtp">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery-p2p"]["rtp_mtu"]; ?></label>
            <div class="col-sm">
              <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" placeholder="600-1400" value="" id="rtp_mtu" name="rtp_mtu">
              <div class="tooltip4kllc">600-1400</div>
            </div>
          </div>
          <div class="form-group form-row is-hidden for_ts">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery"]["ts_alignment"]; ?></label>
            <div class="col-sm-3">
              <select id="ts_alignment" name="ts_alignment" required></select>
            </div>
          </div>
          <div class="form-group form-row is-hidden for_rtp" id="intra_cycle_area">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["delivery-p2p"]["intra_cycle"]; ?></label>
            <div class="col-sm">
              <select name="intra_cycle" id="intra_cycle">
                <option value="0.5">0.5</option>
                <option value="1">1</option>
                <option value="1.5">1.5</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
              </select>
            </div>
          </div>
          <div class="form-group form-row for_rtp" id="roi_settingArea" style="margin-top:5px;">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["delivery-p2p"]["roi"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["roi"]; ?></div>
              </div>
            </label>
            <div class="col-sm-2">
              <div class="grid-container">
                <div class="grid-cell" id="roi0">0</div>
                <div class="grid-cell" id="roi1">1</div>
                <div class="grid-cell" id="roi2">2</div>
                <div class="grid-cell" id="roi3">3</div>
                <div class="grid-cell" id="roi4">4</div>
                <div class="grid-cell" id="roi5">5</div>
                <div class="grid-cell" id="roi6">6</div>
                <div class="grid-cell" id="roi7">7</div>
                <div class="grid-cell" id="roi8">8</div>
              </div>
            </div>
            <div id="qualityTop">
              <div style="height:31px;" name="qualityArea" class="is-hidden" data-area="">
                <div style="display: flex;">
                  <label><?php echo $arrLang["contents"]["delivery-p2p"]["roi_area"]; ?></label>
                  <label name="quality" style="margin-left:5px;"></label>
                  <label style="margin-left:5px;">:<?php echo $arrLang["contents"]["delivery-p2p"]["roi_quality"]; ?></label>
                  <select name="quality" style="margin-left:10px;">
                    <option value="1"><?php echo $arrLang["contents"]["common"]["quality_high"]; ?></option>
                    <option value="2"><?php echo $arrLang["contents"]["common"]["quality_middle"]; ?></option>
                    <option value="3"><?php echo $arrLang["contents"]["common"]["quality_low"]; ?></option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="input_category">
          <div><?php echo $arrLang["contents"]["common"]["record"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["storage_file"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["storage_info"]; ?></div>
              </div>
            </label>
            <div class="col-sm-3"><select id="storage_file" name="storage_file"></select></div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["storage_path"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["storage_path"]; ?></div>
              </div>
            </label>
            <div class="col-sm">
              <input class="inText ttip" type="text" style="width:70%;" id="storage_path" name="storage_path" placeholder="<?php echo $storagepath; ?>" value="" maxlength="32" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\-_.\/]/g, '')">
              <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["filename"]; ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn1 btn-secondary inline_close" data-iframe="p2p" data-dismiss="modal" name="close"><?php echo $arrLang["contents"]["common"]["close"]; ?></button>
      <button type="button" class="btn btn1 btn-primary" name="save" id="save"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
    </div>
  </form>
</body>
</html>