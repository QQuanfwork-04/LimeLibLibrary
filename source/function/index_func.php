<?php
include 'connect_database.php';
//category
function getIndexData() {
    if (isset($_GET['id'])) {   // id danh mục
        $categoryId = intval($_GET['id']);
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $conn = connect_database();

        // 🔹 Lấy thông tin danh mục (id + name)
        $sql_category = "SELECT category_id, name, description FROM categories WHERE category_id = ?";
        $stmt_cat = $conn->prepare($sql_category);
        $stmt_cat->bind_param("i", $categoryId);
        $stmt_cat->execute();
        $result_cat = $stmt_cat->get_result();
        $category = $result_cat->fetch_assoc();
        $stmt_cat->close();

        // 🔹 Lấy danh sách sách trong danh mục
        $sql = "
            SELECT 
                b.book_id, 
                b.title, 
                b.description, 
                b.book_image,
                b.quantity,
                b.views,
                b.status,
                b.created_at,
                a.author_id,
                a.name AS author_name,
                GROUP_CONCAT(t.name SEPARATOR ', ') AS tags,
                GROUP_CONCAT(t.tag_id SEPARATOR ',') AS tag_ids
            FROM books b
            JOIN book_categories bc ON b.book_id = bc.book_id
            JOIN categories c ON bc.category_id = c.category_id
            JOIN authors a ON b.author_id = a.author_id
            LEFT JOIN book_tags bt ON b.book_id = bt.book_id
            LEFT JOIN tags t ON bt.tag_id = t.tag_id
            WHERE bc.category_id = ?
            GROUP BY b.book_id
            LIMIT $limit OFFSET $offset
        ";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();

        $books = [];
        while ($row = $result->fetch_assoc()) {
            $books[] = $row;
        }

        // Đếm tổng số sách
        $sql_count = "
            SELECT COUNT(*) AS total
            FROM books b
            JOIN book_categories bc ON b.book_id = bc.book_id
            WHERE bc.category_id = ?
        ";
        $stmt_count = $conn->prepare($sql_count);
        $stmt_count->bind_param("i", $categoryId);
        $stmt_count->execute();
        $count_result = $stmt_count->get_result();
        $total_books = $count_result->fetch_assoc()['total'];
        $total_pages = ceil($total_books / $limit);

        // ✅ Hiển thị breadcrumb (lấy từ bảng categories)
        echo '<div class="breadcrumb-2">';
        echo '<p><a href="index.php">Trang chủ</a></p>';
        echo '<p> / </p>';
        echo '<p id="danhmuc">
                <a href="category_book.php?id=' . $category['category_id'] . '" 
                   data-id="' . $category['category_id'] . '">' 
                   . htmlspecialchars($category['name']) . 
                '</a>
              </p>';
        echo '</div>';
        echo '<div class="author-intro">';
        echo '<div class="author-info">';
        echo '  <h2>' . htmlspecialchars($category['name']) . '</h2>';
        if (!empty($category['description'])) {
            echo '  <p>' . nl2br(htmlspecialchars($category['description'])) . '</p>';
        }
        echo '</div>';
        echo '</div>';
        echo '<div class="books-container">'; 
        // ✅ Hiển thị sách
        if (!empty($books)) {
            foreach ($books as $book) {
                echo '<div class="book-item">';
                echo '   <div class="book-left">';
                echo '       <img src="' . htmlspecialchars($book['book_image']) . '" alt="Book Image">';
                echo '   </div>';
                echo '   <div class="book-right">';
                echo '       <h3>' . htmlspecialchars($book['title']) . '</h3>';
                echo '      <p><strong>Tác giả:</strong> <a href="author_book.php?id=' . urlencode($book['author_id']) . '">'. htmlspecialchars($book['author_name']) . '</a></p>';
                /*hiển thị tags*/
                if (!empty($book['tags'])) {
                    echo '<p><strong>Thể loại:</strong> ';
                    $tagList = explode(',', $book['tags']);
                    $totalTags = count($tagList);
                    $tagIdList = explode(',', $book['tag_ids']);
                    $current = 0;
                    foreach ($tagList as $i => $tag) {
                        $tag = trim($tag);
                        $tagId = trim($tagIdList[$i] ?? '');
                        echo '<a href="tag_book.php?id=' . $tagId . '" class="tag">'
                            . htmlspecialchars($tag) . '</a> ';
                    // Thêm dấu , trừ khi là tag cuối
                    if ($current < $totalTags - 1) {
                        echo ', ';
                    }
                    $current++;
                    }
                    echo '</p>';
                }
                echo '       <p><strong>Mô tả:</strong> ' . htmlspecialchars(mb_strimwidth($book['description'], 0, 250, "...")) . '</p>';
                echo '       <div class="book-actions">';
                echo '           <a href="detail_book.php?id=' . $book['book_id'] . '" class="btn-detail">Chi tiết</a>';
                echo '       </div>';
                echo '   </div>';
                echo '</div>';
            }

            // ✅ Phân trang
            echo '<div class="pagination">';
            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == $page) {
                    echo '<a href="?id=' . $categoryId . '&page=' . $i . '" class="active">' . $i . '</a> ';
                } else {
                    echo '<a href="?id=' . $categoryId . '&page=' . $i . '">' . $i . '</a> ';
                }
            }
            echo '</div>';
        } else {
            echo '<p>Không có sách nào trong danh mục này.</p>';
        }

        $stmt->close();
        $stmt_count->close();
        $conn->close();
    }
}

