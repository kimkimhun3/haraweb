<div style="display: flex;align-items:center;padding:10px 20px 5px 20px;">
  <div class="tnl_item"></div>
  <div style="display: flex;margin-right:20px;max-width:600px;">
    <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
      <div class="toggle_button" style="font-size:small;"><?php echo $arrLang["contents"]["udptunneling"]["channel"] . $i; ?></div>
    <?php }; ?>
  </div>
</div>
<div class="tnl_item_top">
  <div class="tnl_item">
    <?php echo $arrLang["contents"]["common"]["run_status"]; ?>
    <i class="fa-solid fa-rotate" name="status"></i>
  </div>
  <div style="display: flex;width:calc(150px*<?php echo $tnlch; ?>);margin-right:20px;">
    <?php for ($i = 0; $i < $tnlch; $i++) { ?>
      <div name="sts<?php echo $i + 1; ?>" class="sts_parent">
        <div class="sts_child"></div>
      </div>
    <?php }; ?>
  </div>
</div>
<div style="display: flex;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["udptunneling"]["usb"]; ?></div>
  <div style="display: flex;margin-right:20px;">
    <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
      <div id="devname<?php echo $i; ?>" style="margin-bottom: 5px;width:150px;"></div>
    <?php }; ?>
  </div>
  <div style="width: 150px;"></div>
</div>
<hr class="ope">
<div style=" display: flex;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["udptunneling"]["start_ope"]; ?></div>
  <div style="display: flex;">
    <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
      <div>
        <div class="toggle_button">
          <label class="toggle-button-004">
            <input type="checkbox" name="tnl_start" id="start<?php echo $i; ?>" />
          </label>
        </div>
      </div>
    <?php }; ?>
  </div>
  <div style="width: 150px;"><button type="button" class="btn btn1 btn-primary tnl" name="startbtn" id="startbtn"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
</div>
<hr class="ope">
<div style="display: flex;align-items:center;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["udptunneling"]["active_ope"]; ?></div>
  <div style="display: flex;">
    <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
      <div>
        <div class="toggle_button">
          <label class="toggle-button-004">
            <input type="checkbox" name="tnl_active" id="active<?php echo $i; ?>" />
          </label>
        </div>
      </div>
    <?php }; ?>
  </div>
  <div style="width: 150px;"><button type="button" class="btn btn1 btn-primary tnl" name="activebtn" id="activebtn"><?php echo $arrLang["contents"]["common"]["execut"]; ?></button></div>
</div>
<hr class="ope">

<div style="display: flex;align-items:center;padding:10px 20px;margin-bottom:50px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["udptunneling"]["all_stop"]; ?></div>
  <div style="width: 75%;">
    <button type="button" class="btn btn1 btn-primary tnl" name="allstopbtn" id="allstopbtn"><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
  </div>
</div>