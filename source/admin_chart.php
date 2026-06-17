<?php
require_once 'function/connect_database.php';
$conn = connect_database();

// Lấy số liệu cho tất cả sách
$sql = "
SELECT 
  b.book_id, 
  b.title,
  b.views,
  IFNULL(COUNT(DISTINCT c.com_id),0) AS comment_count,
  IFNULL(COUNT(DISTINCT br.transaction_id),0) AS borrow_count
FROM books b
LEFT JOIN comments c ON b.book_id = c.book_id
LEFT JOIN borrow_transactions br ON b.book_id = br.book_id
GROUP BY b.book_id, b.title, b.views
ORDER BY b.title;

";
$result = $conn->query($sql);
$books = [];
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}

// Tạo mảng dữ liệu cho Chart.js
$labels = array_column($books, 'title');
$views = array_column($books, 'views');
$comments = array_column($books, 'comment_count');
$borrows = array_column($books, 'borrow_count');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thống kê sách</title>
<link rel="stylesheet" href="css/admin_style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Biểu đồ thống kê</h2>

<canvas id="bookStats" width="800" height="400"></canvas>

<script>
// Lấy dữ liệu từ PHP
const labels = <?= json_encode($labels) ?>;
const dataViews = <?= json_encode($views) ?>;
const dataComments = <?= json_encode($comments) ?>;
const dataBorrows = <?= json_encode($borrows) ?>;

const ctx = document.getElementById('bookStats').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Lượt Xem',
                data: dataViews,
                backgroundColor: 'rgba(75, 192, 192, 0.6)'
            },
            {
                label: 'Bình Luận',
                data: dataComments,
                backgroundColor: 'rgba(255, 206, 86, 0.6)'
            },
            {
                label: 'Mượn Sách',
                data: dataBorrows,
                backgroundColor: 'rgba(153, 102, 255, 0.6)'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            title: {
                display: true,
                text: 'Thống kê lượt xem / bình luận / mượn sách theo từng sách'
            }
        },
        scales: {
            x: {
                stacked: false,
                ticks: {
                    autoSkip: false,
                    maxRotation: 90,
                    minRotation: 45
                }
            },
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
<a href = "admin_dashboard.php">Quay về trang admin</a>
</body>
</html>
