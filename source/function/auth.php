<?php
// Hàm kiểm tra xem người dùng đã đăng nhập chưa
function checkLoginStatus() {
    if (isset($_SESSION['user_id'])) {
        return true; // Người dùng đã đăng nhập
    } else {
        return false; // Người dùng chưa đăng nhập
    }
}

// Hàm để lấy tên người dùng
function getAuthList() {
    if (checkLoginStatus()) {
        echo '
               

        <div class="header-action">
            <div class="header-action-hover user_act">
                <p>Xin chào, ' . $_SESSION['username'] . '</p>
                <div class="header-action__submenu">
                    <a href="#" class="header-action__submenu-item2"id ="logout"  onclick="logout()" name="logout">Đăng xuất </a>
                </div>
            </div>
        </div>



        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            function logout() {
                $.ajax({
                    url: "function/logout_func.php",
                    type: "POST",
                    success: function(response) {
                        if (response.trim() === "Đăng xuất thành công") {
                            window.location.href = "index.php";
                        } else {
                            alert("Có lỗi xảy ra khi đăng xuất: " + response);
                        }
                    },
                    error: function() {
                        alert("Không thể kết nối server.");
                    }
                });
            }
        </script>
      
        ';
    } else {
        echo '
        <div class="header-action">
            <a id="login" href="login.php">Đăng Nhập</a> /
            <a id="signup" href="signup.php">Đăng Ký</a>
        </div>
       
        ';
    }
}
  
  
?> 
