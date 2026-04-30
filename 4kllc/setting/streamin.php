<?php
include_once '../header.php';
$selectViewNum = $obj["Dec"]["active_view"]??0;
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/streamin.js?ver=<?php echo filemtime($webdirectrypath . '/js/streamin.js') . $obj["version"]; ?>"></script>
<script>
  var modalFlg = false;
  var selectid = "1";
  var selectlayer = "1"
  var isRun = false;
  var isRun_settingid = false;
  var activeId = 0;
  var syncurl = "<?php echo $root; ?>/sync";
  var my_ip = "<?php echo $obj["Dec"]["network"]["my_ip"]; ?>";
  var ip_auto_select = "<?php echo $obj["Dec"]["network"]["ip_auto_select"]; ?>";
  var settingData;
  var statusData;
  var selectViewNum = <?php echo $selectViewNum; ?>;
  $(function() {
    $.when(
      getData("", ""),
      getStatus()
    ).done(function(jqXHR, textStatus, error) {
      //getData("", "");
      parent.removeLoading();
      if(selectViewNum > 0){
        $('#selectView_dialog').dialog('open');
      }
    }).fail(function(jqXHR, textStatus, error) {
      console.log(error);
    });
  });
</script>
</head>

<body>
  <a id="iframe" href="<?php echo $root; ?>/setting/streamin-p2p.php" style="display:none;"></a>
  <a id="iframe_srt" href="<?php echo $root; ?>/setting/streamin-srt.php" style="display:none;"></a>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div id="id_select" style="margin-bottom:20px;">
      <div class="startactiveArea">
        <div style="width:110px;text-align:right;"><?php echo $arrLang["contents"]["common"]["startid_title"]; ?></div>
        <div style="margin-right:5px;"> : </div>
        <div class="cp_ipselect cp_sl04">
          <select name="start_id" id="start_id">
            <option value="0"><?php echo $arrLang["contents"]["common"]["stop"]; ?></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="21">21</option>
            <option value="22">22</option>
          </select>
        </div>
        <button type="button" class="btn btn1 btn-primary" name="save" id="start"><?php echo $arrLang["contents"]["common"]["save"]; ?></button>
      </div>
      <div class="startactiveArea">
        <div style="width:110px;text-align:right;"><?php echo $arrLang["contents"]["common"]["activeid_title"]; ?></div>
        <div style="margin-right:5px;"> : </div>
        <div class="cp_ipselect cp_sl04">
          <select name="active_id" id="active_id">
            <option value="">---------</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="21">21</option>
            <option value="22">22</option>
          </select>
        </div>
        <button type="button" class="btn btn1 btn-primary" name="save" id="active"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
        <button type="button" class="btn btn1 btn-secondary" name="stop" id="stop" style="margin-left:0;"><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
      </div>
    </div>

    <div class="sub_title">
      <div class="sub_category" name="p2pencoder">P2P </div>
      <div class="sub_category" style="margin-right:100px;"><?php echo $arrLang["contents"]["common"]["decoder"]; ?></div>
    </div>
    <div id="p2p">
      <!--<table style="width: 1527px;margin-bottom:0;" class="table table-bordered">-->
      <table style="width: 1431px;margin-bottom:0;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px;">ID</th>
            <th style="min-width:80px;"><?php echo $arrLang["contents"]["streamin"]["split_view"]; ?></th>
            <!--<th style="min-width:80px;"><?php echo $arrLang["contents"]["streamin"]["streaming_switch"]; ?></tH>-->
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["layer"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["streamin"]["rcv_port"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th style="min-width:120px;"><?php echo $arrLang["contents"]["streamin"]["rcv_port"]; ?></th>
            <th class="none"></th>
            <th style="min-width:120px;"><?php echo $arrLang["contents"]["common"]["ipaddress"]; ?></th>
            <th class="none"></th>
            <th style="min-width:130px;"><?php echo $arrLang["contents"]["common"]["function"]; ?></th>
            <th class="none"></th>
            <th style="min-width:240px;"><?php echo $arrLang["contents"]["common"]["status"]; ?></th>
          </tr>
        </thead>
        <tbody id="p2p_contents">
          <?php
          for ($i = 1; $i < 5; $i++) {
            for ($j = 0; $j < 5; $j++) {
              $classtxt = "";
              if (($i < 4 && $j > 0 && $j < 4) || ($i == 4 && $j < 4 && $j > 0)) {
                $classtxt = "class='bottomnoborder'";
              } else {
                $classtxt = "class='topnoborder'";
              }
          ?>
              <tr id="<?php echo $i; ?>-<?php echo $j; ?>" style="display:none;">
                <td name="id" <?php echo $classtxt; ?>>
                  <?php if ($j == 0 || $j == 1) {; ?>
                    <?php echo $i; ?>
                  <?php }; ?>
                </td>
                <td name="type" <?php echo $classtxt; ?>>
                  <?php if ($j == 0 || $j == 1) {; ?>
                    <input name="splitchange" type="checkbox" value="on" class="loginck">
                  <?php }; ?>
                </td><!--
                <td name="switch" <?php echo $classtxt; ?>>
                  <?php if ($j == 0 || $j == 1) {; ?>
                    <input name="switchchange" type="checkbox" value="on" class="loginck">
                  <?php }; ?>
                </td>-->
                <td name="layer">
                  <img src="<?php echo $root; ?>/image/view_<?php echo $j; ?>.png" width="65%">
                </td>
                <td name="edit"><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>","<?php echo $j; ?>")'></i></td>
                <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>","<?php echo $j; ?>")'></i></td>
                <td class="desc" name="desc"></td>
                <td name="vcodec"></td>
                <td name="recv_port"></td>
                <td class="none"></td>
                <td name="acodec"></td>
                <td name="recv_port2"></td>
                <td class="none"></td>
                <td name="recv_ip"></td>
                <td class="none"></td>
                <td class="desc" name="function"></td>
                <td class="none"></td>
                <td class="desc" name="status_txt"></td>
              </tr>
            <?php } ?>
          <?php } ?>
        </tbody>
      </table>
      <div class="flex">
        <button name="removal" id="removal" style="width:140px;" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["common"]["storage_removal"];?></button>
        <button name="switch" id="switch" style="width:140px;" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["streamin"]["streaming_switch"];?></button>
        <button name="selectView_p2p" style="width:180px;" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["streamin"]["selectView"];?></button>
      </div>
    </div>
    <div class="sub_title">
      <div class="sub_category">SRT </div>
      <div class="sub_category" style="margin-right:100px;"><?php echo $arrLang["contents"]["streamin"]["client"]; ?></div>
    </div>
    <div id="srt">
      <table style="width: 1126px;margin-bottom:0;" class="table table-bordered">
        <thead>
          <tr>
            <th style="min-width:40px">ID</th>
            <th style="min-width:80px;"><?php echo $arrLang["contents"]["streamin"]["split_view"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["layer"]; ?></th>
            <th style="min-width:60px"><?php echo $arrLang["contents"]["common"]["edit"]; ?></th>
            <th style="min-width:60px;"><?php echo $arrLang["contents"]["common"]["delete"]; ?></th>
            <th style="min-width:100px;"><?php echo $arrLang["contents"]["common"]["label"]; ?></th>
            <th style="min-width:125px;"><?php echo $arrLang["contents"]["common"]["vcodec"]; ?></th>
            <th class="none"></th>
            <th style="min-width:120px;"><?php echo $arrLang["contents"]["common"]["acodec"]; ?></th>
            <th class="none"></th>
            <th style="min-width:200px;"><?php echo $arrLang["contents"]["common"]["cncturi"]; ?></th>
            <th class="none"></th>
            <th style="min-width:250px;"><?php echo $arrLang["contents"]["common"]["status"]; ?></th>
          </tr>
        </thead>
        <tbody id="srt_contents">
          <?php
          for ($i = 21; $i < 23; $i++) {
            for ($j = 0; $j < 5; $j++) {
              $classtxt = "";
              if (($i < 22 && $j > 0 && $j < 4) || ($i == 22 && $j < 4 && $j > 0)) {
                $classtxt = "class='bottomnoborder'";
              } else {
                $classtxt = "class='topnoborder'";
              }
          ?>
              <tr id="<?php echo $i; ?>-<?php echo $j; ?>" style="display:none;">
                <td name="id" <?php echo $classtxt; ?>>
                  <?php if ($j == 0 || $j == 1) {; ?>
                    <?php echo $i; ?>
                  <?php }; ?>
                </td>
                <td name="type" <?php echo $classtxt; ?>>
                  <?php if ($j == 0 || $j == 1) {; ?>
                    <input name="splitchange" type="checkbox" value="on" class="loginck">
                  <?php }; ?>
                </td>
                <td name="layer">
                  <img src="<?php echo $root; ?>/image/view_<?php echo $j; ?>.png" width="65%">
                </td>
                <td name="edit"><i class="fa-solid fa-pen-to-square loginck hover" onclick='goSetting("<?php echo $i; ?>","<?php echo $j; ?>")'></i></td>
                <td name="delete"><i class="fa-regular fa-trash-can loginck visibility-hidden hover" onclick='goDelete("<?php echo $i; ?>","<?php echo $j; ?>")'></i></td>
                <td class="desc" name="desc"></td>
                <td name="vcodec"></td>
                <td class="none"></td>
                <td name="acodec"></td>
                <td class="none"></td>
                <td class="desc" name="cncturi"></td>
                <td class="none"></td>
                <td class="desc" name="status_txt"></td>
              </tr>
            <?php } ?>
          <?php } ?>
        </tbody>
      </table>
      <div class="flex">
        <button name="selectView_srt" style="width:180px;" class="btn btn1 thin btn-secondary"><?php echo $arrLang["contents"]["streamin"]["selectView"];?></button>
      </div>
    </div>
  </div>

  <div id="msg_dialog">
    <span class="ui-helper-hidden-accessible"><input type="image" /></span>
    <div></div>
  </div>
  <div id="switch_dialog" data-title="<?php echo $arrLang["contents"]["streamin"]["streaming_switch"]; ?>">
    <form name="form_switch">
      <div style="text-align: center;width:200px;margin:0 auto;">
      <?php for ($i = 0; $i <= 4; $i++) {  ?>
        <div class="flex" style="width:100%;justify-content: space-around;" id="switchview<?php echo $i; ?>" style="display:none;">
          <!--<div><?php echo $arrLang["contents"]["common"]["layer"] . $i; ?></div>-->
          <div><img src="/image/view_<?php echo $i; ?>.png"></div>
          <div style="width: 100px;">
            <select name="switch_num<?php echo $i; ?>" id="switch_num<?php echo $i; ?>">
              <?php for ($j = 1; $j < 5; $j++) {  ?>
                <option value="<?php echo $j; ?>"><?php echo $j; ?></option>
              <?php } ?>
            </select>
            <label name="switch_sts<?php echo $i; ?>" class="is-hidden" style="font-size: 15px;"></label>
          </div>
        </div>
      <?php } ?>
      </div>
    </form>
  </div>
  <div style="display:none;" id="selectView_dialog" data-title="<?php echo $arrLang["contents"]["streamin"]["selectView"]; ?>">
    <div class="container" style="height:100%;">
      <div class="box" data-val=1>1</div>
      <div class="box" data-val=2>2</div>
      <div class="box" data-val=3>3</div>
      <div class="box" data-val=4>4</div>
    </div>
  </div>
  <div class="desc_tooltip"></div>
</body>

</html>