//lấy sách theo tag
function get_book_tag($limit = 6, $offset = 0) {
    if (isset($_GET['id'])) {
        $tagId = intval($_GET['id']);
        $conn = connect_database();

        // Lấy tên tag từ bảng tags (dùng sql_tag)
        $sql_tag = "SELECT tag_id, name FROM tags WHERE tag_id = ?";
        $stmt_tag = $conn->prepare($sql_tag);
        $stmt_tag->bind_param("i", $tagId);
        $stmt_tag->execute();
        $result_tag = $stmt_tag->get_result();
        $tag = $result_tag->fetch_assoc();
        $stmt_tag->close();

          // --------- Tính tổng số sách để phân trang ----------
        $sql_count = "
            SELECT COUNT(DISTINCT b.book_id) AS total
            FROM books b
            JOIN book_tags bt ON b.book_id = bt.book_id
            WHERE bt.tag_id = ?
        ";
        $stmt_count = $conn->prepare($sql_count);
        $stmt_count->bind_param("i", $tagId);
        $stmt_count->execute();
        $result_count = $stmt_count->get_result();
        $row_count = $result_count->fetch_assoc();
        $total_books = $row_count['total'];
        $stmt_count->close();

        $total_pages = ceil($total_books / $limit);
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        // Query lấy sách theo tag
        $sql = "
            SELECT 
                b.book_id, 
                b.title, 
                b.description, 
                b.book_image,
                b.quantity,
                b.views,
                b.status,
                b.created_at,
                a.author_id,
                a.name AS author_name,
                c.category_id,
                c.name AS category_name,
                GROUP_CONCAT(t.name ORDER BY t.tag_id SEPARATOR ', ') AS tags,
                GROUP_CONCAT(t.tag_id ORDER BY t.tag_id SEPARATOR ',') AS tag_ids
            FROM books b
            JOIN authors a ON b.author_id = a.author_id
            JOIN categories c ON b.category_id = c.category_id
            JOIN book_tags bt ON b.book_id = bt.book_id
            JOIN tags t ON bt.tag_id = t.tag_id
            WHERE bt.tag_id = ?
            GROUP BY b.book_id
            LIMIT ? OFFSET ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $tagId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        // Breadcrumb (chỉ dùng $tag, không dùng $book)
        echo '<div class="breadcrumb-2">';
        echo '<p><a href="index.php">Trang chủ</a></p>';
        echo '<p>/</p>';
        if ($tag) {
            echo '<p id="tag">
                    <a href="tag_book.php?id=' . $tag['tag_id'] . '" 
                       data-id="' . $tag['tag_id'] . '">' 
                       . htmlspecialchars($tag['name']) . 
                    '</a>
                  </p>';
        }
        echo '</div>';

        // Danh sách sách
        echo '<div class="books-container">';
        if ($result->num_rows > 0) {
            while ($book = $result->fetch_assoc()) {
                echo '<div class="book-item">';
                echo '  <div class="book-left">';
                echo '      <img src="' . htmlspecialchars($book['book_image']) . '" alt="Book Image">';
                echo '  </div>';
                echo '  <div class="book-right">';
                echo '      <h3>' . htmlspecialchars($book['title']) . '</h3>';
                echo '      <p><strong>Tác giả:</strong> <a href="author_book.php?id=' . urlencode($book['author_id']) . '">'. htmlspecialchars($book['author_name']) . '</a></p>';
                echo '      <p><strong>Danh mục:</strong> <a href="category_book.php?id=' . $book['category_id'] . '">' . htmlspecialchars($book['category_name']) . '</a></p>';
                
                // Tags
                if (!empty($book['tags'])) {
                    echo '<p><strong>Thể loại:</strong> ';
                    $tagList = explode(',', $book['tags']);
                    $tagIdList = explode(',', $book['tag_ids']);
                    foreach ($tagList as $i => $tagName) {
                        $tagName = trim($tagName);
                        $tagItemId = trim($tagIdList[$i]);
                        echo '<a href="tag_book.php?id=' . $tagItemId . '" class="tag">' . htmlspecialchars($tagName) . '</a> ';
                    }
                    echo '</p>';
                }

               echo '       <p><strong>Mô tả:</strong> ' . htmlspecialchars(mb_strimwidth($book['description'], 0, 250, "...")) . '</p>';
                echo '       <div class="book-actions">';
                echo '           <a href="detail_book.php?id=' . $book['book_id'] . '" class="btn-detail">Chi tiết</a>';
                echo '       </div>';
                echo '  </div>';
                echo '</div>';
            }
             // --------- Phân trang ----------
            if ($total_pages > 1) {
                echo '<div class="pagination">';
                for ($i = 1; $i <= $total_pages; $i++) {
                    if ($i == $page) {
                        echo '<a href="tag_book.php?id=' . $tagId . '&page=' . $i . '" class="active">' . $i . '</a> ';
                    } else {
                        echo '<a href="tag_book.php?id=' . $tagId . '&page=' . $i . '">' . $i . '</a> ';
                    }
                }
                echo '</div>';
            }
        } else {
            echo '<p>Không có sách nào trong tag này.</p>';
        }
        echo '</div>';

        $stmt->close();
        $conn->close();
    }
}

