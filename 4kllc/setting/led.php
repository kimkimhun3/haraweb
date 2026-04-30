<?php
include_once '../header.php';
$led = "on";
if(array_key_exists("ME",$obj) && array_key_exists("led",$obj["ME"])){
  if($obj["ME"]["led"] === false){
    $led = "off";
  }
}
?>
<script>
  var settingUrl = '<?php echo $root; ?>/function/ajaxLed.php';
  $(function() {
    $("#disp").val("<?php echo $led; ?>");
    $("#save").on('click', function() {
      if (!confirm(arrLangMessage.save)) {
        return false;
      }
      dispLoading("");
      $.ajax({
      type: "POST",
      url: settingUrl,
      data: {disp: $("#disp").val()}
      }).done(function(data) {
        alert(data.msg);
      }).fail(function(XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
      }).always(() => {
        removeLoading();
      });
    });
  });
</script>
</head>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents" style="min-width:740px;">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category">LED</div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <div id="errmsg" class="errorMsg is-hidden" style="padding:5px;"></div>
        <form id="output" method="post">
          <table class="table1">
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["led"]["led_disp"]; ?></th>
              <td style="text-align: left;">
                <select name="disp" id="disp" style="width: 100px;">
                  <option value="on" selected>ON</option>
                  <option value="off">OFF</option>
                </select>
              </td>
            </tr>
          </table>
          <div style="width:100%;text-align:center;margin-top:20px;"><button type="button" class="btn btn300 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>