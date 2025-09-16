function tryLogin() {
    let un = $("#txtUsername").val();
    let pw = $("#txtPassword").val();
    if (un.trim() !== "" && pw.trim() !== "") {
        $.ajax({
            url: "ajaxhandler/loginAjax.php",
            type: "POST",
            dataType: "json",
            data: { user_name: un, password: pw, action: "verifyUser" },
            beforeSend: function () {
                $("#diverror").removeClass("applyerrordiv");
                $("#lockscreen").addClass("applylockscreen");
            },
            success: function (rv) {
                $("#lockscreen").removeClass("applylockscreen");
                if (rv['status'] === "ALL OK") {
                    if (rv['user_type'] === "admin") {
                        document.location.replace("adminDashboard.php");
                    } else {
                        document.location.replace("home.php");
                    }
                } else {
                    $("#diverror").addClass("applyerrordiv");
                    $("#errormessage").text(rv['status']);
                }
            },
            error: function () {
                alert("Oops, something went wrong");
            },
        });
    }
}

$(function () {
    // ✅ Input validation (enable/disable login button color)
    $(document).on("keyup", "input", function () {
        $("#diverror").removeClass("applyerrordiv");
        let un = $("#txtUsername").val();
        let pw = $("#txtPassword").val();
        if (un.trim() !== "" && pw.trim() !== "") {
            $("#btnLogin").removeClass("inactivecolor");
            $("#btnLogin").addClass("activecolor");
        } else {
            $("#btnLogin").removeClass("activecolor");
            $("#btnLogin").addClass("inactivecolor");
        }
    });

    // ✅ Handle login button click
    $(document).on("click", "#btnLogin", function () {
        tryLogin();
    });

    // ✅ Handle Enter key on username or password input
    $(document).on("keydown", "input", function (e) {
        if (e.key === "Enter") {
            tryLogin();
        }
    });
});
