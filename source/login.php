<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Website thư viện trực tuyến cung cấp sách,truyện tài liệu học tập và dịch vụ mượn sách nhanh chóng.">
        <meta name="keywords" content="thư viện, sách online, mượn sách">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <script src="js/jquery3.7.1.js"></script> 
        <script src="icon/fontawesome-free-7.0.0-web/js/all.js" ></script>
        <script src="js/index.js"></script>
        <script src="js/slideshow.js"></script>
        <title>Trang Đăng Nhập</title>
    </head>
    <body>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

         <div class="LibLime">
            <header class="header">
                <div class="header-top-right">
                    <!--logo-->
                    <div class="logo">
                        <a href="index.php" title="Logo website" target="_self">
                            <img src="logoweb/Logoch.jpg" alt="logo" title="logo LimeLeaf" height = 100px width = 200px/>
                        </a> 
                    </div>
                </div>
                <div class="header-top-left">
                    <!--search-->
                    <div class="header-search">
                        <input id="search-box" type="text" placeholder="Tìm kiếm sách..." />
                        <button id="search-icon"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    <!--detail about lib-->
                    <div class="header-detail">
                        <p>Giới thiệu về thư viện</p>
                        <ul class="header-detail-list">
                            <li class="header-detail-item"><a href="detail.php" class="header-detail-link">Giới thiệu về LimeLeaf</a></li>
                            <li class="header-detail-item"><a href="detail.php" class="header-detail-link">Chính sách mượn/trả sách</a></li>
                            <!--<li class="header-detail-item"><a href="#" class="header-detail-link">Chính sách mượn/trả sách</a></li>
                            <li class="header-detail-item"><a href="#" class="header-detail-link">Chính sách mượn/trả sách</a></li>-->
                        </ul>
                    </div>
                    <!--login/register-->
                    <div class="header-action">
                        <a id = "login" href="login.php">Đăng Nhập</a> /
                        <a id = "Register" href="signup.php">Đăng Ký</a>
                    </div>
                </div>
            </header>
            <div class="middle-content">
                <nav class="header-nav">
                    <!--home-->
                    <div class="header-home">
                        <p><a href="index.php">Trang chủ</a></p>
                    </div>
                    <!-- catagory-->
                    <div class="header-catagory">
                        <p><a href="#menucatag">Danh Mục</a><p>
                            <ul class="header-catagory-list">
                                <li class="header-catagory-item"><a href="category_book.php?id=7" class="header-catagory-link"> Văn Học Việt Nam </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=5" class="header-catagory-link"> Văn Học Nước Ngoài </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=1" class="header-catagory-link"> Công Nghệ Thông Tin </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=2" class="header-catagory-link"> Tâm Lý Học </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=6" class="header-catagory-link"> Truyện tranh/Tiểu thuyết </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=4" class="header-catagory-link"> Sách Kỹ Năng Sống </a></li>
                                <li class="header-catagory-item"><a href="category_book.php?id=3" class="header-catagory-link"> Luật </a></li>
                            </ul>
                    </div>
                    <!--tag-->
                    <div class="header-tag">
                        <p>Thể loại</p>
                        <ul class="header-tag-list">
                            <li class="header-tag-item"><a href="tag_book.php?id=4" class="header-tag-link">Trinh Thám</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=1" class="header-tag-link">Kỹ Thuật</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=2" class="header-tag-link">Máy Tính</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=3" class="header-tag-link">Tâm Lý</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=5" class="header-tag-link">Tình Cảm</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=6" class="header-tag-link">Đời Sống</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=7" class="header-tag-link">Hồi Ký - Tùy Bút</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=8" class="header-tag-link">Ngoại Ngữ</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=9" class="header-tag-link">Huyền Bí- Giả Tưởng</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=10" class="header-tag-link">Lịch Sử</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=11" class="header-tag-link">Chính Trị</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=12" class="header-tag-link">Luật Pháp</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=13" class="header-tag-link">Marketing</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=14" class="header-tag-link">Thể Thao</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=15" class="header-tag-link">Tài Liệu Học Tập</a></li>
                            <li class="header-tag-item"><a href="tag_book.php?id=16" class="header-tag-link">Giáo dục</a></li>
                        </ul>
                    </div>
                    <!--author-->
                    <div class="header-author">
                        <p><a href="author_list.php" class="header-author-link">Tác giả</a></p>
                    </div>
                    <!--setting-->
                    <div class="header-setting">
                        <i class="fa-solid fa-bars"></i>
                    </div>
                </nav>
                <div class="login-container">
                    <!-- Cột trái -->
                    <div class="login-left">
                        <h3>Đăng nhập bằng</h3>
                        <button class="btn-social gmail"><i class="fa fa-envelope"></i> Gmail</button>
                        <button class="btn-social facebook"><i class="fa-brands fa-facebook"></i> Facebook</button>
                    </div>

                    <!-- Cột phải -->
                    <div class="login-right">
                        <h2>Đăng nhập</h2>
                        <form method="POST">
                            <label for="username">Username:</label>
                            <input type="text" name="username" id="username" placeholder="Nhập tên người dùng:">
                            </br>
                            <label for="password">Password:</label>
                            <input type="password" name="password" id="password" placeholder="Nhập mật khẩu">
                            </br>
                            <button type="button" id="loginbtn"class="btnn"><strong>Đăng Nhập</strong></button>

                            <div class="extra-links">
                                <a href="#">Quên mật khẩu</a> |
                                <span>Nếu bạn chưa có tài khoản <a href="signup.php">Đăng ký</a></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
         </div>
            <!--footer-->
            <footer class="footer">
                <div class = "footer-content">
                    <div class="footer-link">
                        <p><a href ="#">Chính sách mượn/trả của thư viện</a></p>
                        <p><a href="https://www.facebook.com/limeleaf.library/">Đăng ký theo dõi page Facebook <i class="fa-brands fa-facebook"></i>LimeLeaf Lady</a></p>
                        <p><a href="https://www.instagram.com/limeleaf.library">Follow page Intagram <i class="fab fa-instagram"></i>LimeLeaf Lady</a></p>
                        <p><a href="#">Đăng ký nhận gmail và support tại <i class="fa-solid fa-envelope"></i>support@limeleaf.com</a></p>
                    </div>
                    <div class="footer-contact">
                        <p>Liên hệ qua SĐT <i class = "fa-solid fa-phone"></i> 0975610621</p>
                        <p>Liên hệ qua gmail <i class = "fa-solid fa-envelope"></i> limeleaf@gmail.com</p>
                    </div>
                </div>
            </footer>
  <script>
    $(document).ready(function() {
    $("#loginbtn").click(function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "function/login_func.php",
            dataType: "json", // 👈 quan trọng
            data: {
                username: $('#username').val(),
                password: $('#password').val()
            },
            success: function(response) {
                console.log("Kq:", response);

                if (response.success) {
                    alert(response.message);
                    console.log("KQ role:", response.role);

                    if (response.role == 1) {
                        window.location.href = "admin_dashboard.php";
                    } else {
                        window.location.href = "index.php";
                    }
                } else {
                    $('#message').html(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.log("AJAX error:", error);
                alert("Lỗi đăng nhập");
            }
        });
    });
});

  </script>
    </body>

</html>