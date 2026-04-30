<?php
include_once '../header.php';
$mode = $obj["mode"];
$sts_packet = (int)pktCapture("sts")[1][1];
$run_status = getRunStatus();
?>
<link rel="stylesheet" type="text/css" href="<?php echo $root; ?>/css/style_tab.css?ver=<?php echo filemtime($webdirectrypath . '/css/style_tab.css').$obj["version"]; ?>">
<script type='text/javascript' src="<?php echo $root; ?>/js/form_networktool.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_networktool.js') . $obj["version"]; ?>"></script>
<script>
  var settingUrl = '<?php echo $root; ?>/function/ajaxNetworktool.php';
  var percent = 0;
  var progress;
  var percent_jitter = 0;
  var progress_jitter;
  var storage = <?php var_export((bool)$run_status["storage"]); ?>;
  var mode = "<?php echo strtolower($run_status["mode"]); ?>";
  $(function() {
    $('div.tabbable ul li').on('click', function() {
      ChangeTab(this);
    });
    var sts_packet = <?php echo $sts_packet; ?>;
    ChangeStsCapture(sts_packet);
    if(parent.$("#language").val() == "jp"){
      $("#cap").css("width","200px");
    }else{
      $("#cap").css("width","160px");
      $("#measure").css("width","230px");
    }
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["networktool"]["title"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div class="container" style="margin-top:0;">
          <div class="row">
            <div class="col-lg-13">
              <div class="tabbable">
                <ul class="nav tab-group"><!--nav-tabs nav-justified-->
                  <li name="measure" id="measure" class="active"><i name="measure" class="fa-solid fa-bars-progress" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["networktool"]["bandwidth_measure"]; ?></li>
                  <li name="cap" id="cap"><i name="cap" class="fa-solid fa-file-export" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["networktool"]["packet"]; ?></li>
                  <li name="ping" id="ping"><i name="ping" class="fa-solid fa-bars-progress" style="margin-right:10px;"></i><?php echo $arrLang["contents"]["networktool"]["point"]; ?></li>
                </ul>
                <div style="display: block;margin-top:40px;min-height:550px;">
                  <div class="tab-content" id="measure_html" style="display: block;"><?php include_once("networktool_measure.php"); ?></div>
                  <div class="tab-content" id="cap_html" style="display: none;"><?php include_once("networktool_cap.php"); ?></div>
                  <div class="tab-content" id="ping_html" style="display: none;"><?php include_once("networktool_ping.php"); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>