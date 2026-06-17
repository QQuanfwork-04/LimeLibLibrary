<!--page detail-->
<?php 
session_start();
include 'function/index_func.php';
include 'function/auth.php'; // Phải được gọi trước bất kỳ HTML nào
?>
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
        <title>Lime Leaf Library</title>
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
                            <li class="header-detail-item"><a href="#info-content" class="header-detail-link">Giới thiệu về LimeLeaf</a></li>
                            <li class="header-detail-item"><a href="#policy" class="header-detail-link">Chính sách mượn/trả sách</a></li>
                            <!--<li class="header-detail-item"><a href="#" class="header-detail-link">Chính sách mượn/trả sách</a></li>
                            <li class="header-detail-item"><a href="#" class="header-detail-link">Chính sách mượn/trả sách</a></li>-->
                        </ul>
                    </div>
                    <!--login/register-->
                    <?php getAuthList(); ?>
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
                        <p>Danh Mục<p>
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
                        <?php if (isset($_SESSION['username'])): ?>
                            <span class="username">Xin chào, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                            <ul class="header-setting-list">
                                <li class="header-setting-items">
                                    <a href="profile.php" class="header-setting-link">Check Profile</a>
                                </li>
                            </ul>
                        <?php else: ?>
                            <i class="fa-solid fa-bars"></i>
                        <?php endif; ?>
                    </div>

                </nav>
                <div id="info-content">
                    <div class="content">
                        <h1>Giới thiệu về LimeLeaf Library</h1>
                        <p>LimeLeaf Library – Đọc hôm nay, dẫn lối ngày mai.
                            📚 LimeLeaf Library – Khám phá tri thức, mở lối tương lai!
                            Chào mừng bạn đến với LimeLeaf Library, không gian tri thức số hiện đại, nơi bạn có thể dễ dàng tìm kiếm, mượn và quản lý sách chỉ với vài cú nhấp chuột. Chúng tôi mang đến kho sách phong phú, bao gồm sách học thuật, kỹ năng sống, công nghệ, văn học và nhiều thể loại hấp dẫn khác – tất cả được sắp xếp khoa học, giúp bạn tìm thấy điều mình cần trong tích tắc.
                            Không chỉ là một thư viện trực tuyến, LimeLeaf Library còn là người bạn đồng hành trên hành trình học tập và khám phá. Với giao diện thân thiện, tốc độ truy cập nhanh, và hệ thống quản lý thông minh, chúng tôi đảm bảo trải nghiệm tiện lợi, dễ dàng cho cả người dùng cá nhân lẫn quản trị viên.</p>
                            <p>📖 Tra cứu tức thì – Không còn lo mất thời gian tìm kiếm.</p>
                            <p>🔐 Quản lý an toàn – Dữ liệu được bảo mật và cập nhật liên tục.</p>
                            <p>🌍 Truy cập mọi lúc, mọi nơi – Thư viện luôn trong tầm tay bạn.</p>
                            <p>LimeLeaf Library – Nơi kết nối kiến thức, chắp cánh tương lai!</p>
                    </div>
                    <div class="divider"></div>
                    <div class="info-admin">
                        <img src="book's image/admin.jpg" width=250px height=250px>
                        <p>Admin</p>
                        <p>Lime-Chan 🍋</p>
                        <p>Admin trang LimeLeaf Library</p>
                        <p><i class="fa-solid fa-envelope"></i>: limeleaflib@gmail.com</p>
                        <p>Slogan: It's going to be better </p>
                    </div>            
                </div>
                <div id="policy">
                    <div class="policy-content">
                        <h1>📚 Chính sách mượn/trả sách của LimeLeaf Library</h1>
                        <ol>
                            <li>Đối tượng được mượn sách</li>
                                <ul>
                                    <li>Thành viên đã đăng ký tài khoản và xác thực thông tin cá nhân.</li>
                                    <li>Người dùng tuân thủ đầy đủ nội quy thư viện.</li>
                                </ul>
                            <li>Số lượng và thời gian mượn</li>
                                <ul>
                                    <li>Số sách tối đa: 05 cuốn/lần mượn.</li>
                                    <li>Thời hạn mượn: 14 ngày cho mỗi cuốn.</li>
                                    <li>Gia hạn: Có thể gia hạn thêm 7 ngày nếu sách chưa có người đặt trước.</li>
                                </ul>
                            <li>Quy định trả sách</li>
                                <ul>
                                    <li>Sách phải được giữ nguyên hiện trạng như khi mượn.</li>
                                    <li>Trễ hạn: Phạt 5.000 VNĐ/ngày/cuốn.</li>
                                </ul>
                            <li>Trường hợp đặc biệt</li>
                                <ul>
                                    <li>- <strong>Mất sách:</strong> Thành viên phải bồi thường bằng sách cùng loại hoặc thanh toán theo giá bìa + 20% phí xử lý.</li>
                                    <li>- <strong>Hư hỏng:</strong> Bồi thường tùy theo mức độ (tối đa bằng giá sách).</li>
                                </ul>
                            <li>Hỗ trợ và liên hệ</li>
                            <ul>
                                <li>- Thành viên có thể kiểm tra lịch sử mượn/trả và gia hạn online qua website LimeLeaf Library.</li>
                                <li>- Mọi thắc mắc vui lòng liên hệ <i class="fa-solid fa-envelope"></i> <a href="#">support@limeleaflibrary.com</a></li>
                            </ul>
                        </ol>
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