// Lấy danh sách tác giả theo alphabet
function get_authors_by_alphabet() {
    $conn = connect_database();

    // Hiển thị dãy alphabet A-Z
    $alphabet = range('A', 'Z');
    echo '<div class="author-alphabet">';
    foreach ($alphabet as $letter) {
        echo '<a href="author_list.php?letter=' . $letter . '">' . $letter . '</a> ';
    }
    echo '</div>';
    echo '<hr>';

    // Xác định chữ cái được chọn (nếu không chọn thì null)
    $letter = isset($_GET['letter']) ? $_GET['letter'] : null;

    if ($letter) {
        // Query tác giả bắt đầu bằng chữ cái được chọn
        $sql = "SELECT author_id, name 
                FROM authors 
                WHERE name LIKE CONCAT(?, '%') 
                ORDER BY name ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $letter);
    } else {
        // Mặc định lấy tất cả tác giả
        $sql = "SELECT author_id, name 
                FROM authors 
                ORDER BY name ASC";
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Hiển thị danh sách tác giả
    echo '<div class="author-list">';
    if ($result->num_rows > 0) {
        while ($author = $result->fetch_assoc()) {
            echo '<p><a href="author_book.php?id=' . $author['author_id'] . '">' 
                    . htmlspecialchars($author['name']) . '</a></p>';
        }
    } else {
        echo '<p>Không có tác giả nào.</p>';
    }
    echo '</div>';

    $stmt->close();
    $conn->close();
}

