<?php
include 'connect_database.php';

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
?>
