var settingData = "";
$(function () {
  $("select").css("width", "200px");
  $("input[type='text']").not(".widIpDomain").css("width", "200px");

  $(document).on("change", "input[name='power_off']", function () {
    if(this.value == "true"){
      $("#wtime_area").removeClass("is-hidden");
    }else{
      $("#wtime_area").addClass("is-hidden");
    }
  });
  $(document).on("change", "#snmp", function () {
    if (this.value == "true") {
      $("input[name^='snmp_'], select[name^='snmp_']").not($("#snmp_community")).removeClass("is-readonly");
      $.each($("input[name^='snmp_'], select[name^='snmp_']"), function (index, value) {
        if(value.id == "snmp_community"){
          return true;
        }
        if(value.id.startsWith("trap_item")){
          $(value).css("box-shadow","");
          return true;
        }
        autocomcsschange(value, 0);
      });
    } else {
      $("input[name^='snmp_'], select[name^='snmp_']").addClass("is-readonly");
      $("input[name='snmp_trap_item']").removeAttr("checked").prop("checked", false).change();
      $.each($("input[name^='snmp_'], select[name^='snmp_']"), function (index, value) {
        autocomcsschange(value, 1);
      });
    }
  });
  $(document).on("change", "#ddns", function () {
    if (this.value == 1) {
      $("#ddns_domain_area").removeClass("is-hidden");
    } else {
      $("#ddns_domain_area").addClass("is-hidden");
    }
    if (this.value == 0) {
      $("input[name^='ddns_'], select[name^='ddns_']").addClass("is-readonly");
      $.each($("input[name^='ddns_'], select[name^='ddns_']"), function (index, value) {
        autocomcsschange(value, 1);
      });
    } else {
      if (this.value == 1) {
        $("input[name^='ddns_'], select[name^='ddns_']").removeClass("is-readonly");
        $.each($("input[name^='ddns_'], select[name^='ddns_']"), function (index, value) {
          autocomcsschange(value, 0);
        });
      } else {
        $("input[name^='ddns_'], select[name^='ddns_']").not($("#ddns_address")).removeClass("is-readonly");
        $.each($("input[name^='ddns_'], select[name^='ddns_']"), function (index, value) {
          if (value.id != "ddns_address") {
            autocomcsschange(value, 0);
          }
        });
      }
    }
  });
  $(document).on("click", "i[name='status']", function () {
    var status_kind = $(this).data("kind");
    if (parent.$("#loading").length == 0) {
      dispLoading("");
    }
    $.ajax({
      type: "POST",
      url: settingUrl,
      data: { status: status_kind },
      timeout: 15000
    }).done(function (status) {
      $("#" + status_kind + "_status_txt").text(status["txt"]);
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
    }).always(() => {
      removeLoading();
    });
  });
  $(document).on("change", "#ntp_select", function () {
    if (this.value === "off") {
      $("#time_zone").addClass("is-readonly");
      $("#server_ipaddress").addClass("is-readonly");
      $("#interval").addClass("is-readonly");
      autocomcsschange($("#server_ipaddress"), 1);
      if ($("#server_ipaddress-error").length > 0) {
        $("#server_ipaddress-error").remove();
      }
    } else {
      $("#time_zone").removeClass("is-readonly");
      $("#server_ipaddress").removeClass("is-readonly");
      $("#interval").removeClass("is-readonly");
      autocomcsschange($("#server_ipaddress"), 0);
    }
  });
  $(document).on("change", "#ip_auto_select", function () {
    if (this.value === "static") {
      $("#my_ip").removeClass("is-readonly");
      $("#netmask").removeClass("is-readonly");
      $("#dgw").removeClass("is-readonly");
      autocomcsschange($("#my_ip"), 0);
      autocomcsschange($("#netmask"), 0);
      autocomcsschange($("#dgw"), 0);
    } else {
      $("#my_ip").addClass("is-readonly");
      $("#netmask").addClass("is-readonly");
      $("#dgw").addClass("is-readonly");
      autocomcsschange($("#my_ip"), 1);
      autocomcsschange($("#netmask"), 1);
      autocomcsschange($("#dgw"), 1);
      if ($("#my_ip-error").length > 0) {
        $("#my_ip-error").remove();
        $("#my_ip").removeClass("error");
      }
      if ($("#netmask-error").length > 0) {
        $("#netmask-error").remove();
        $("#netmask").removeClass("error");
      }
      if ($("#dgw-error").length > 0) {
        $("#dgw-error").remove();
        $("#dgw").removeClass("error");
      }
    }
    dhcp_area_change();
  });
  $(document).on("change", "#ip_auto_select2", function () {
    var str = $(this).val();
    if (str === "static") {
      $("#alternate_dns_ip").removeClass("is-readonly");
      $("#preferred_dns_ip").removeClass("is-readonly");
      autocomcsschange($("#alternate_dns_ip"), 0);
      autocomcsschange($("#preferred_dns_ip"), 0);
    } else {
      $("#alternate_dns_ip").addClass("is-readonly");
      $("#preferred_dns_ip").addClass("is-readonly");
      autocomcsschange($("#alternate_dns_ip"), 1);
      autocomcsschange($("#preferred_dns_ip"), 1);
      if ($("#alternate_dns_ip-error").length > 0) {
        $("#alternate_dns_ip-error").remove();
        $("#alternate_dns_ip").removeClass("error");
      }
      if ($("#preferred_dns_ip-error").length > 0) {
        $("#preferred_dns_ip-error").remove();
        $("#preferred_dns_ip").removeClass("error");
      }
    }
    dhcp_area_change();
  });
  $.each(arrTimeZone["value"], function (index, value) {
    $("#time_zone").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#time_zone option[value='" + encodeURI(arrTimeZone["default"]) + "']").attr('selected', 'selected').change();
  $.each(arrDDNSupdcycle["value"], function (index, value) {
    $("#ddns_cycle").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#ddns_cycle option[value='" + encodeURI(arrDDNSupdcycle["default"]) + "']").attr('selected', 'selected').change();
  //Subnet Mask check
  $.validator.addMethod('netmask', function (value, element) {
    if (this.optional(element)) {
      return true;
    }
    var result = true;
    if ($("#netmask").val() != "") {
      var datas = $("#netmask").val().split(".");
      if (datas.length != 4) {
        return false;
      }
      checkArr = [0, 128, 192, 224, 240, 248, 252, 254, 255];
      $.each(datas, function (index, value) {
        if ($.inArray(Number(value), checkArr) < 0) {
          result = false;
          return false;
        }
      });
    }
    return result;
  }, arrLangValidation.invalid);

  //DGW check
  $.validator.addMethod('dgw', function (value, element) {
    if (this.optional(element)) {
      return true;
    }
    var result = true;
    if ($("#myip").val() != "") {
      var ipdata = $("#my_ip").val().split(".");
      var dgwdata = $("#dgw").val().split(".");
      var mskdata = $("#netmask").val().split(".");
      if (ipdata.length == 4 && dgwdata.length == 4 && mskdata.length == 4) {
        var ip = convertBinaryIp($("#my_ip").val());
        var mask = convertBinaryIp($("#netmask").val());
        var dgw = convertBinaryIp($("#dgw").val());
        if ((ip & mask).toString(2) != (dgw & mask).toString(2)) {
          result = false;
        }
      }
    }
    return result;
  }, arrLangValidation.invalid);

  $(document).on("click", "#save", function (e) {
    var form_type = "network_" + $("li.active").attr("name");
    var thisform = $("form[name=" + form_type + "]");
    isLogin();
    if (!thisform.validate().form()) {
      return;
    }
    if (isRun) {
      alert(eval("arrLangMessage." + switchtype + "_error"));
      return false;
    }
    if (confirm(arrLangMessage.save)) {
      dispLoading("");
      var obj = $(thisform).serialize();
      $.ajax({
        type: "POST",
        url: settingUrl,
        data: obj,
        timeout: 15000
      }).done(function (data) {
        if (data.result) {
          if (form_type == "network_basic") {
            $("#ntp_status_txt").text(data.ntp_sts["txt"]);
          } else if (form_type == "network_ddns") {
            $("#ddns_status_txt").text(data.ddns_sts["txt"]);
          }
        }
        alert(data.msg);
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        if (form_type == "network_basic") {
          if (XMLHttpRequest.status === 0 || error == "timeout") {
            alert(arrLangMessage.re_access);
          }
        }
      }).always(() => {
        removeLoading();
      });

    } else {
      return false;
    }
  });

  $('#network_basic').validate({
    rules: {
      ntp_select: {
        required: true
      },
      time_zone: {
        required: function () {
          return ($('select[name="ntp_select"]').val() == "on");
        }
      },
      server_ipaddress: {
        required: {
          depends: function () {
            if ($('select[name="ntp_select"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('select[name="ntp_select"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      interval: {
        required: function () {
          return ($('select[name="ntp_select"]').val() == "on");
        },
      },
      ip_auto_select: {
        required: true
      },
      my_ip: {
        required: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      netmask: {
        required: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        },
        subnetmask: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      dgw: {
        required: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        },
        dgw: {
          depends: function () {
            if ($('select[name="ip_auto_select"]').val() == "static") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      alias_ip: {
        required:{
          depends: function () {
            if ($("#alias_snm").val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: true,
        maxlength: 15
      },
      alias_snm: {
        required:{
          depends: function () {
            if ($("#alias_ip").val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        subnetmask: {
          depends: function () {
            if (this.value != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 15
      },
      mtu: {
        required: true,
        mtu: true
      },
      ip_auto_select2: {
        required: true
      },
      preferred_dns_ip: {
        required: function () {
          return ($('select[name="ip_auto_select2"]').val() == "static");
        },
        IP4Checker: true
      },
      alternate_dns_ip: {
        required: function () {
          return ($('select[name="ip_auto_select2"]').val() == "static");
        },
        IP4Checker: true
      },
      power_off:{
        required: function () {
          return ($('select[name="ip_auto_select"]').val() == "dhcp" || $('select[name="ip_auto_select2"]').val() == "dhcp");
        }
      },
      wtime: {
        required: function () {
          return ($('input[name="power_off"]').val() == "true");
        },
        range: [10, 180]
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      //error.appendTo(element.data('error_placement'));
    }
  });
  $('#network_ddns').validate({
    rules: {
      ddns: {
        required: true,
      },
      ddns_username: {
        required: function () {
          return ($('select[name="ddns"]').val() != "0");
        },
        maxlength: 16,
        alphanumericsymbols: {
          depends: function () {
            if ($('select[name="ddns"]').val() != "0") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ddns_password: {
        required: function () {
          return ($('select[name="ddns"]').val() != "0");
        },
        maxlength: 16,
        alphanumericsymbols: {
          depends: function () {
            if ($('select[name="ddns"]').val() != "0") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ddns_cycle: {
        required: function () {
          return ($('select[name="ddns"]').val() != "0");
        }
      },
      ddns_address: {
        required: function () {
          return ($('select[name="ddns"]').val() == "1");
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('select[name="ddns"]').val() == "1") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      snmp: {
        required: true,
      },
      snmp_address: {
        required: function () {
          return ($('select[name="snmp"]').val() == "true");
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('select[name="snmp"]').val() == "true") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      //error.appendTo(element.data('error_placement'));
    }
  });
  $('#network_snmp').validate({
    rules: {
      snmp: {
        required: true,
      },
      snmp_address: {
        required: function () {
          return ($('select[name="snmp"]').val() == "true");
        },
        ip_domain: {
          depends: function () {
            if ($('select[name="snmp"]').val() == "true") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32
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

function setData(data) {
  if (typeof data.ddns === 'undefined') {
    data.ddns = 0;
  }
  if (typeof data.snmp === 'undefined') {
    data.snmp = "false";
  }
  if (data.ntp_select != "off") {
    data.ntp_select = "on";
  }
  if(typeof data.power_off === 'undefined' || data.power_off !== true){
    data.power_off = false;
  }
  $.each(data, function (index, value) {
    if (index == "snmp_trap_item") {
      $.each(value, function (key, item) {
        $("#trap_item" + item).prop("checked", true);
      });
    }else if(index == "snmp"){
      $("#" + index).val(value.toString()).change();
    }else if(index == "power_off"){
      $('input[name="power_off"][value="'+value+'"]').prop('checked', true).change();
    } else if (value !== "") {
      $("#" + index).val(value).change();
    }
    
  })
}
function convertBinaryIp(ip) {
  var dividedIp = ip.split('.').reverse();
  var byte = 8;
  return dividedIp.reduce(function (accumulator, v, idx) {
    var binary = parseInt(v, 10) << byte * idx >>> 0;
    return accumulator + binary;
  }, 0);
}
function dhcp_area_change() {
  if ($("#ip_auto_select").val() == "dhcp" || $("#ip_auto_select2").val() == "dhcp") {
    $("#dhcp_op_area").removeClass("is-hidden");
  } else {
    $("#dhcp_op_area").addClass("is-hidden");
  }
}