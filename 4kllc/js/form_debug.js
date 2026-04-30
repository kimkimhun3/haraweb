$(function () {
  $(document).on("change", "#roi", function () {
    if ($("#roi:checked").val() == "roi") {
      $("#video").attr('checked', false).prop('checked', false).change();
    } else {
      $("input[name^='roi_data']").prop('checked', false);
    }
  });
  $(document).on("change", "#video", function () {
    if ($("#video:checked").val() == "video") {
      $("#roi").attr('checked', false).prop('checked', false).change();
    } else {
      $("input[name^='video_data']").prop('checked', false);
    }
  });

  $(document).on("change", "input[name^='roi_data']", function () {
    if (this.checked) {
      $("select[name='region_" + this.value + "']").removeClass("is-readonly");
      $("select[name='quality_" + this.value + "']").removeClass("is-readonly");
      if ($("#roi:checked").val() != "roi") {
        $("#roi").attr('checked', true).prop('checked', true).change();
      }
    } else {
      if (!$(this).data('isset')) {
        $("select[name='region_" + this.value + "']").addClass("is-readonly");
        $("select[name='quality_" + this.value + "']").addClass("is-readonly");
      }
    }
  });

  $(document).on("change", "input[name^='video_data']", function () {
    if (this.checked) {
      if (this.id == "video_data_bit") {
        $("input[name='v_bitrate']").removeClass("is-readonly");
        autocomcsschange($("input[name='v_bitrate']"), 0);
      }
      if (this.id == "video_data_fps") {
        $("select[name='v_framerate']").removeClass("is-readonly");
      }
      if ($("#video:checked").val() != "roi") {
        $("#video").attr('checked', true).prop('checked', true).change();
      }
    } else {
      if (!$(this).data('isset')) {
        if (this.id == "video_data_bit") {
          $("input[name='v_bitrate']").addClass("is-readonly");
          autocomcsschange($("input[name='v_bitrate']"), 1);
        }
        if (this.id == "video_data_fps") {
          $("select[name='v_framerate']").addClass("is-readonly");
        }
      }
    }
  });
  $("#dmc_param_button").on('click', function () {
    if (!isP2PRun) {
      alert(arrLangMessage.p2p_notactive);
      return false;
    }
    var btntype = this.id;
    if (!$('input[name^="type"]').is(':checked')) {
      alert(arrLangValidation.debug_dynamic_no_type);
      return false;
    }
    if ($('#roi').is(':checked') && !$('input[name^="roi_data"]').is(':checked')) {
      alert(arrLangValidation.debug_dynamic_no_roi);
      return false;
    }
    if ($('#video').is(':checked') && !$('input[name^="video_data"]').is(':checked')) {
      alert(arrLangValidation.debug_dynamic_no_video);
      return false;
    }
    if (!$("#dynamic_ctl_param").validate().form()) {
      return false;
    }

    dispLoading("");
    var obj = $(this.form).serialize();
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: obj,
    }).done(function (rtndata) {
      alert(rtndata.msg);
      if (rtndata[0]) {
        if ($('#roi').is(':checked')) {
          var checkedselector = $("input[name^='roi_data']");
          checkedselector.each(function (index, element) {
            if (element.checked) {
              $(element)[0].dataset.isset = "true";
            } else {
              var myid = element.id.slice(-1)
              $(element)[0].dataset.isset = "false";
              $('select[id="region_' + myid + '"]').addClass("is-readonly");
              $('select[id="quality_' + myid + '"]').addClass("is-readonly");
            }
          });
          $("#v_bitrate").val(startbit);
          $("#v_framerate").val(startfps);
          $("#v_bitrate").addClass("is-readonly");
          $("#v_framerate").addClass("is-readonly");
        }
      }
      removeLoading();
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      console.log(error);
      removeLoading();
    });
  });

  $("button[name^='thresh_']").on('click', function () {
    dispLoading("");
    var form = $(this.form);
    var mytype = this.value;
    $('<input>').attr({
      'type': 'hidden',
      'name': 'type',
      'value': mytype
    }).appendTo(form);
    var obj = $(this.form).serialize();
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: obj,
    }).done(function (rtndata) {
      if (mytype == "setting" || mytype == "delete") {
        alert(rtndata.msg);
      }else{
        $("#threshold").val(rtndata.data);
      }
    }).always(() => {
      removeLoading();
    });
  });
  $("button[name='setting']").on('click', function () {
    if (isRun) {
      alert(eval("arrLangMessage." + switchtype + "_error"));
      return false;
    }
    dispLoading("");
    var obj = $(this.form).serialize();
    $.when(
      goAjax(obj)
    ).done(function (rtndata) {
      alert(rtndata);
    }).always(() => {
      removeLoading();
    });
  });
  jQuery.extend(jQuery.validator.messages, {
    required: arrLangValidation.required
  });

  $('#dynamic_ctl_param').validate({
    rules: {
      v_bitrate: {
        required: function () {
          return ($('#video_data_bit').is(':checked'));
        },
        digits: function () {
          return ($('#video_data_bit').is(':checked'));
        },
        debug_vbit: function () {
          return ($('#video_data_bit').is(':checked'));
        },
      },
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      //error.appendTo(element.data('error_placement'));
    }
  });
});
function setDataDmc(obj) {
  if (obj["set"]) {
    startbit = obj["start"][2];
    startfps = obj["start"][3];
    let dmc = obj["dmc"];
    $("#v_bitrate").val(dmc[2]);
    $("#v_framerate option").each(function (index, element) {
      if (Number(this.value) > startfps) {
        $(this).addClass("is-hidden");
      }
    });
    if ($("#v_framerate option[value=" + dmc[3] + "]").length == 1) {
      $("#v_framerate").val(dmc[3]);
    }
    if (typeof obj["roi"] !== 'undefined') {
      let roi = obj["roi"];
      $.each(roi, function (index, value) {
        var data = value.split(':');
        $("#region_" + (index + 1)).val(data[0]);
        $("#quality_" + (index + 1)).val(data[1]);
        $("#region_" + (index + 1)).removeClass("is-readonly");
        $("#quality_" + (index + 1)).removeClass("is-readonly");
        $("#roi_data" + (index + 1))[0].dataset.isset = "true";
      });
      for (let i = (roi.length + 1); i <= 3; i++) {
        $("#roi_data" + i)[0].dataset.isset = "false";
        $("#region_" + i).addClass("is-readonly");
        $("#quality_" + i).addClass("is-readonly");
      }
    } else {
      $("select[name^='region_']").addClass("is-readonly");
      $("select[name^='quality_']").addClass("is-readonly");
    }
    if (start[2] != dmc[2]) {
      $("#video_data_bit")[0].dataset.isset = "true";
      $("#v_bitrate").removeClass("is-readonly");
    } else {
      $("#v_bitrate").addClass("is-readonly");
    }
    if (start[3] != dmc[3]) {
      $("#video_data_fps")[0].dataset.isset = "true";
      $("#v_framerate").removeClass("is-readonly");
    } else {
      $("#v_framerate").addClass("is-readonly");
    }
  }

}

function goAjax(obj) {
  return $.Deferred(function () {
    var self = this;
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: obj,
    }).done(function (rtndata) {
      var msg = "";
      if (obj == "statistics") {
        msg = rtndata;
      } else {
        if(typeof rtndata.msg !== "undefined"){
          msg = rtndata.msg;
        }else{
          if (!rtndata[0]) {
            msg = rtndata[2];
          }
        }
      }
      self.resolve(msg);
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      console.log(error);
      self.resolve(error);
    });
  });
}