function get_author_book($limit = 6, $offset = 0) {
    if (isset($_GET['id'])) {
        $authorId = intval($_GET['id']);
        $conn = connect_database();

        /* ---- Lấy thông tin tác giả ---- */
        $sqlAuthor = "SELECT author_id, name, image, bio
                      FROM authors 
                      WHERE author_id = ?";
        $stmtAuthor = $conn->prepare($sqlAuthor);
        $stmtAuthor->bind_param("i", $authorId);
        $stmtAuthor->execute();
        $authorResult = $stmtAuthor->get_result();
        $author = $authorResult->fetch_assoc();
        $stmtAuthor->close();

        if (!$author) {
            echo "<p>Không tìm thấy tác giả.</p>";
            return;
        }

        /* ---- Hiển thị khung giới thiệu tác giả ---- */
        echo '<div class="author-intro">';
        if (!empty($author['image'])) {
            echo '<div class="author-photo"><img src="' . htmlspecialchars($author['image']) . '" alt="' . htmlspecialchars($author['name']) . '"></div>';
        }
        echo '<div class="author-info">';
        echo '  <h2>' . htmlspecialchars($author['name']) . '</h2>';
        if (!empty($author['bio'])) {
            echo '  <p>' . nl2br(htmlspecialchars($author['bio'])) . '</p>';
        }
        echo '</div>';
        echo '</div>';

        /* ---- Query lấy sách của tác giả ---- */
        $sql = "
            SELECT 
                b.book_id, 
                b.title, 
                b.description, 
                b.book_image,
                b.quantity,
                b.views,
                b.status,
                b.created_at,
                c.category_id,
                c.name AS category_name,
                GROUP_CONCAT(t.name ORDER BY t.tag_id SEPARATOR ', ') AS tags,
                GROUP_CONCAT(t.tag_id ORDER BY t.tag_id SEPARATOR ',') AS tag_ids
            FROM books b
            JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN book_tags bt ON b.book_id = bt.book_id
            LEFT JOIN tags t ON bt.tag_id = t.tag_id
            WHERE b.author_id = ?
            GROUP BY b.book_id
            LIMIT ? OFFSET ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $authorId, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        /* ---- Danh sách sách ---- */
        echo '<div class="books-container">';
        if ($result->num_rows > 0) {
            while ($book = $result->fetch_assoc()) {
                echo '<div class="book-item">';
                echo '  <div class="book-left">';
                echo '      <img src="' . htmlspecialchars($book['book_image']) . '" alt="Book Image">';
                echo '  </div>';
                echo '  <div class="book-right">';
                echo '      <h3>' . htmlspecialchars($book['title']) . '</h3>';
                echo '      <p><strong>Danh mục:</strong> 
                             <a href="category_book.php?id=' . $book['category_id'] . '">' 
                             . htmlspecialchars($book['category_name']) . 
                           '</a></p>';

                // Tags
                if (!empty($book['tags'])) {
                    echo '<p><strong>Thể loại:</strong> ';
                    $tagList = explode(',', $book['tags']);
                    $totalTags = count($tagList);
                    $tagIdList = explode(',', $book['tag_ids']);
                    $current = 0;
                    foreach ($tagList as $i => $tag) {
                        $tag = trim($tag);
                        $tagId = trim($tagIdList[$i] ?? '');
                        echo '<a href="tag_book.php?id=' . $tagId . '" class="tag">'
                            . htmlspecialchars($tag) . '</a> ';
                    // Thêm dấu , trừ khi là tag cuối
                    if ($current < $totalTags - 1) {
                        echo ', ';
                    }
                    $current++;
                    }
                    echo '</p>';
                }

                echo '  <p><strong>Mô tả:</strong> ' . htmlspecialchars(mb_strimwidth($book['description'], 0, 250, "...")) . '</p>';
                echo '  <div class="book-actions">';
                echo '      <a href="detail_book.php?id=' . $book['book_id'] . '" class="btn-detail">Chi tiết</a>';
                echo '  </div>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo '<p>Tác giả này chưa có sách nào.</p>';
        }
        echo '</div>';

        $stmt->close();
        $conn->close();
    }
}




//lấy sách hot nhất
function get_hot_books() {
    // Kết nối CSDL
    $conn = connect_database();

    $sql = "
        SELECT 
            b.book_id, 
            b.title, 
            b.description, 
            b.book_image,
            b.quantity,
            b.views,
            b.status,
            b.created_at,
            a.author_id,
            a.name AS author_name
        FROM 
            books b

        JOIN authors a ON b.author_id = a.author_id
        ORDER BY 
            b.views DESC
        LIMIT 10
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $statusMap = [
    'available' => 'Có sẵn',
    'borrowed' => 'Đã mượn',
    'unavailable'=> 'Hết hàng',
];

    // Hiển thị kết quả
    while ($row = $result->fetch_assoc()) {
        echo '<div class="book">';
        echo '    <div class="book-image"><a href="detail_book.php?id=' . $row['book_id'] . '"><img src="' . $row['book_image'] . '" alt="Book"></a></div>';
        echo '    <div class="book-info">';
        echo '        <a href="detail_book.php?id=' . $row['book_id'] . '" class="book-title">' . $row['title'] . '</a><br/>';
       echo '        <span class="book-author">Tác giả: <a href="author_book.php?id=' . (int)$row['author_id'] . '" class="book-author">' . htmlspecialchars($row['author_name']) . '</a><br/>';
        echo '        <span class="book-views">Lượt xem: ' . $row['views'] . '</span><br/>';
        echo '        <span class="book_status">Tình trạng:'. ($statusMap[$row['status']]?? $row['status']).'</span>';
        echo '    </div>';
        echo '</div>';
    }

    $stmt->close();
    $conn->close();
    
}
//Sách mới cập nhập
function get_update_books(){
    //kết nối csdl
    $conn = connect_database();
    $sql = "
        SELECT 
            b.book_id, 
            b.title, 
            b.description, 
            b.book_image,
            b.quantity,
            b.views,
            b.status,
            b.created_at,
            a.author_id,
            a.name AS author_name
        FROM 
            books b

        JOIN authors a ON b.author_id = a.author_id
        ORDER BY 
            b.created_at DESC
        LIMIT 10
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $statusMap = [
    'available' => 'Có sẵn',
    'borrowed' => 'Đã mượn',
    'unavailable'=> 'Hết hàng',
];
    //Hiển thị kết quả
    while ($row = $result->fetch_assoc()) {
        echo '<div class="book">';
        echo '    <div class="book-image"><a href="detail_book.php?id=' . $row['book_id'] . '"><img src="' . $row['book_image'] . '" alt="Book"></a></div>';
        echo '    <div class="book-info">';
        echo '        <a href="detail_book.php?id=' . $row['book_id'] . '" class="book-title">' . $row['title'] . '</a><br/>';
       echo '        <span class="book-author">Tác giả: <a href="author_book.php?id=' . (int)$row['author_id'] . '" class="book-author">' . htmlspecialchars($row['author_name']) . '</a><br/>';
        echo '        <span class="book-views">Lượt xem: ' . $row['views'] . '</span><br/>';
        echo '        <span class="book_status">Tình trạng:'. ($statusMap[$row['status']]?? $row['status']).'</span>';
        echo '    </div>';
        echo '</div>';
    }

    $stmt->close();
    $conn->close();

}
function get_high_rating_books(){
    $conn = connect_database();
    $sql = "
        SELECT 
            b.book_id, 
            b.title, 
            b.description, 
            b.book_image,
            b.quantity,
            b.views,
            b.status,
            b.created_at,
            b.rating_count,
            b.rating_avg,
            a.author_id,
            a.name AS author_name
        FROM 
            books b

        JOIN authors a ON b.author_id = a.author_id
        ORDER BY 
            b.rating_avg DESC
        LIMIT 10
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $statusMap = [
    'available' => 'Có sẵn',
    'borrowed' => 'Đã mượn',
    'unavailable'=> 'Hết hàng',
];
    //Hiển thị kết quả
    while ($row = $result->fetch_assoc()) {
        echo '<div class="book">';
        echo '    <div class="book-image"><a href="detail_book.php?id=' . $row['book_id'] . '"><img src="' . $row['book_image'] . '" alt="Book"></a></div>';
        echo '    <div class="book-info">';
        echo '        <a href="detail_book.php?id=' . $row['book_id'] . '" class="book-title">' . $row['title'] . '</a><br/>';
       echo '        <span class="book-author">Tác giả: <a href="author_book.php?id=' . (int)$row['author_id'] . '" class="book-author">' . htmlspecialchars($row['author_name']) . '</a><br/>';
        echo '        <span class="book-views">Lượt xem: ' . $row['views'] . '</span><br/>';
         echo '        <span class="book-rating">Đánh giá trung bình: ' . number_format((float)$row['rating_avg'], 1) . '/5</span><br/>';
        echo '        <span class="book_status">Tình trạng:'. ($statusMap[$row['status']]?? $row['status']).'</span>';
        echo '    </div>';
        echo '</div>';
    }

    $stmt->close();
    $conn->close();

}
function get_news_list() {
    // Kết nối CSDL
    $conn = connect_database();

    // Lấy tin mới nhất, bạn có thể thay đổi giới hạn (LIMIT) tùy nhu cầu
    $sql = "
        SELECT news_id, title, created_at 
        FROM news 
        ORDER BY created_at DESC
        LIMIT 10
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<div class="news">';
    echo '    <h2>Tin tức/Sự kiện mới của LimeLeaf</h2>';
    echo '    <div class="eventnews">';
    echo '        <ol>';

    while ($row = $result->fetch_assoc()) {
        // Sử dụng htmlspecialchars để tránh XSS
        $title = htmlspecialchars($row['title']);
        $id    = (int)$row['news_id'];

        echo '            <li><a href="news_detail.php?id=' . $id . '">' . $title . '</a></li>';
    }

    echo '        </ol>';
    echo '    </div>';
    echo '</div>';

    $stmt->close();
    $conn->close();
}
function get_categories(){
    //kết nối csdl
    $conn = connect_database();
    $sql = "
    SELECT 
            c.category_id, 
            c.name, 
            c.description, 
            c.created_at,
            c.category_image
        FROM 
            categories c
        ORDER BY 
            c.created_at DESC
        LIMIT 6
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        echo '<div class="categ">';
        echo '    <div class="categories-image"><a href="category_book.php?id=' . $row['category_id'] . '"><img src="' . $row['category_image'] . '" alt="Category"></a></div>';
        echo '    <div class="categories-info">';
        echo '        <a href="category_book.php?id=' . $row['category_id'] . '" class="category-title">' . $row['name'] . '</a><br/>';
        echo '    </div>';
        echo '</div>';
    }

    $stmt->close();
    $conn->close();
}

