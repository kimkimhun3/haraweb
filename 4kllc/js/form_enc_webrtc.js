$(function () {
  // Audio codec change handler
  $(document).on("change", "#a_codec", function () {
    var str = $(this).val();
    var aBitValue = $("#a_bitrate").val();
    
    if (str === "none") {
      $("#a_bitrate").addClass("is-readonly");
      if (!$("#abit_custom").hasClass("is-hidden")) {
        $("#abit_custom").addClass("is-hidden");
      }
      changeDoWrap($('select#v_codec option[value="none"]'));
      $("#a_bitrate option").remove();
      for (value of arrABit_Opus["value"]) {
        $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      $("#a_bitrate").val(arrABit_Opus["default"]["cd"]).change();
    } else {
      $("#a_bitrate option").remove();
      $("#a_bitrate").removeClass("is-readonly");
      if (aBitValue == "custom") {
        $("#abit_custom").removeClass('is-hidden');
      }
      // WebRTC only supports Opus
      for (value of arrABit_Opus["value"]) {
        $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      $("#a_bitrate option[value=" + arrABit_Opus["default"]["cd"] + "]").attr('selected', 'selected').change();
      changeDoUnWrap($('select#v_codec option[value="none"]'));
    }
  });

  // Populate video bitrate options
  $.each(arrVBit["value"], function (index, value) {
    $("#v_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#v_bitrate option[value=" + arrVBit["default"]["cd"] + "]").attr('selected', 'selected').change();
  
  // Populate video codec options (WebRTC specific)
  $.each(arrEncVCodecWebRTC["value"], function (index, value) {
    if ($('#v_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#v_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#v_codec option[value=" + arrEncVCodecWebRTC["default"]["cd"] + "]").attr('selected', 'selected').change();
  
  // Populate audio codec options (WebRTC specific - Opus only)
  $.each(arrACodecWebRTC["value"], function (index, value) {
    if ($('#a_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#a_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>").change();
    }
  });
  $("#a_codec option[value=" + arrACodecWebRTC["default"]["cd"] + "]").attr('selected', 'selected').change();
  
  // Populate intra type options
  $.each(arrIntra["value"], function (index, value) {
    $("#intra_type").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#intra_type option[value=" + arrIntra["default"]["cd"] + "]").attr('selected', 'selected').change();

  // Intra type change handler - show/hide intra_cycle
  $(document).on("change", "#intra_type", function () {
    var intraType = $(this).val();
    if (intraType === "cframe" || intraType === "vframe") {
      // Show intra_cycle for cframe/vframe
      $("#intra_cycle_area").removeClass("is-hidden");
    } else {
      // Hide intra_cycle for slice
      $("#intra_cycle_area").addClass("is-hidden");
    }
  });
  
  // Populate coding mode options (WebRTC specific)
  for (value of arrCodingModeWebRTC["value"]) {
    $("#coding_mode").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  }
  $("#coding_mode option[value=" + arrCodingModeWebRTC["default"]["cd"] + "]").attr('selected', 'selected').change();

  // Populate RTP function options
  $.each(arrEncWebRTCFunction["value"], function (index, value) {
    $("#function").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#function option[value=" + arrEncWebRTCFunction["default"]["cd"] + "]").attr('selected', 'selected').change();

  // Populate MTU options (600-1400, step 100)
  for (let mtu = 600; mtu <= 1400; mtu += 100) {
    $("#mtu").append('<option value="' + mtu + '">' + mtu + "</option>");
  }
  $("#mtu option[value=1200]").attr('selected', 'selected').change();

  // Save button handler
  $('#save').on('click', function () {
    isLogin();
    var settingType = "basic";
    if ($("button[name=back_detail_setting]").css('display') != "none") {
      settingType = "detail";
    }
    $("input[name=settingType]").val(settingType);
    
    if (!$("#basic").validate().form()) {
      return;
    }
    if (settingType == "detail") {
      if (!$("#detail").validate().form()) {
        return;
      }
    }
    $("input[name='id']").val(id);

    if (confirm(arrLangMessage.save)) {
      $("#save").prop("disabled", true);
      dispLoading("");
      var obj = $('#basic').serialize();
      if (settingType == "detail") {
        obj = $('#basic, #detail').serialize();
      }

      $.ajax({
        type: "POST",
        url: settingUrl,
        data: obj,
      }).done(function (rtndata) {
        if (!$.isArray(rtndata)) {
          alert(rtndata);
        } else {
          if (rtndata[0] == "OK") {
            window.parent.setData(rtndata[1]);
            alert(arrLangMessage.result_ok);
            $('.inline_close').trigger('click');
          } else {
            $("#errorMsg").html(rtndata);
            $("#errorMsg").removeClass("is-hidden");
            $(window).scrollTop($('body').position().top);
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
      }).always(() => {
        $("#save").prop("disabled", false);
      });

    } else {
      return false;
    }
  });

  // Form validation rules
  $('#basic').validate({
    rules: {
      server_port: {
        required: true,
        portnumber: true
      },
      turn_server: {
        required: false,
        maxlength: 255,
        turn_server_format: true
      },
      stun_server: {
        required: false,
        maxlength: 255,
        stun_server_format: true
      },
      v_codec:{
        required:true,
        isListValue:true
      },
      coding_mode:{
        required: {
          depends: function() {
            return ($('select[name="v_codec"]').val() != "none");
          }
        },
        isListValue:true
      },
      a_codec:{
        required:true,
        isListValue:true
      },
      resolution: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      resolution_w: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        resolution_w: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        isDivisible32: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      resolution_h: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        resolution_h: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        isEven: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      v_bitrate_custom: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="v_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        v_bitrate: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="v_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      a_bitrate_custom: {
        required: {
          depends: function () {
            if ($('select[name="a_codec"]').val() != "none") {
              if ($('select[name="a_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        a_bitrate: {
          depends: function () {
            if ($('select[name="a_codec"]').val() != "none") {
              if ($('select[name="a_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      v_framerate: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      desc:{
        maxlength:16
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if(element.next(".tooltip4kllc").length > 0){
        element = element.next(".tooltip4kllc");
      }
      error.insertAfter(element);
    }
  });

  $('#detail').validate({
    rules: {
      function: {
        required: true,
        digits: true,
        range: [0, 8]
      },
      minq: {
        required: true,
        digits: true,
        minq: true
      },
      intra_type:{
        required:true,
        isListValue:true
      },
      mtu: {
        required: true,
        digits: true,
        range: [600, 1400]
      },
      intra_cycle: {
        required: {
          depends: function() {
            var intraType = $('select[name="intra_type"]').val();
            return (intraType === "cframe" || intraType === "vframe");
          }
        }
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if(element.next(".tooltip4kllc").length > 0){
        element = element.next(".tooltip4kllc");
      }
      error.insertAfter(element);
    }
  });

  // Custom validation methods
  $.validator.addMethod('turn_server_format', function (value, element) {
    if (value === "") return true; // Optional field
    return /^turn:\/\/.+:.+@.+:\d+$/.test(value);
  }, arrLangValidation.turn_server_format || "Invalid TURN server format. Use: turn://user:pass@host:port");

  $.validator.addMethod('stun_server_format', function (value, element) {
    if (value === "") return true; // Optional field
    return /^stun:.+:\d+$/.test(value);
  }, arrLangValidation.stun_server_format || "Invalid STUN server format. Use: stun:host:port");
});

function setData(data) {
  $("#id_text").text("ID : " + data.id);
  $.each(data, function (index, value) {
    if(index == "desc"){
      $("#desc").html(value);
    }else if(index == "resolution" && inputInfo[2] == "auto"){
      $("#resolution").val("auto");
    }else if(index == "v_framerate" && inputInfo[4] == "auto"){
      $("#v_framerate").val("auto");
    }else{
      if (value !== "") {
        $("#" + index).val(value).change();
      }
    }
  })
  setNullResoFps(data);
}