<?php
include_once "../header.php";
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/delivery.js?ver=<?php echo filemtime($webdirectrypath . '/js/delivery.js') . $obj["version"]; ?>"></script>
<script src="<?php echo $root; ?>/api/chart.js/dist/chart.js"></script>
<script src="<?php echo $root; ?>/api/js/luxon.min.js"></script>
<script src="<?php echo $root; ?>/api/js/chartjs-adapter-luxon.umd.js"></script>
<script src="<?php echo $root; ?>/api/js/chartjs-plugin-datalabels.js"></script>
<script src="<?php echo $root; ?>/api/js/chartjs-plugin-streaming.js"></script>

<script>
  var modalFlg = false;
  var isRun = false;
  var bittableurl = "<?php echo $root; ?>/bittable";
  var codingurl = "<?php echo $root; ?>/coding";
  var ajaxGetCngUrl = "<?php echo $root; ?>/function/ajaxGetCng.php";
  var isErrorFlg = false;
  $(function() {
    $.when(
      getData("", ""),
      getStatus()
    ).done(function() {
      parent.removeLoading();
    }).fail(function(jqXHR, textStatus, error) {
      console.log(error);
    });
  });
</script>
</head>

<body>
  <a id="iframe" tabindex="-1" href="<?php echo $root; ?>/setting/delivery-p2p.php"></a>
  <a id="iframe_rtsp" tabindex="-1" href="<?php echo $root; ?>/setting/delivery-rtsp.php"></a>
  <a id="iframe_srt" tabindex="-1" href="<?php echo $root; ?>/setting/delivery-srt.php"></a>
  <a id="iframe_webrtc" tabindex="-1" href="<?php echo $root; ?>/setting/delivery-webrtc.php"></a>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div id="id_select" style="margin-bottom:30px;">
      <div class="startactiveArea">
        <div style="width:110px;text-align:right;"><?php echo $arrLang["contents"]["common"]["startid_title"]; ?></div>
        <div style="margin-right:5px;"> : </div>
        <?php if ($obj["submode"] == "ME") { ?>
          <div class="circle-container">
            <span>1</span>
          </div>
        <?php }; ?>
        <div class="cp_ipselect cp_sl04" <?php if ($obj["submode"] == "ME") { ?>style="width:122px;" <?php }; ?>>
          <select name="start_id" id="start_id">
            <option value="0"><?php echo $arrLang["contents"]["common"]["stop"]; ?></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="21">21</option>
            <option value="22">22</option>
            <option value="31">31</option>
            <option value="32">32</option>
          </select>
        </div>
        <?php if ($obj["submode"] == "ME") { ?>
          <div class="circle-container">
            <span>2</span>
          </div>
          <div class="cp_ipselect cp_sl04" style="width:122px;">
            <select name="start_id2" id="start_id2">
              <option value="0"><?php echo $arrLang["contents"]["common"]["stop"]; ?></option>
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="11">11</option>
              <option value="12">12</option>
              <option value="21">21</option>
              <option value="22">22</option>
              <option value="31">31</option>
              <option value="32">32</option>
            </select>
          </div>
        <?php }; ?>
        <button type="button" class="btn btn1 btn-primary forme" name="save" id="start"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
      </div>
      <div class="startactiveArea">
        <div style="width:110px;text-align:right;"><?php echo $arrLang["contents"]["common"]["activeid_title"]; ?></div>
        <div style="margin-right:5px;"> : </div>
        <div class="cp_ipselect cp_sl04 <?php if ($obj["submode"] == "ME") {
                                          echo "forme_activeselectbox";
                                        }; ?>">
          <select name="active_id" id="active_id">
            <option value="">---------</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="21">21</option>
            <option value="22">22</option>
            <option value="31">31</option>
            <option value="32">32</option>
          </select>
        </div>
        <button type="button" class="btn btn1 btn-primary" name="save" id="active"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
        <button type="button" class="btn btn1 btn-secondary" name="stop" id="stop" style="margin-left:0;"><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
      </div>
    </div>

    <div class="sub_title">
      <div class="sub_category" style="width:170px;">P2P <?php echo $arrLang["contents"]["common"]["encoder"]; ?></div>
      <div class="status_title"><?php echo $arrLang["contents"]["common"]["status"]; ?></div>
      <div class="status_text" id="p2p_status"></div>
    </div>
    <div id="p2p">
      <table style="width:1560px;margin-bottom:0;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px;">ID</th>
            <th style="min-width:50px;"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:75px;"><?php echo $arrLang["contents"]["delivery"]["delivery_format"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["delivery"]["dport"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["function"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["ip_domain"]; ?></th>
          </tr>
        </thead>
        <tbody id="p2p_contents">
          <?php for ($i = 1; $i < 5; $i++) { ?>
            <tr id="data<?php echo $i; ?>">
              <td><?php echo $i; ?></td>
              <td><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>")'></i></td>
              <!--<td><img class='edit_icon iframe loginck' onclick='goSetting("<?php echo $i; ?>")' decoding="async"></td>-->
              <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>")'></i></td>
              <!--<td name="delete"><img class='del_icon iframe visibility-hidden loginck' onclick='goDelete("<?php echo $i; ?>")' decoding="async"></td>-->
              <td class="desc" name="desc"></td>
              <td name="format"></td>
              <td name="vcodec"></td>
              <td name="reso"></td>
              <td name="vbit"></td>
              <td name="frame"></td>
              <td name="dport"></td>
              <td class="none"></td>
              <td name="acodec"></td>
              <td name="abit"></td>
              <td name="sport"></td>
              <td class="none"></td>
              <td class="desc" name="function"></td>
              <td class="none"></td>
              <td class="desc" name="ip"></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
      <!--////storage put away///////////////////////////////////////////////////////////////////////////////////////////////-->
      <button name="removal" id="removal" style="width:140px;" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["common"]["storage_removal"]; ?></button>
      <button name="cngc" id="cngc" style="width:140px;" class="btn btn1 thin btn-secondary" disabled><?php echo $arrLang["contents"]["delivery"]["cngc_btn"]; ?></button>
    </div>
    <div class="sub_title">
      <div class="sub_category" style="width:170px;">RTSP<?php echo $arrLang["contents"]["common"]["server"]; ?></div>
      <div class="status_title"><?php echo $arrLang["contents"]["common"]["status"]; ?></div>
      <div class="status_text" id="rtsp_status"></div>
    </div>
    <div id="rtsp">
      <table style="width:1115px;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px">ID</th>
            <th style="min-width:50px;"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["common"]["port"]; ?></th>
          </tr>
        </thead>
        <tbody id="rtsp_contents">
          <?php for ($i = 11; $i < 13; $i++) { ?>
            <tr id="data<?php echo $i; ?>">
              <td><?php echo $i; ?></td>
              <td><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>")'></i></td>
              <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>")'></i></td>
              <!--<td><img class='edit_icon iframe loginck' onclick='goSetting("<?php echo $i; ?>")' decoding="async"></td>-->
              <!--<td name="delete"><img class='del_icon iframe visibility-hidden loginck' onclick='goDelete("<?php echo $i; ?>")' decoding="async"></td>-->
              <td class="desc" name="desc"></td>
              <td name="vcodec"></td>
              <td name="reso"></td>
              <td name="vbit"></td>
              <td name="frame"></td>
              <td class="none"></td>
              <td name="acodec"></td>
              <td name="abit"></td>
              <td class="none"></td>
              <td name="port"></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <div class="sub_title">
      <div class="sub_category" style="width:170px;">SRT<?php echo $arrLang["contents"]["common"]["server"]; ?></div>
      <div class="status_title"><?php echo $arrLang["contents"]["common"]["status"]; ?></div>
      <div class="status_text" id="srt_status"></div>
    </div>
    <div id="srt">
      <table style="width:1205px;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px">ID</th>
            <th style="min-width:50px;"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:200px;"><?php echo $arrLang["contents"]["common"]["cncturi"]; ?></th>
          </tr>
        </thead>
        <tbody id="srt_contents">
          <?php for ($i = 21; $i < 23; $i++) { ?>
            <tr id="data<?php echo $i; ?>">
              <td><?php echo $i; ?></td>
              <td><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>")'></i></td>
              <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>")'></i></td>
              <!--<td><img class='edit_icon iframe loginck' onclick='goSetting("<?php echo $i; ?>")' decoding="async"></td>-->
              <!--<td name="delete"><img class='del_icon iframe visibility-hidden loginck' onclick='goDelete("<?php echo $i; ?>")' decoding="async"></td>-->
              <td class="desc" name="desc"></td>
              <td name="vcodec"></td>
              <td name="reso"></td>
              <td name="vbit"></td>
              <td name="frame"></td>
              <td class="none"></td>
              <td name="acodec"></td>
              <td name="abit"></td>
              <td class="none"></td>
              <td class="desc" name="cncturi"></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <div class="sub_title">
      <div class="sub_category" style="width:170px;">Webrtc <?php echo $arrLang["contents"]["common"]["server"]; ?></div>
      <div class="status_title"><?php echo $arrLang["contents"]["common"]["status"]; ?></div>
      <div class="status_text" id="webrtc_status"></div>
    </div>
    <div id="webrtc">
      <table style="width:1205px;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px">ID</th>
            <th style="min-width:50px;"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th style="min-width:110px;"><?php echo $arrLang["contents"]["common"]["resolution"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["framerate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["bitrate"]; ?></th>
            <th class="none"></th>
            <th style="min-width:200px;"><?php echo $arrLang["contents"]["common"]["function"]; ?></th>
            <!-- <th style="min-width:200px;">TURN/STUN Server</th> -->
          </tr>
        </thead>
        <tbody id="webrtc_contents">
          <?php for ($i = 31; $i < 33; $i++) { ?>
            <tr id="data<?php echo $i; ?>">
              <td><?php echo $i; ?></td>
              <td><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>")'></i></td>
              <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>")'></i></td>
              <!--<td><img class='edit_icon iframe loginck' onclick='goSetting("<?php echo $i; ?>")' decoding="async"></td>-->
              <!--<td name="delete"><img class='del_icon iframe visibility-hidden loginck' onclick='goDelete("<?php echo $i; ?>")' decoding="async"></td>-->
              <td class="desc" name="desc"></td>
              <td name="vcodec"></td>
              <td name="reso"></td>
              <td name="vbit"></td>
              <td name="frame"></td>
              <td class="none"></td>
              <td name="acodec"></td>
              <td name="abit"></td>
              <td class="none"></td>
              <td class="desc" name="function"></td>
              <!-- <td class="desc" name="turn"></td> -->
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
  <div id="cngc_dialog" class="is-hidden">
    <button type="button" name="cngc_start" id="cngc_start" class="btn btn1 thin btn-secondary is-hidden"><?php echo $arrLang["contents"]["common"]["start"]; ?></button>
    <button type="button" name="cngc_stop" id="cngc_stop" class="btn btn1 thin btn-secondary is-hidden"><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
    <button type="button" name="cngc_renew" id="cngc_renew" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["delivery"]["renew"]; ?></button>
    <div id="cngc_graph_area" class="waku" style="width:1170px;">
      <div id="graph_area" style="width:1100px;" class="">
        <div class="flex" style="align-items: center;width: 1170px;justify-content: space-between;">
          <div id="info_area">
            <div class="flex" style="justify-content: space-between;">
              <div>
                <div class="maxinfo flex">
                  <div class="maxinfo_yellow"></div>
                  <label><?php echo $arrLang["contents"]["delivery"]["max_step"]; ?></label>
                </div>
                <div class="stepinfo"><?php echo $arrLang["contents"]["delivery"]["now_step"]; ?></div>
              </div>
              <div>
                <div class="flex">
                  <div class="rectangle_b"></div>
                  <label class="legend">bitrate</label>
                </div>
                <div id="y1_label">
                  <label class="y_label">Bitrate</label>
                </div>
              </div>
            </div>
          </div>
          <div id="sensitiveArea">
            <label class="legend" style="text-align:center;"><?php echo $arrLang["contents"]["delivery"]["sensitive"]; ?></label>
            <div>
              <label class="legend" id="cngc_sensitive_s"><?php echo $arrLang["contents"]["delivery"]["sensitive_s"] ?></label>
              <label> / </label>
              <label class="legend" id="cngc_sensitive_m"><?php echo $arrLang["contents"]["delivery"]["sensitive_m"] ?></label>
              <label> / </label>
              <label class="legend" id="cngc_sensitive_l"><?php echo $arrLang["contents"]["delivery"]["sensitive_l"] ?></label>
            </div>
          </div>
          <div id="cngc_stsArea">
            <div style="margin-left:15px;">
              (<label class="circle_desc_s"></label>
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_small"]; ?></label>
              <label class="circle_desc_l"></label>
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_large"]; ?></label>)
            </div>
            <div class="flex" style="height: 20px;">
              <div class="circle_normal" id="cngc_sts_p"></div>
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_sts_p"] ?>(P)</label>
            </div>
            <div class="flex" style="height: 20px;">
              <div class="circle_normal" id="cngc_sts_j"></div>
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_sts_j"] ?>(J)</label>
            </div>
            <div class="flex" style="height: 20px;">
              <div class="circle_normal" id="cngc_sts_r"></div>
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_sts_r"] ?>(R)</label>
            </div>
          </div>
          <div id="mark_area">
            <div>
              <img src="/image/point_start_s.png" style="width:16px;height:16px;">
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_outbreak_s"]; ?></label>
            </div>
            <div>
              <img src="/image/point_start_l.png" style="width:16px;height:16px;">
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_outbreak_l"]; ?></label>
            </div>
            <div>
              <img src="/image/point_end.png" style="width:16px;height:16px;">
              <label class="legend"><?php echo $arrLang["contents"]["delivery"]["cngc_release"]; ?></label>
            </div>
          </div>
          <div id="y2_legend_area">
            <div class="flex">
              <div class="rectangle_r"></div>
              <label class="legend">RTT(ms)</label>
            </div>
            <div class="flex">
              <div class="rectangle_j"></div>
              <label class="legend">jitter(ms)</label>
            </div>
            <div id="y2_label">
              <label class="y_label"><?php echo $arrLang["contents"]["delivery"]["cngc_data_time"]; ?></label>
            </div>
          </div>
        </div>
        <div style="position: relative;" class="flex">
          <div id="ylabel">
            <div id="y_6" data-val="6" class="ylabeltxt ymax" style="top:50px;"></div>
            <div id="y_5" data-val="5" class="ylabeltxt" style="top:130px;"></div>
            <div id="y_4" data-val="4" class="ylabeltxt" style="top:220px;"></div>
            <div id="y_3" data-val="3" class="ylabeltxt" style="top:300px;"></div>
            <div id="y_2" data-val="2" class="ylabeltxt" style="top:390px;"></div>
            <div id="y_1" data-val="1" class="ylabeltxt" style="top:470px;"></div>
          </div>
          <canvas id="canvas"></canvas>
        </div>
        <div class="flex" style="justify-content: space-between;">
          <div style="width:100%">
            <table class="cng_result">
              <tr>
                <th>jitter(us)</th>
                <td id="cng_data_0"></td>
                <th>RTT(ms)</th>
                <td id="cng_data_1"></td>
                <th>LOST(num)</th>
                <td id="cng_data_2"></td>
                <th>RTT-Delta(ms)</th>
                <td id="cng_data_3"></td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class='desc_tooltip'></div>
</body>
<script src="<?php echo $root; ?>/js/cngc.js?ver=<?php echo filemtime($webdirectrypath . '/js/cngc.js') . $obj["version"]; ?>"></script>

</html>