function sort_load_tim_kiem() {
    if (!isset($_GET['name'])) return;

    $conn = connect_database();

    $name        = trim($_GET['name']);
    $sortType    = isset($_GET['sort']) ? $_GET['sort'] : '';   // asc | desc
    $currentPage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $itemsPerPage= 6;
    $offset      = ($currentPage - 1) * $itemsPerPage;

    // Sắp xếp: mặc định theo ngày tạo, nếu có sort thì theo lượt xem
    $sortOrder = ($sortType === 'desc') ? 'DESC' : (($sortType === 'asc') ? 'ASC' : 'DESC');
    $searchTerm = '%' . $name . '%';

    /* --------- Đếm tổng --------- */
    $sqlCount = "
        SELECT COUNT(DISTINCT b.book_id) AS total
        FROM books b
        JOIN authors a ON b.author_id = a.author_id
        LEFT JOIN book_tags bt ON b.book_id = bt.book_id
        LEFT JOIN tags t       ON bt.tag_id = t.tag_id
        LEFT JOIN book_categories bc ON b.book_id = bc.book_id
        LEFT JOIN categories c  ON bc.category_id = c.category_id
        WHERE (b.title LIKE ? OR a.name LIKE ? OR t.name LIKE ? OR c.name LIKE ?)
    ";
    $stmtCount = $conn->prepare($sqlCount);
    $stmtCount->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmtCount->execute();
    $totalItems = ($stmtCount->get_result()->fetch_assoc()['total']) ?? 0;
    $totalPages = ceil($totalItems / $itemsPerPage);
    $stmtCount->close();

    /* --------- Lấy danh sách --------- */
    $sql = "
        SELECT 
            b.book_id,
            b.title,
            b.description,
            b.book_image,
            b.quantity,
            b.views,
            b.status,
            b.created_at,
            a.author_id,
            a.name AS author_name,

            /* Gom nhóm tags */
            GROUP_CONCAT(DISTINCT t.name SEPARATOR ', ')       AS tags,
            GROUP_CONCAT(DISTINCT t.tag_id SEPARATOR ',')      AS tag_ids,

            /* Gom nhóm categories */
            GROUP_CONCAT(DISTINCT c.category_id SEPARATOR ',') AS category_ids,
            GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ')       AS categories
        FROM books b
        JOIN authors a         ON b.author_id = a.author_id
        LEFT JOIN book_tags bt ON b.book_id   = bt.book_id
        LEFT JOIN tags t       ON bt.tag_id   = t.tag_id
        LEFT JOIN book_categories bc ON b.book_id = bc.book_id
        LEFT JOIN categories c  ON bc.category_id = c.category_id
        WHERE (b.title LIKE ? 
        OR a.name LIKE ? 
        OR t.name LIKE ? 
        OR c.name LIKE ?)
        GROUP BY b.book_id
        ORDER BY " . ($sortType ? "b.views $sortOrder" : "b.created_at DESC") . "
        LIMIT ? OFFSET ?
        ";
    $stmt = $conn->prepare($sql);

    // 4 chuỗi (s) + 2 số (i) = "ssssii"
    $stmt->bind_param(
        "ssssii",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $itemsPerPage,
        $offset
    );

    $stmt->execute();
    $result = $stmt->get_result();

    $statusMap = [
    'available' => 'Có sẵn',
    'borrowed' => 'Đã mượn',
    'unavailable'=> 'Hết hàng',
    ];
    /* --------- Hiển thị --------- */
    echo '<div class="books-container">';
if ($result->num_rows > 0) {
    while ($book = $result->fetch_assoc()) {

        echo '<div class="book-item">';

        // Cột trái: ảnh
        echo '<div class="book-left">';
        echo '  <div class="book-image">
                    <a href="detail_book.php?id=' . (int)$book['book_id'] . '">
                        <img src="' . htmlspecialchars($book['book_image']) . '" alt="Book">
                    </a>
                 </div>';
        echo '</div>';

        // Cột phải: thông tin
        echo '<div class="book-right">';
        echo '  <div class="book-info">';
        echo '      <a href="detail_book.php?id=' . (int)$book['book_id'] . '" class="book-title" id="bttle">'
                        . htmlspecialchars($book['title']) .
                 '</a><br/>';

        echo '      <span class="book-author">Tác giả:
                        <a href="author_book.php?id=' . (int)$book['author_id'] . '">'
                            . htmlspecialchars($book['author_name']) .
                 '</a></span><br/>';

        echo '      <span class="book-views">Lượt xem: ' . (int)$book['views'] . '</span><br/>';
        echo '      <span class="book-status">Tình trạng: '
                        . htmlspecialchars($statusMap[$book['status']] ?? $book['status']) .
                 '</span>';

        // Tags (nếu có)
        if (!empty($book['tags'])) {
            echo '<p><strong>Thể loại:</strong> ';
            $tagList  = explode(',', $book['tags']);
            $tagIdList= explode(',', $book['tag_ids']);
            foreach ($tagList as $i => $tag) {
                $tag   = trim($tag);
                $tagId = trim($tagIdList[$i] ?? '');
                echo '<a href="tag_book.php?id=' . $tagId . '" class="tag">'
                        . htmlspecialchars($tag) . '</a>';
                if ($i < count($tagList) - 1) echo ', ';
            }
            echo '</p>';
        }

        echo '  </div>'; // .book-info
        echo '</div>';   // .book-right
        echo '</div>';   // .book-item
    }
} else {
    echo '<p>Không có sách nào phù hợp với từ khóa tìm kiếm.</p>';
}
echo '</div>'; // .books-container
    /* --------- Phân trang --------- */
    if ($totalPages > 1) {
        echo '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $active = ($i == $currentPage) ? 'style="color:red;font-weight:bold;"' : '';
            echo '<a href="?name=' . urlencode($name) .
                 ($sortType ? '&sort=' . urlencode($sortType) : '') .
                 '&page=' . $i . "\" $active>$i</a> ";
        }
        echo '</div>';
    }

    $stmt->close();
    $conn->close();
}



