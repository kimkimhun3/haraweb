<?php
include_once '../header.php';
$my_ip = getSettingIp();
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_dec_p2p.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_dec_p2p.js') . $obj["version"]; ?>"></script>
<script>
  var ip = "<?php echo $my_ip; ?>";
  var id = window.parent.selectid;
  var layer = window.parent.selectlayer;
  var settingUrl = '<?php echo $root; ?>/function/ajaxDecP2PSetting.php';
  var show_pattern = "1";
  var recv_ip = ["", "", "", ""];
  if (layer > 0) {
    show_pattern = "4";
  }
  $(function() {
    if (window.parent.isRun_settingid && id == "<?php echo $obj["Dec"]["active_id"] ?>") {
      $("#save").prop("disabled", true);
    }
    $("#id_text").append(id);
    $("#layername").children("img").attr("src", root + "/image/view_" + layer + ".png");
    if (layer > 0) {
      $("#sync option[value='0']").remove();
      $(".nosplit").addClass("is-hidden");
    } else {
      $(".nosplit").removeClass("is-hidden");
    }
    if (layer <= 1) {
      $.each(arrACodec["value"], function(index, value) {
        if ($("#a_codec option[value=" + value["cd"] + "]").length == 0) {
          $("#a_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>").change();
        }
      });
      $("#a_codec option[value=" + arrACodec["default"]["cd"] + "]").attr('selected', 'selected').change();
    } else {
      if ($('#a_codec option[value="none"]').length == 0) {
        $("#a_codec").append('$<option value="none">' + arrLangCommon["none"] + '</option>');
      }
      $("#a_codec option[value='none']").attr('selected', 'selected').change();
    }
    $(document).on("change", "#sync", function() {
      if ($(this).val() == 0 || $(this).val() == 1) {
        $("#info-latency").text("<?php echo $arrLang["info_message"]["p2p_dec_latency_sync"]; ?>");
      } else {
        $("#info-latency").text("<?php echo $arrLang["info_message"]["p2p_dec_latency_nosync"]; ?>");
      }
    });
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
        <div class="sub_category">P2P </div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["decoder"]; ?></div>
        <div class="sub_category"><?php echo $arrLang["contents"]["common"]["setting"]; ?></div>
      </div>
    </h5>
    <button type="button" class="modaal-close inline_close" style="border:none;top:0px;" data-iframe="p2p" data-bs-dismiss="modal" aria-label="Close"><span>Close</span></button>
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
          <div class="input_category"><?php echo $arrLang["contents"]["common"]["rcv"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row switch">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["streamin-p2p"]["streaming_switch"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["switch"]; ?></div>
                </div>
              </label>
              <div class="col-sm-8">
                <select name="switch" id="switch" style="width:200px;"></select>
              </div>
            </div>
            <div class="form-group form-row is-hidden switch_time">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["streamin-p2p"]["switch_time"]; ?>
              </label>
              <div class="col-sm">
                <input required class="form-control-sm inText ttip" type="text" name="switch_time" id="switch_time" value="" placeholder="5-30" oninput="value = onlyNumber(value)">
                <div class="tooltip4kllc">5-30</div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["streamin-p2p"]["recvstream"]; ?>1</label>
              <div class="col-sm-3">
                <input class="form-control-input" type="checkbox" id="ip_multi" name="ip_multi" value="1">
                <label class="form-check-label" for="ip_multi"><?php echo $arrLang["contents"]["common"]["multicast"]; ?></label>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                &emsp;<?php echo $arrLang["contents"]["common"]["ipaddress"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["multiip"]; ?></div>
                </div>
              </label>
              <div class="col-sm-3">
                <input required class="form-control-sm inText" type="text" name="recv_ip" id="recv_ip" value="" placeholder="" maxlength="15" oninput="ipInput(this);">
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["streamin"]["rcv_port"]; ?></label>
              <div class="col-sm">
                <input required class="form-control-sm inText ttip" type="text" name="recv_port" id="recv_port" value="" placeholder="5004" oninput="value = onlyNumber(value)">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
              </div>
            </div>
            <div class="switch_detail is-hidden">
              <hr>
              <?php for ($i = 2; $i < 5; $i++) { ?>
                <div class="form-group form-row">
                  <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["streamin-p2p"]["recvstream"] . $i; ?></label>
                  <div class="col-sm-3">
                    <input class="form-control-input" type="checkbox" id="ip_multi<?php echo $i; ?>" name="ip_multi<?php echo $i; ?>" value="<?php echo $i; ?>">
                    <label class="form-check-label" for="ip_multi"><?php echo $arrLang["contents"]["common"]["multicast"]; ?></label>
                  </div>
                </div>
                <div class="form-group form-row">
                  <label class="col-sm-4 control-label">
                    &emsp;<?php echo $arrLang["contents"]["common"]["ipaddress"]; ?>
                    <div class="tooltip1">
                      <i class="fa-solid fa-circle-question question"></i>
                      <div class="description1"><?php echo $arrLang["info_message"]["multiip"]; ?></div>
                    </div>
                  </label>
                  <div class="col-sm-3">
                    <input required class="form-control-sm inText" type="text" name="recv_ip<?php echo $i; ?>" id="recv_ip<?php echo $i; ?>" value="" placeholder="" maxlength="15" oninput="ipInput(this);">
                  </div>
                </div>
                <div class="form-group form-row">
                  <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["streamin"]["rcv_port"]; ?></label>
                  <div class="col-sm" style="position:relative;">
                    <input class="form-control-sm inText ttip" type="text" name="recv_port<?php echo $i; ?>" id="recv_port<?php echo $i; ?>" value="" placeholder="5004" oninput="value = onlyNumber(value)">
                    <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
                  </div>
                </div>
                <?php if ($i != 4) {
                  echo "<hr>";
                }; ?>
              <?php }; ?>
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
                  &emsp;<?php echo $arrLang["contents"]["common"]["audio_send"] . $arrLang["contents"]["common"]["ip_domain"]; ?>
                  <div class="tooltip1">
                    <i class="fa-solid fa-circle-question question"></i>
                    <div class="description1"><?php echo $arrLang["info_message"]["multiip"]; ?></div>
                  </div>
                </label>
                <div class="col-sm">
                  <input required class="form-control-sm widIpDomain inText ttip" type="text" name="two_way_ip" id="two_way_ip" oninput="ipdomainInput(this);" maxlength="32">
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["common"]["audio_send"] . $arrLang["contents"]["common"]["port"]; ?></label>
                <div class="col-sm" style="position: relative;">
                  <input class="inText ttip" type="text" oninput="value = onlyNumber(value)" id="two_way_port" name="two_way_port">
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
                </div>
              </div>
              <div class="form-group form-row">
                <label class="col-sm-4 control-label">&emsp;<?php echo $arrLang["contents"]["common"]["audio_send"] . $arrLang["contents"]["common"]["bitrate"]; ?></label>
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
          <div class="input_category"><?php echo $arrLang["contents"]["streamin"]["vacoding"]; ?></div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label" name="synchronization">
                <?php echo $arrLang["contents"]["streamin-p2p"]["coding_mode"]; ?>
                <i onclick="viewWindow('sync')" class="fa-solid fa-file-excel hover" style="cursor: pointer;font-size:small"></i>
              </label>
              <div class="col-sm-8">
                <select id="sync" name="sync" style="width:100%;" required>
                  <option value="0"><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func0"]; ?></option>
                  <option value="1"><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func1"]; ?></option>
                  <option value="2" selected><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func2"]; ?></option>
                </select>
              </div>
            </div>
            <div class="form-group form-row is-hidden" id="dlyrc_area">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["streamin-p2p"]["dlyrc"]; ?>
              </label>
              <div class="col-sm-3">
                <select id="dlyrc" name="dlyrc" required>
                  <option value="on">ON</option>
                  <option value="off">OFF</option>
                </select>
              </div>
            </div>
            <div class="form-group form-row" id="buffer_area">
              <label class="col-sm-4 control-label" id="label_b">
                <?php echo $arrLang["contents"]["streamin-p2p"]["buffer"]; ?>
              </label>
              <div class="col-sm-3">
                <select id="jitter" name="jitter" required></select>
              </div>
            </div>
            <div class="form-group form-row is-hidden" id="delay_time_area">
              <label class="col-sm-4 control-label" id="label_l">
                <?php echo $arrLang["contents"]["streamin-p2p"]["latetime"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["latetime"]; ?></div>
                </div>
              </label>
              <div class="col-sm-3">
                <select id="delay_time" name="delay_time" required></select>
              </div>
            </div>
            <div id="delay_time_custom_Area" class="form-group form-row is-hidden">
              <label class="col-sm-4 control-label"></label>
              <div style="width:50px;"></div>
              <div class="col-sm">
                <input class="inText ttip" style="width:100px;" type="text" oninput="value = onlyNumber(value)" id="delay_time_custom" name="delay_time_custom">
                <div class="tooltip4kllc"></div>
              </div>
            </div>
            <div class="form-group form-row" id="novideo_area">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["streamin-p2p"]["novideo"]; ?>
              </label>
              <div class="col-sm-8">
                <select id="novideo" name="novideo" style="width:100%;" required>
                  <option value=0 selected><?php echo $arrLang["contents"]["streamin-p2p"]["blueback"]; ?></option>
                  <option value=1><?php echo $arrLang["contents"]["streamin-p2p"]["lastimage"]; ?></option>
                </select>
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
        <div class="input_category">
          <div><?php echo $arrLang["contents"]["streamin-p2p"]["stream_option"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["function"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo $arrLang["info_message"]["p2p_dec_func"]; ?></div>
              </div>
            </label>
            <div class="col-sm-8">
              <select id="function" name="function" style="width:100%;" required></select>
            </div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label">
              <?php echo $arrLang["contents"]["common"]["cngc"]; ?>
              <div class="tooltip1">
                <i class="fa-solid fa-circle-question question"></i>
                <div class="description1"><?php echo str_replace('{0}', $arrLang["contents"]["common"]["encoder"], $arrLang["info_message"]["cngc"]); ?></div>
              </div>
            </label>
            <div class="col-sm-3">
              <select id="cngc" name="cngc" required>
                <option value=false>OFF</option>
                <option value=true>ON</option>
              </select>
            </div>
          </div>
          <div class="is-hidden" id="encip">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["streamin-p2p"]["encoder_ip"]; ?>
              </label>
              <div class="col-sm">
                <input class="form-control-sm widIpDomain inText ttip" type="text" name="encoder_ip" id="encoder_ip" oninput="ipdomainInput(this);" maxlength="32" placeholder="192.168.25.90">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["ip_domain"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["streamin-p2p"]["encoder_port"]; ?></label>
              <div class="col-sm">
                <input class="form-control-sm inText ttip" type="text" style="width:100px;" name="encoder_port" id="encoder_port" value="" oninput="value = onlyNumber(value)" placeholder="50004">
                <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["port_p2p"]; ?></div>
              </div>
            </div>
          </div>
          <div class="form-group form-row">
            <label class="col-sm-4 control-label" name="encryption">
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
        </div>
        <div class="input_category">
          <div><?php echo $arrLang["contents"]["streamin-p2p"]["delivery_option"]; ?></div>
        </div>
        <div class="input_parent_area">
          <div class="form-group form-row">
            <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["common"]["multicast"]; ?> TTL</label>
            <div class="col-sm" style="position: relative;">
              <input required class="inText ttip" type="text" oninput="value = onlyNumber(value)" id="ttl" name="ttl" value="1" placeholder="1-255">
              <div class="tooltip4kllc">1-255</div>
            </div>
          </div>
        </div>
        <div class="nosplit">
          <div class="input_category">
            <div><?php echo $arrLang["contents"]["common"]["record"]; ?></div>
          </div>
          <div class="input_parent_area">
            <div class="form-group form-row">
              <label class="col-sm-4 control-label">
                <?php echo $arrLang["contents"]["common"]["storage_file"]; ?>
                <div class="tooltip1">
                  <i class="fa-solid fa-circle-question question"></i>
                  <div class="description1"><?php echo $arrLang["info_message"]["storage_info_dec"]; ?></div>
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
                <div class="tooltip4kllc tooltip4kllc-bottom"><?php echo $arrLang["tooltip"]["filename"]; ?></div>
              </div>
            </div>
            <div class="form-group form-row">
              <label class="col-sm-4 control-label"><?php echo $arrLang["contents"]["streamin-p2p"]["video_storage_bit"]; ?></label>
              <div class="col-sm" style="position: relative;">
                <select id="storage_bit" name="storage_bit"></select>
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