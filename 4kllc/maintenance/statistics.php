<?php
include_once '../header.php';
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/statistics.js?ver=<?php echo filemtime($webdirectrypath . '/js/statistics.js') . $obj["version"]; ?>"></script>
<script>
  const mode = "<?php echo $obj["mode"]; ?>";
  $(function() {
    $.when(
      getStatistics()
    ).done(function(jqXHR, textStatus, error) {
      parent.removeLoading();
    }).fail(function(jqXHR, textStatus, error) {
      console.log(error);
    });
    $("#statistics").on('click', function() {
      getStatistics();
    });
    $("#clear").on('click', function() {
      clearStatistics();
    });
  });
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["statistics"]["p2p"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea" style="width:90%;">
        <button type="button" class="btn btn1 btn-primary" name="renew" id="statistics" style="width: 100px;"><?php echo $arrLang["contents"]["statistics"]["renew"]; ?></button>
        <button type="button" class="btn btn1 btn-primary is-hidden" name="clear" id="clear" style="width: 100px;"><?php echo $arrLang["contents"]["statistics"]["clear"]; ?></button>
        <table style="border:none;max-width:800px;" class="table-statistics" id="data-table-enc">
          <thead>
            <tr>
              <th id="protocol-enc" style="width:160px;" class="is-hidden"><?php echo $arrLang["contents"]["statistics"]["protocol"]; ?></th>
              <th id="view_enc" class="is-hidden" style="width:60px;">CH</th>
              <th id="datakind-enc" style="width:100px;" class="is-hidden"><?php echo $arrLang["contents"]["statistics"]["data_kind"]; ?></th>
              <th id="a-enc" class="is-hidden"style="width:130px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["a"]; ?></label></th>
              <th id="c-enc" class="is-hidden"style="width:130px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["c"]; ?></label></th>
              <th id="b-enc" class="is-hidden"style="width:150px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["b"]; ?></label></th>
              <th id="d-enc" class="is-hidden"style="width:130px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["d"]; ?></label></th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
        <table style="border:none;margin-top:20px;max-width:1300px;" class="table-statistics" id="data-table-dec">
          <thead>
            <tr>
              <th id="protocol-dec" style="width:160px;" class="is-hidden"><?php echo $arrLang["contents"]["statistics"]["protocol"]; ?></th>
              <th id="view" class="is-hidden" style="width:60px;"><?php echo $arrLang["contents"]["common"]["layer"]; ?></th>
              <th id="datakind-dec" style="width:100px;" class="is-hidden"><?php echo $arrLang["contents"]["statistics"]["data_kind"]; ?></th>
              <th id="e-dec" class="is-hidden" style="width:150px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["e"]; ?></label></th>
              <th id="f-dec" class="is-hidden" style="width:150px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["f"]; ?></label></th>
              <th id="g-dec" class="is-hidden" style="width:130px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["g"]; ?></label></th>
              <th id="h-dec" class="is-hidden" style="width:150px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["h"]; ?></label></th>
              <th id="d-dec" class="is-hidden" style="width:110px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["d"]; ?></label></th>
              <th id="i-dec" class="is-hidden" style="width:130px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["i"]; ?></label></th>
              <th id="j-dec" class="is-hidden" style="width:160px;"><label class='l1'><?php echo $arrLang["contents"]["statistics"]["j"]; ?></label></th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>