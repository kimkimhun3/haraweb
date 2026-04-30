// form_cantunneling.js
// Single-interface CAN Tunneling — adapted from form_udptunneling.js.
// No channel loops, no serial-form (iface/speed/parity/flow) logic, no log tab.

// Execute button is ONLY clickable when Active toggle is ON.
// Per spec:
//   - Active OFF => Execute disabled (cannot click)
//   - Active ON  => Execute enabled, click triggers CAN開始
//   - To STOP a running operation, user MUST click the STOP button.
//     Toggling Active OFF does not stop anything.
$(document).on("change", "input[name='can_active']", function () {
  if ($(this).prop("checked")) {
    $("#activebtn").prop("disabled", false);
  } else {
    $("#activebtn").prop("disabled", true);
  }
});

// Render state from backend. Scalar equivalent of the UDP ChangeSts loop.
// Args come from getCANsts(): runsts / devname / start / active — all scalars.
function ChangeSts(sts, devname, start, active) {
  // Button enablement based on run state:
  //   Running (sts=1): STOP enabled (that's how you stop it),
  //                    Execute disabled (already running, and user must
  //                    STOP first before re-executing).
  //   Stopped (sts=0): STOP disabled (nothing to stop),
  //                    Execute gated on the Active toggle below.
  //
  // NOTE: btnabled(flag, selector) uses DISABLED semantics:
  //   btnabled(true,  sel) => disable the button
  //   btnabled(false, sel) => enable the button
  if (sts == 1) {
    btnabled(false, "#allstopbtn"); // running -> STOP enabled
    btnabled(true,  "#activebtn");  // running -> Execute disabled
  } else {
    btnabled(true,  "#allstopbtn"); // stopped -> STOP disabled
    // Execute enablement falls through to the toggle-change handler below
  }

  // Device name label
  $("#devname1").text(devname);

  // Status pill
  var $sts = $("div[name^='sts1']");
  if (sts == 0) {
    $sts.removeClass("sts1").addClass("sts0");
    $sts.children("div").text(arrLangCommon.stop);
  } else {
    $sts.removeClass("sts0").addClass("sts1");
    $sts.children("div").text(arrLangCommon.active);
  }

  // Toggles
  $("#start1").prop("checked", start == 1);
  $("#active1").prop("checked", active == 1);

  // Re-evaluate Execute enablement based on the toggle state we just
  // restored — but only when stopped. When running, we already disabled
  // Execute above and must not re-enable it here.
  if (sts == 0) {
    $("input[name='can_active']").trigger("change");
  }
}

function getAjax(com, type = false) {
  // Confirmation dialogs for destructive / committing actions
  if (type) {
    var msg = arrLangMessage.save;
    if (com == "activebtn") {
      msg = arrLangMessage.execut;
    } else if (com == "allstopbtn") {
      msg = arrLangMessage.stop_confirm;
    }
    if (!confirm(msg)) {
      return;
    }
  }

  dispLoading("");
  var obj = null;

  switch (com) {
    case "startbtn":
      // Save: persist Start Operation toggle as a single boolean
      obj = $("#start1").prop("checked");
      break;
    case "activebtn":
      // Execute: trigger CAN開始 (or graceful stop if toggle is off)
      obj = $("#active1").prop("checked");
      break;
    case "allstopbtn":
      // Emergency STOP: no payload needed, backend knows what to do
      break;
    case "updatebtn":
      // Status refresh via the rotate icon
      break;
    default:
      return false;
  }

  $.ajax({
    type: "POST",
    url: settingUrl,
    data: { com: com, obj: obj },
  }).done(function (rtn) {
    if (typeof rtn.msg !== "undefined" && rtn.msg !== "") {
      alert(rtn["msg"]);
    }
    if (typeof rtn.sts !== "undefined") {
      ChangeSts(
        rtn.sts["runsts"],
        rtn.sts["devname"],
        rtn.sts["start"],
        rtn.sts["active"]
      );
    }
    removeLoading();
  }).fail(function (XMLHttpRequest) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
    removeLoading();
  });
}