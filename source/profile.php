<!--pagehome-->
<?php 
session_start(); // Phải được gọi trước bất kỳ HTML nào
require_once "function/dataProfile.php";
include 'function/auth.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$profile = get_user_profile($user_id);
$genderMap = [
    'M' => 'Nam',
    'F' => 'Nữ',
    'O' => 'Khác'
];


?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Website thư viện trực tuyến cung cấp sách,truyện tài liệu học tập và dịch vụ mượn sách nhanh chóng.">
        <meta name="keywords" content="thư viện, sách online, mượn sách">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/detail.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <script src="js/jquery3.7.1.js"></script>
        <script src="icon/fontawesome-free-7.0.0-web/js/all.js" ></script>
        <script src="js/index.js"></script>
        <script src="js/slideshow.js"></script>
        <title>Trang cá nhân của bạn</title>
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
                    <!--login/signup-->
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
                <div class="profile-page">
                    <div class="profile-header">
                        <div class="avatar">
                            <img src="<?= $profile['avatar'] ?? 'assets/default-avatar.png' ?>" alt="Avatar">
                        </div>
                        <div class="info">
                            <h2>Thông tin cá nhân</h2>
                            <p><strong>Họ và tên:</strong> <?= htmlspecialchars($profile['fullname'] ?? '') ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($profile['email']) ?></p>
                            <p><strong>Ngày sinh:</strong> <?= htmlspecialchars($profile['birthday'] ?? '') ?></p>
                            <p><strong>Giới tính:</strong> <?= htmlspecialchars($genderMap[$profile['gender']] ?? 'Chưa cập nhật') ?></p>
                            <button id="toggleEditBtn">Chỉnh sửa thông tin</button>
                            <button>Đổi mật khẩu</button>
                        </div>
                    </div>
                    <!-- Form ẩn -->
                <div id="editForm" class="modal" style="display:none;">
                    <form action="function/update_profile.php" method="POST">
                        <label>Họ và tên</label>
                        <input type="text" name="fullname" value="<?= htmlspecialchars($profile['fullname'] ?? '') ?>">
                        <br>
                        <label>Ngày sinh</label>
                        <input type="date" name="birthday" value="<?= htmlspecialchars($profile['birthday'] ?? '') ?>">
                        <br>
                        <label>Giới tính</label>
                        <select name="gender" id="gender">
                            <option value="M" <?= ($profile['gender'] ?? '') === 'M' ? 'selected' : '' ?>>Nam</option>
                            <option value="F" <?= ($profile['gender'] ?? '') === 'F' ? 'selected' : '' ?>>Nữ</option>
                            <option value="O" <?= ($profile['gender'] ?? '') === 'O' ? 'selected' : '' ?>>Khác</option>
                        </select>
                        <br>
                        <button type="submit">Lưu</button>
                        <button type="button" onclick="document.getElementById('editForm').style.display='none'">Hủy</button>
                    </form>
                </div>
                    <div class="borrowed-books">
                        <h3>Danh sách đã mượn: <a href="borrow_list.php">Xem thêm</a></h3>
                        <div class="book-list scroll-horizontal">
                            <?php 
                                if (isset($_SESSION['user_id'])) {
                                    get_borrowed_books($_SESSION['user_id']);
                                } else {
                                    echo "<p>Bạn chưa đăng nhập.</p>";
                                }
                            ?>
                        </div>
                    </div>

                    <div class="favorite-books">
                        <h3>Danh sách yêu thích:</h3>
                        <div class="book-list">
                            <?php 
                                if (isset($_SESSION['user_id'])) {
                                    get_favorite_books($_SESSION['user_id']);
                                } else {
                                    echo "<p>Bạn chưa đăng nhập.</p>";
                                }
                            ?>
                        </div>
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
        <script src="js/index.js"></script>
        <script>
            document.getElementById("toggleEditBtn").addEventListener("click", function() {
                const form = document.getElementById("editForm");
                form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
            });
        </script>
    </body>
</html>
