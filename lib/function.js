function LoginAdmin() {
    const username = $("#username").val();
    const password = $("#password").val();

    $.ajax({
        type: "post",
        url: "AjaxForwarder.php?ajax=AdminLogin",
        dataType: "json",
        cache: false,
        data: {user: username, pass: password},
        success: function (msg) {
            if (msg.status === "1") {
                location.href = 'dashboard.php';
            } else {
                $("#ErrorRes").html(msg.mess);
            }
        },
        error: function () {
            $("#ErrorRes").html("<div class='alert alert-danger'>خطا در ارتباط با سرور</div>");
        }
    });
}

function RegisterAdmin() {
    const username = $("#reg_username").val();
    const password = $("#reg_password").val();
    const confPassword = $("#reg_conf_password").val();

    $.ajax({
        type: "post",
        url: "AjaxForwarder.php?ajax=AdminRegister",
        dataType: "json",
        cache: false,
        data: {user: username, pass: password, Cpass: confPassword},
        success: function (msg) {
            if (msg.status === "1") {
                $("#RegisterRes").html(msg.mess);
                setTimeout(function () {
                    location.href = 'index.php';
                }, 800);
            } else {
                $("#RegisterRes").html(msg.mess);
            }
        },
        error: function () {
            $("#RegisterRes").html("<div class='alert alert-danger'>خطا در ارتباط با سرور</div>");
        }
    });
}
