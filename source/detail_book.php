<!--page detailbook-->
<?php 
session_start(); // Phải được gọi trước bất kỳ HTML nào
include 'function/load_detail_book.php';
include 'function/auth.php';
tang_luot_xem();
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
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <script src="js/jquery3.7.1.js"></script>
        <script src="icon/fontawesome-free-7.0.0-web/js/all.js" ></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="js/index.js"></script>
        <script src="js/slideshow.js"></script>
        <title>Trang chi tiết sách</title>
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
                <div class ="main-detail">
                    <div class="smallcontainer single-product">
                        <div class ="row">
                            <?php get_hinh_anh_chi_tiet()?>
                            <div class="col-21">
                                <?php get_thong_tin_chi_tiet() ?>
                                <div class="book-btn">
                                    <button type="button" id="lovebtn" class="btn-fav" data-book-id="<?php echo htmlspecialchars($_GET['id']); ?>">
                                         <strong>Thêm vào yêu thích</strong><i class="fa fa-heart" id="loveicon" ></i>
                                    </button> 
                                    <button type="button" id="borrowbtn" class="btn-br" data-book-id="<?php echo htmlspecialchars($_GET['id']); ?>">
                                        <i class="fa fa-book"></i> <strong>Mượn</strong>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
                <div class="review-form">
                <h2>Cho 3L 🍋 một bình luận và đánh giá nhé </h2>
                <form id="commentForm" method="POST">
                    <input type="hidden" name="book_id" value="<?php echo $_GET['id']; ?>">
                    <div class="form-group">
                        <label for="name">Biệt danh của bạn</label>
                        <input type="text" id="name" name="name" required class="input-field">
                    </div>
                    <div class="form-group1">
                        <label for="rating">Đánh giá:</label>
                        <div class="rating">
                            <span class="star" data-value="1">&#9733;</span>
                            <span class="star" data-value="2">&#9733;</span>
                            <span class="star" data-value="3">&#9733;</span>
                            <span class="star" data-value="4">&#9733;</span>
                            <span class="star" data-value="5">&#9733;</span>
                        </div>
                        <input type="hidden" id="rating" name="rating" value="5">
                    </div>
                    <div class="form-group">
                        <label for="comment">Bình luận:</label>
                        <textarea id="comment" name="comment" rows="4" required class="input-field"></textarea>
                    </div>
                    <div class="btn-container">
                        <button type="submit" id="add_cmt"class="btn1">Gửi bình luận</button>
                    </div>
                </form>

                <!-- Phần bình luận -->
                <div class="comments-section">
                    <h2>Bình luận của thành viên</h2>
                    <div id="comments-list">
                        <!-- Nơi hiển thị bình luận -->
                         <?php load_comments();?>
                    </div> 
                </div>
            </div>
            <div class="book-rand">
                <h2>Có thể bạn thích: </h2>
                <div class="book-list">
                    <!--sách random-->
                    <?php get_books(); ?>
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