function get_ket_qua_books() {
    if (!isset($_GET['name'])) {
        return;
    }

    $keyword      = $_GET['name'];
    $itemsPerPage = 6;
    $currentPage  = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $offset       = ($currentPage - 1) * $itemsPerPage;

    $conn = connect_database();

    /* --- Đếm tổng số sách khớp từ khóa --- */
    $sql_count = "
        SELECT COUNT(*) AS total
        FROM books
        WHERE title LIKE ?
    ";
    $stmt_count = $conn->prepare($sql_count);
    $searchTerm = '%' . $keyword . '%';
    $stmt_count->bind_param("s", $searchTerm);
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $totalItems   = ($result_count->fetch_assoc()['total']) ?? 0;
    $totalPages   = ceil($totalItems / $itemsPerPage);
    $stmt_count->close();

    /* --- Lấy danh sách sách theo trang --- */
    $sql = "
        SELECT 
            b.book_id,
            b.title,
            b.book_image,
            b.views,
            b.created_at,
            a.name AS author_name,
            GROUP_CONCAT(t.name SEPARATOR ', ') AS tags
        FROM books b
        JOIN authors a         ON b.author_id = a.author_id
        LEFT JOIN book_tags bt ON b.book_id   = bt.book_id
        LEFT JOIN tags t       ON bt.tag_id   = t.tag_id
        WHERE b.title LIKE ?
        GROUP BY b.book_id
        ORDER BY b.created_at DESC
        LIMIT ? OFFSET ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $searchTerm, $itemsPerPage, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    /* --- Xuất kết quả --- */
    $books = $result->fetch_all(MYSQLI_ASSOC);

    if (count($books) > 0) {
        // Nếu ít hơn 6 thì chỉ hiển thị tối đa 3 đầu tiên
        $booksToShow = count($books) < $itemsPerPage ? array_slice($books, 0, 3) : $books;

        foreach ($booksToShow as $book) {
            echo '<div class="category-right-content-item1" data-id="' . (int)$book['book_id'] . '">';
            echo "<img src='" . htmlspecialchars($book['book_image']) . "' alt='Book Image'>";
            echo '<h1>' . htmlspecialchars($book['title']) . '</h1>';
            echo '<p>Tác giả: ' . htmlspecialchars($book['author_name']) . '</p>';
            echo '<p>Lượt xem: ' . (int)$book['views'] . '</p>';
            if (!empty($book['tags'])) {
                echo '<p>Tags: ' . htmlspecialchars($book['tags']) . '</p>';
            }
            echo '</div>';
        }
    } else {
        echo '<p>Không có sách nào phù hợp với từ khóa tìm kiếm.</p>';
    }

    /* --- Phân trang nếu nhiều hơn 1 trang --- */
    if ($totalPages > 1) {
        echo '<div class="pagination">';
        for ($i = 1; $i <= $totalPages; $i++) {
            $style = ($i == $currentPage) ? 'style="color:red;font-weight:bold;"' : '';
            echo '<a href="?name=' . urlencode($keyword) . '&page=' . $i . "\" $style>$i</a> ";
        }
        echo '</div>';
    }

    $stmt->close();
    $conn->close();
}

function printName(){
    
    // Giả sử bạn đã lấy giá trị của $name từ URL
    $name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';

    // Kiểm tra nếu $name tồn tại và không rỗng
    if (!empty($name)) {
        echo $name; // Hiển thị tên nếu tồn tại
    } else {
        echo "Không có tên sản phẩm."; // Thông báo nếu không có tên
    }
}

?>
