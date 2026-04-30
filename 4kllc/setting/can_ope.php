<style>
  /* Visual disabled state for .tnl buttons — matches semantic disabled attr */
  .btn.tnl:disabled,
  .btn.tnl[disabled] {
    opacity: 0.5;
    cursor: not-allowed;
    pointer-events: none;
  }
</style>

<div class="tnl_item_top">
  <div class="tnl_item">
    <?php echo $arrLang["contents"]["common"]["run_status"]; ?>
    <i class="fa-solid fa-rotate" name="status"></i>
  </div>
  <div style="display: flex;width:150px;margin-right:20px;">
    <div name="sts1" class="sts_parent">
      <div class="sts_child"></div>
    </div>
  </div>
</div>
<div style="display: flex;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["cantunneling"]["device"]; ?></div>
  <div style="display: flex;margin-right:20px;">
    <div id="devname1" style="margin-bottom: 5px;width:150px;"></div>
  </div>
  <div style="width: 150px;"></div>
</div>
<hr class="ope">
<div style=" display: flex;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["cantunneling"]["start_ope"]; ?></div>
  <div style="display: flex;">
    <div>
      <div class="toggle_button">
        <label class="toggle-button-004">
          <input type="checkbox" name="can_start" id="start1" />
        </label>
      </div>
    </div>
  </div>
  <div style="width: 150px;"><button type="button" class="btn btn1 btn-primary tnl" name="startbtn" id="startbtn"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
</div>
<hr class="ope">
<div style="display: flex;align-items:center;padding:10px 20px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["cantunneling"]["active_ope"]; ?></div>
  <div style="display: flex;">
    <div>
      <div class="toggle_button">
        <label class="toggle-button-004">
          <input type="checkbox" name="can_active" id="active1" />
        </label>
      </div>
    </div>
  </div>
  <div style="width: 150px;"><button type="button" class="btn btn1 btn-primary tnl" name="activebtn" id="activebtn" disabled><?php echo $arrLang["contents"]["common"]["execut"]; ?></button></div>
</div>
<hr class="ope">

<div style="display: flex;align-items:center;padding:10px 20px;margin-bottom:50px;">
  <div class="tnl_item"><?php echo $arrLang["contents"]["cantunneling"]["all_stop"]; ?></div>
  <div style="width: 75%;">
    <button type="button" class="btn btn1 btn-primary tnl" name="allstopbtn" id="allstopbtn" disabled><?php echo $arrLang["contents"]["common"]["stop"]; ?></button>
  </div>
</div>