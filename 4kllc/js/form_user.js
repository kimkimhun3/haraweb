$(function () {
  jQuery.extend(jQuery.validator.messages, {
    required: arrLangValidation.required,
  });
  //To save
  $('#save').on('click', function () {
    if (!$("#user").validate().form()) {
      return;
    }
    if (confirm(arrLangMessage.save)) {
      dispLoading("");
      var obj = $('#user').serialize();
      $.ajax({
        type: "POST",
        url: settingUrl,
        data: obj,
      }).done(function (data) {
        if (data == "OK") {
          alert(arrLangMessage.result_ok);
        } else {
          alert(data);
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

    } else {
      return false;
    }
  });

  $('#user').validate({
    rules: {
      username: {
        required: true,
        maxlength: 32,
        alphanumber: true,
      },
      new_password: {
        required: true,
        alphanumber: true,
        maxlength: 32
      },
      confirm_password: {
        required: true,
        alphanumber: true,
        maxlength: 32,
        equalTo: '#new_password',
      },
      old_password: {
        required: true,
        maxlength: 32,
      }
    },

    errorPlacement: function (error, element) {
      //error.insertAfter(element);
      // data-error_placementで指定された要素に追加
      error.appendTo(element.data('error_placement'));
    }
  });
});
