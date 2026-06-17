<?php
include 'connect_database.php';

function get_hinh_anh_chi_tiet() {
    if (isset($_GET['id'])) {
        $book_id = $_GET['id'];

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
        WHERE 
            b.book_id = ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $images = [];

            while ($row = $result->fetch_assoc()) {
                $images[] = $row['book_image']; 
            }

            // Hiển thị ảnh
            if (!empty($images)) {
                echo '<div class="col-21" data-id="' .$book_id .'">';
                echo '<img src="' . $images[0] . '" id="BookImg" alt="Ảnh Chính">';
                echo '</div>';
            }
        } else {
            echo 'Sản phẩm không tồn tại.';
        }
    }
}

function get_thong_tin_chi_tiet(){
    if (isset($_GET['id'])) {
        $book_id = $_GET['id'];

        // Tạo kết nối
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
            a.name AS author_name,
            c.category_id,
            c.name AS category_name,
            GROUP_CONCAT(t.name SEPARATOR ', ') AS tags,
            GROUP_CONCAT(t.tag_id ORDER BY t.tag_id SEPARATOR ',') AS tag_ids,
            COALESCE(r.avg_rating, 0) AS rating_avg,
            COALESCE(r.total_rating, 0) AS rating_count
        FROM books b
        JOIN authors a ON b.author_id = a.author_id
        JOIN categories c ON b.category_id = c.category_id
        LEFT JOIN book_tags bt ON b.book_id = bt.book_id
        LEFT JOIN tags t ON bt.tag_id = t.tag_id
        LEFT JOIN (
        SELECT book_id, AVG(rating) AS avg_rating, COUNT(*) AS total_rating
            FROM comments
            GROUP BY book_id
        ) r ON b.book_id = r.book_id
        WHERE b.book_id = ?
        GROUP BY b.book_id
    ";


        // Chuẩn bị truy vấn
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $book_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $statusMap = [
            'available'   => 'Còn hàng',
            'borrowed'    => 'Đã mượn',
            'unavailable' => 'Hết hàng'
];



        if ($result->num_rows > 0) {
            $book = $result->fetch_assoc();
            $realStatus = ($book['quantity'] <= 0) ? 'unavailable' : $book['status'];
            // Hiển thị breadcrumb
            echo '<div class="breadcrumb-1">';
            echo '<p id="trangchu"><a href="index.php">Trang chủ</a></p>';
            echo '<p>\</p>';
            echo '<p id="tacgia"><a href="author_book.php?id='.$book['author_id'].'" data-id="'.$book['author_id'].'">' . $book['author_name'] . '</a></p>';
            echo '<p>\</p>';
            echo '<p id="danhmuc"><a href="category_book.php?id='.$book['category_id'].'" data-id="'.$book['category_id'].'">' . $book['category_name'] . '</a></p>';
            echo '<p>\</p>';
            echo '<p id="sach"><a href="detail_book.php?id='.$book['book_id'].'" data-id="'.$book['book_id'].'">' . $book['title'] . '</a></p>';
            echo '</div>';

            // Tiêu đề sách
            echo '<h1 id="tensach">' . htmlspecialchars($book['title']) . '</h1>';
            // Tác giả + số lượng
            echo '<div class="book-meta">';
            echo '<p><strong>Tác giả:</strong> <a href="author_book.php?id=' . urlencode($book['author_id']) . '">'. htmlspecialchars($book['author_name']) . '</a></p>';
            echo '<p><strong>Danh Mục:</strong> <a href="category_book.php?id=' . urlencode($book['category_id']) . '">'. htmlspecialchars($book['category_name']) . '</a></p>';
            // Hiển thị tags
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
            // Hiển thị rating
            echo '<p><strong>Đánh giá:</strong> ';
            $stars = round($book['rating_avg']);
            echo str_repeat('★', $stars) . str_repeat('☆', 5 - $stars);
            echo ' ('. number_format($book['rating_avg'], 1) .'/5 từ ' . $book['rating_count'] . ' lượt đánh giá)</p>';
            //det
            echo '<p><strong>Số lượng còn:</strong> ' . $book['quantity'] . '</p>';
            echo '<p><strong>Lượt xem:</strong> ' . $book['views'] . '</p>';
            echo '<p><strong>Trạng thái:</strong> ' . htmlspecialchars($statusMap[$realStatus]) . '</p>';
            echo '</div>';
            // Mô tả
            echo '<div class="book-description">';
            echo '<p><strong>Mô tả:</strong> ' . nl2br(htmlspecialchars($book['description'])) . '</p>';
            echo '</div>';


        } else {
            echo 'Sách không tồn tại.';
        }
    }
}

function get_books() {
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
            RAND()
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

function tang_luot_xem(){
    if (isset($_GET['id'])) {
        $book_id = $_GET['id'];
        
    // Tạo kết nối
    $conn = connect_database();

    $sql_update_views = "UPDATE books SET views = views + 1 WHERE book_id = ?";
    $stmt_update = $conn->prepare($sql_update_views);
    $stmt_update->bind_param("i", $book_id);
    $stmt_update->execute();
   
}
}
function load_comments() {
    if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    $conn = connect_database();

    $sql = "
    SELECT 
        com_id,
        book_id,
        user_id,
        name, 
        rating, 
        cmt,
        create_at
    FROM 
        comments 
    WHERE 
        book_id = ?
    ORDER BY 
        create_at DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($comment = $result->fetch_assoc()) {
            echo '
                <div class="comment">
                    <p>
                        <strong>' . htmlspecialchars($comment['name']) . '</strong> 
                        <span class="rating">' 
                            . str_repeat('★', $comment['rating']) 
                            . str_repeat('☆', 5 - $comment['rating']) . 
                        '</span>
                    </p>
                    <p>' . nl2br(htmlspecialchars($comment['cmt'])) . '</p>
                    <small><em>' . $comment['create_at'] . '</em></small>
                </div>
            ';
        }
    } else {
        echo '<p>Không có bình luận</p>';
    }

    $stmt->close();
    $conn->close();
}
}
?>