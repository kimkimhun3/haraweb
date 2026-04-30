$(function () {
  $(document).on("change", "select#a_codec", function () {
    if (this.value == "none") {
      changeDoWrap($("#audio_sync option[value='on']"));
      changeDoWrap($('#v_codec option[value="none"]'));
    } else {
      changeDoUnWrap($("#audio_sync option[value='on']"));
      changeDoUnWrap($('#v_codec option[value="none"]'));
    }
  });

  $.each(arrDecVCodec["value"], function (index, value) {
    if ($('#v_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#v_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#v_codec option[value=" + arrDecVCodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrJitter_srt["value"], function (index, value) {
    $("#jitter").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#jitter option[value=" + arrJitter_srt["default"] + "]").attr('selected', 'selected').change();
  $.each(arrAesSelect["value"], function (index, value) {
    $("#aes_select").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#aes_select option[value=" + arrAesSelect["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(connection_mode_dec["value"], function (index, value) {
    $("#cnct_mode").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#cnct_mode option[value=" + connection_mode_dec["default"]["cd"] + "]").attr('selected', 'selected').change();

  //To save
  $('#save').on('click', function () {
    isLogin();
    //$("#errorMsg").addClass("is-hidden");
    var settingType = "basic";
    $("input[name=settingType]").val(settingType);
    if (!$("#basic").validate().form()) {
      return false;
    }

    $("input[name='id']").val(id);
    $("input[name='layerid']").val(layer);

    if (confirm(arrLangMessage.save)) {
      $("#save").prop("disabled", true);
      dispLoading("");
      var obj = $('#basic').serialize();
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
            //var mytr = window.parent.document.getElementById(id + "-" + layer);
            //$(mytr).children("td[name='status_txt']").text(arrLangStatus.IS);
            alert(arrLangMessage.result_ok);
            $('.inline_close').trigger('click');
          } else {
            $("#errorMsg").html(rtndata[0]);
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

  //ネットワーク設定formの内容チェックルールとエラーメッセージ設定
  $('#basic').validate({
    rules: {
      cnct_mode: {
        required: true,
      },
      ip: {
        required: {
          depends: function () {
            if ($('select[name="cnct_mode"]').val() == "caller") {
              return true;
            } else {
              return false;
            }
          }
        },
        ip_domain: {
          depends: function () {
            if ($('select[name="cnct_mode"]').val() == "caller") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32
      },
      port: {
        required: true,
        portnumber: true
      },
      password: {
        required: {
          depends: function () {
            if ($("#aes_select").val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        },
        alphanumber: {
          depends: function () {
            if ($("#aes_select").val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        },
        aespassword: {
          depends: function () {
            if ($("#aes_select").val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      v_codec:{
        required:true,
        isListValue:true
      },
      a_codec:{
        required:true,
        isListValue:true
      },
      desc:{
        maxlength:16
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if (element[0].name == "password") {
        error.appendTo(element.data('error_placement'));
      } else {
        if(element.next(".tooltip4kllc").length > 0){
          element = element.next(".tooltip4kllc");
        }
        error.insertAfter(element);
      }
    }
  });
});

function setData(data) {
  $("#id_text").text("ID : " + data.id);
  var mydata = data.layer.find((d) => d.id == layer)
  $.each(mydata, function (index, value) {
    if(index == "desc"){
      $("#desc").html(value);
    }else{
      if (value !== "") {
        $("#" + index).val(value).change();
      }
    }
  })
}