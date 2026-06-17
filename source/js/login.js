$(document).ready(function() {
    $("#loginbtn").click(function(e) {
        console.log("đăng nhập");
        e.preventDefault();
        $.ajax({
            url: 'function/login_func.php',
            type: 'POST',
            data: {
                username: $('#username').val(),
                password: $('#password').val()
            },
            success: function(response) {
        console.log("Server trả về:", response);

        if (response.indexOf("Admin đăng nhập thành công") !== -1) {
            window.location.href = "admin_dashboard.php";
        } else if (response.indexOf("User đăng nhập thành công") !== -1) {
            window.location.href = "index.php";
        } else {
            $('#message').html(response); // hiển thị lỗi
        }
    },
            error: function(xhr, status, error) {
                $('#message').html("An error occurred. Please try again.");
            }
        });
    });


});