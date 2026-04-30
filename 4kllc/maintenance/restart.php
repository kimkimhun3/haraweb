<?php
include_once '../header.php';
$run_status = getRunStatus();
?>
<script>
  var mode = "<?php echo strtolower($run_status["mode"]); ?>";
  var storage = <?php var_export((bool)$run_status["storage"]); ?>;
  $(function() {
    $('#restart').on('click', function() {
      if (confirm("<?php echo $arrLang["message"]["restart"]; ?>")) {
        dispLoading("");
        $.ajax({
          type: "POST",
          url: restartUrl,
          data: {
            restart: "restart"
          }
        }).done(function(data) {
          if (data == "OK") {
            removeLoading();
            alert("<?php echo $arrLang["message"]["restarting"]; ?>");
            start();
          } else {
            removeLoading();
            alert(data);
          }
        }).fail(function(XMLHttpRequest, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
          if (error == "timeout") {}
          console.log(error);
        });
      } else {
        return false;
      }
    });
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["restart"]["restart"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <table class="table1">
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["storage_removal"]; ?></th>
            <td style="text-align: left;">
              <button type="button" class="btn btn1 btn-primary btn-sm" name="removal" id="removal"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
            </td>
          </tr>
          <input type="hidden" name="restart">
          <tr>
            <th style="width:200px;"><?php echo $arrLang["contents"]["restart"]["restart"]; ?></th>
            <td style="text-align: left;">
              <button type="button" class="btn btn1 btn-primary btn-sm" name="restart" id="restart"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button>
            </td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</body>

</html>