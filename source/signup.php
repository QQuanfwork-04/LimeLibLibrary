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
        <title>Trang Đăng Ký</title>
        <script>
        $(document).ready(function () {
            $("#signup-btn").on("click", function (e) {
                e.preventDefault();
                const username = $("#username").val().trim();
                const email = $("#email").val().trim();
                const pass1 = $("#pass1").val();
                const pass2 = $("#pass2").val();
                const phone = $("#phone").val().trim();
            
                if (pass1 !== pass2) {
                    alert("Mật khẩu nhập lại không khớp.");
                    return;
                }
            
                $.ajax({
                    url: 'function/signup_func.php',
                    type: 'POST',
                    data: {
                        username: username,
                        email: email,
                        pass1: pass1,  
                        pass2: pass2,   
                        phone: phone,
                    },
                    success: function (response) {
                        const trimmedResponse = response.trim();
                        if (trimmedResponse === "Success") {
                            alert("Đăng ký thành công!");
                            window.location.href = "login.php";
                        } else {
                            alert(trimmedResponse);
                        }
                    },
                    error: function () {
                        alert("Có lỗi xảy ra. Vui lòng thử lại.");
                    }
                });
            });
        });
        </script>


    </head>
    <body>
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
                        <a id = "Register" href="signup">Đăng Ký</a>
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
                <div class="signup-container">
                    <!-- Cột trái -->
                    <div class="signup-left">
                        <h3>Đăng ký bằng</h3>
                        <button class="btn-social gmail"><i class="fa fa-envelope"></i> Gmail</button>
                        <button class="btn-social facebook"><i class="fa-brands fa-facebook"></i> Facebook</button>
                    </div>

                    <!-- Cột phải -->
                    <div class="signup-right">
                        <h2>Đăng Ký</h2>
                        <form method="POST">
                            <label for="username">username: </label>
                            <input type="text" name="username" id="username" placeholder="Nhập tên người dùng">
                            </br>
                            <label for="email">Email:</label>
                            <input type="text" name="email" id="email" placeholder="Nhập email">
                            </br>
                            <label for="pass1">Password:</label>
                            <input type="password" name="pass1" id="pass1" placeholder="Nhập mật khẩu">
                            </br>
                            <label for="pass2">RePass</label>
                            <input type="password" name="pass2" id="pass2" placeholder="Nhập lại mật khẩu">
                            </br>
                            <label for="phone">Số điện thoại:</label>
                            <input type="text" name="phone" id="phone" placeholder="Nhập số điện thoại">
                            <br>
                            <button type="button" id="signup-btn" class="btnn"><strong>Đăng Ký</strong></button>

                            <div class="extra-links">
                                <span>Nếu bạn đã có tài khoản <a href="login.php">Đăng nhập</a></span>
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
    </body>
</html>