<?php
session_start(); // Phải được gọi trước bất kỳ HTML nào
include 'function/index_func.php';
include 'function/auth.php';
require_once 'function/connect_database.php';


// Kiểm tra và lấy id tin tức từ URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Bài viết không hợp lệ.');
}

$news_id = (int)$_GET['id'];

// Kết nối CSDL
$conn = connect_database();

// Truy vấn dữ liệu chi tiết
$sql = "SELECT title, content, created_at FROM news WHERE news_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();

// Kiểm tra có dữ liệu hay không
if ($result->num_rows === 0) {
    die('Bài viết không tồn tại.');
}

$row = $result->fetch_assoc();
$title   = htmlspecialchars($row['title']);
$content = nl2br($row['content']); // Giữ xuống dòng từ database
$date    = date("d/m/Y H:i", strtotime($row['created_at']));

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> - LimeLeaf</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website thư viện trực tuyến cung cấp sách,truyện tài liệu học tập và dịch vụ mượn sách nhanh chóng.">        <meta name="keywords" content="thư viện, sách online, mượn sách">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="js/jquery3.7.1.js"></script>
    <script src="icon/fontawesome-free-7.0.0-web/js/all.js" ></script>
    <script src="js/index.js"></script>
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
                <main class="news-detail">
                    <h1><?php echo $title; ?></h1>
                    <p class="news-date">Đăng ngày: <?php echo $date; ?></p>
                    <div class="news-content">
                        <?php echo $content; ?>
                    </div>

                    <p><a href="index.php">← Quay lại trang chủ</a></p>
                </main>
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
    </body>
</html>

