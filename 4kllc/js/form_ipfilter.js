var timeout = {"timeout":true};
$(function () {
  $("i[name=status]").on('click', function() {
    ajaxStatus().done(function (result) {
      setStatus(result);
    }).fail(function (jqXHRB, textStatus, error) {
      if (jqXHRB.status === 0 || error == "timeout") {
        setStatus(timeout);
      }
    });
  });

  $(document).on("change", "#filter", function () {
    var str = $(this).val();
    if (str === "off") {
      $("input[name^='ipaddress']").addClass("is-readonly");
      $("input[name^='ch_ip']").addClass("is-hidden");
      autocomcsschange($("input[name^='ipaddress']"), 1);
      $("label[id^='ipaddress'][id$='-error']").remove();
      $("input[name^='ipaddress']").removeClass("error");
    } else {
      if ($("input[name^='ipaddress']").val() != "") {
        $("input[name^='ipaddress']").valid();
      }
      $("input[name^='ipaddress']").removeClass("is-readonly");
      $("input[name^='ch_ip']").removeClass("is-hidden");
      autocomcsschange($("input[name^='ipaddress']"), 0);
    }
  });

  //To save
  $('#save').on('click', function (e) {
    e.preventDefault();
    isLogin();
    if (allsts) {
      alert(eval("arrLangMessage.udp_snmp_run_error_" + switchtype));
      return false;
    }
    if (!$("#ipfilter").validate().form()) {
      return false;
    }
    if ($("#filter").val() == "on") {
      if ($("input[name^='ch_ip']:checked").length == 0) {
        alert(arrLangMessage.ipfilter_ng);
        return false;
      }
    }
    if (confirm(arrLangMessage.save)) {
      dispLoading("");
      var obj = $('#ipfilter').serialize();
      ajaxSave(obj).done(function(result){
        ajaxStatus().done(function(status){
          setStatus(status);
        }).fail(function(jqXHRB,textStatsu,error){
          if (jqXHRB.status === 0 || error == "timeout") {
            setStatus(timeout);
          }
        }).always(function(){
          alert(result.msg);
          removeLoading();
        });
      });
    } else {
      return false;
    }
  });

  $('#ipfilter').validate({
    rules: {
      filter: {
        required: true
      },
      ipaddress1: {
        required: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip1").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength:32,
        ip_domain: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip1").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ipaddress2: {
        required: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip2").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength:32,
        ip_domain: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip2").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ipaddress3: {
        required: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip3").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength:32,
        ip_domain: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip3").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ipaddress4: {
        required: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip4").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength:32,
        ip_domain: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip4").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ipaddress5: {
        required: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip5").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength:32,
        ip_domain: {
          depends: function () {
            if ($('select[name="filter"]').val() == "on" && $("#ch_ip5").is(":checked")) {
              return true;
            } else {
              return false;
            }
          }
        }
      }
    },
    errorPlacement: function (error, element) {
      // data-error_placementで指定された要素に追加
      if(element.attr("id").indexOf("ipaddress") === 0){
        error.appendTo(element.data('error_placement'));
      }else{
        error.insertAfter(element);
      }
    }
  });
});
function ajaxStatus(){
  return $.ajax({
    type: "POST",
    url: settingUrl,
    data: "status",
    timeout: 15000
  });
}

function ajaxSave(obj){
  return $.ajax({
    type: "POST",
    url: settingUrl,
    data: obj,
  });
}
function setData(data) {
  if(sts["use_flag"] == "off"){
    data["use_flag"] = "off";
  }
  $("#filter").val(data["use_flag"]).change();
  $.each(data["data"], function (index, value) {
    $("#ipaddress" + (index + 1)).val(value["ipaddress"]);
    if (value["use_flag"]) {
      $("#ch_ip" + (index + 1)).prop("checked", true);
    }
  })
}
function setStatus(sts){
  if (typeof sts["timeout"] !== "undefined") {
    var checkboxes = document.getElementsByName('ch_ip[]');
    for (var i = 0; i < checkboxes.length; i++) {
      var label = document.getElementById('status' + (i + 1));
      var checkbox = checkboxes[i];
      if (checkbox.checked) {
        $(label).removeClass("is-hidden");
        $("#sts_area"+(i+1)).removeClass("is-hidden");
        label.innerText = arrLang.contents.ipfilter.sts4;
      } else {
        $(label).addClass("is-hidden");
        $("#sts_area"+(i+1)).addClass("is-hidden");
        label.innerText = '';
      }
    }
    return;
  }
  $("div[id^='sts_area']").addClass("is-hidden");
  $.each(sts,function(index,value){
    if(value === false){
      return true;
    }
    //value.sts[0:error,1:setting,2:done,3:ip]
    var num = Number(index)+1;
    $("#sts_area"+num).removeClass("is-hidden");
    $("#status"+num).removeClass("is-hidden");
    if(typeof value.ip !== 'undefined'){
      $("#status"+num).text(value.txt+"("+value.ip+")");
    }else{
      $("#status"+num).text(value.txt);
    }
  })
}