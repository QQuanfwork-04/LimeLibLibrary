   $("#logout").on('click',function(){
        console.log("Đăng xuất đã được nhấn");
        $.ajax({
            url: 'function/logout_func.php',  // Đảm bảo đường dẫn đúng
            type: 'POST',
            success: function(response) {
                console.log("Phản hồi từ server:", response);
                if (response.trim() === "Đăng xuất thành công") {
                    window.location.href = "index.php";
                } else {
                    alert("Có lỗi xảy ra khi đăng xuất.");
                }
            },
            error: function() {
                alert("Có lỗi xảy ra. Vui lòng thử lại.");
            }
        });
    });

    $(document).ready(function() {
    $("#logout").on('click', function(){
        logout();
    });
});

    function logout() {
          $.ajax({
            url: 'function/logout_func.php',  // Đảm bảo đường dẫn đúng
            type: 'POST',
            success: function(response) {
                console.log("Phản hồi từ server:", response);
                if (response.trim() === "Đăng xuất thành công") {
                    window.location.href = "index.php";
                } else {
                    alert("Có lỗi xảy ra khi đăng xuất.");
                }
            },
            error: function() {
                alert("Có lỗi xảy ra. Vui lòng thử lại.");
            }
        });
    }
    

$(document).ready(function () {
    console.log("script.js đã chạy");

    $("#lovebtn").on("click", function () {
        let loveBtn = $(this);
        let loveIcon = $("#loveicon");
        let bookId = loveBtn.data("book-id");
        console.log(bookId);
        $.ajax({
            url: "function/fav_action.php", // file PHP xử lý
            type: "POST",
            data: { book_id: bookId, action: "toggle_fav"},
            dataType: "json",
            success: function (data) {
                
                 console.log("AJAX response:", data); 
                if (data.status === "added") {
                    loveIcon.addClass("active");
                    loveBtn.find("strong").text("Đã thêm vào yêu thích");
                    loveBtn.css({
                        "background-color": "rgb(237, 94, 123)",
                        "color": "white"
                    });
                } else if (data.status === "removed") {
                    loveIcon.removeClass("active");
                    loveBtn.find("strong").text("Thêm vào yêu thích");
                    loveBtn.css({
                        "background-color": "",
                        "color": ""
                    });
                } else {
                    alert(data.message);
                }
            },
            error: function (xhr, status, error) {
                console.log("AJAX error:", status, error);
        console.log("Response text:", xhr.responseText);
                alert("Có lỗi xảy ra khi gửi yêu cầu.");
            }
        });
    });
});

$(document).ready(function(){
    
    $("#borrowbtn").on("click", function(){
        var bookId = $(this).data("book-id");
console.log("Đã nhấn mượn");
        $.ajax({
            url: "function/borrow_action.php",
            type: "POST",
            dataType: "json",
            data: { book_id: bookId },
            success: function(response){
                if(response.success){
                    alert("Yêu cầu mượn đã được gửi, vui lòng chờ admin duyệt!");
                } else {
                    alert("Lỗi: " + response.message);
                }
            },
            error: function(xhr, status, error){
                console.log("AJAX error:", error);
                alert("Có lỗi xảy ra khi gửi yêu cầu.");
            }
        });
    });
});

// comment.js

// chọn rating
$(document).ready(function (){
console.log("test rating");

        const stars = $(".rating .star");
        const ratingInput = $("#rating");

        stars.on("click", function () {
            let ratingValue = $(this).data("value");
            ratingInput.val(ratingValue);

            // reset màu
            stars.css("color", "#ccc");

            // tô vàng
            for (let i = 0; i < ratingValue; i++) {
                stars.eq(i).css("color", "gold");
            }
        });
    });




    // gửi bình luận
$(document).ready(function () {
    console.log("test cmt");
    $("#add_cmt").on("click", function(e) {
        e.preventDefault(); 
    let formData = new FormData($("#commentForm")[0]);

    $.ajax({
        url: "function/submit_cmts.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data) {
            console.log("test gui binh luan");
            console.log("Ajax success:", data);
            console.log("HTML:", data.html);
            if (data.success) {
                alert("Đã gửi bình luận");
                $("#commentForm")[0].reset();
                // Chèn bình luận mới lên đầu danh sách
                $("#comments-list").prepend(data.html);
            } else {
                alert(data.message);
            }
        },
        error: function(xhr, status, error) {
            console.log("Ajax error:", error);
            $("#comment-message").html('<p style="color:red">Có lỗi xảy ra!</p>');
        }
    });
});
});

$(document).ready(function () {
    console.log("Tìm kiếm chớ");
    // Click vào danh mục
    $('.container__submenu-item').on('click', function () {
        var id   = $(this).data('id');
        var name = $(this).attr('name');
        window.location.href = 'category.php?id=' + id + '&name=' + encodeURIComponent(name);
    });

    // Click vào sách để xem chi tiết
    $('.category-right-content-item1').on('click', function () {
        var productId = $(this).data('id');
        window.location.href = 'detail_book.php?id=' + productId;
    });

    // Thay đổi sắp xếp
    $("#sortSelect").on("change", function () {
        var sortOption   = $(this).val();
        var categoryName = $("#botCategoryName").text().trim();

        if (!sortOption) return;

        var searchParam = $("#search-box").val().trim();
        var url = 'search.php?sort=' + encodeURIComponent(sortOption);

        if (searchParam) {
            url += '&name=' + encodeURIComponent(searchParam);
        } else if (categoryName) {
            url += '&name=' + encodeURIComponent(categoryName);
        }

        window.location.href = url;
    });

    // Enter trong ô tìm kiếm
    $("#search-box").on("keypress", function (e) {
        if (e.which === 13) {
            searchProduct();
        }
    });

    // Click vào kính lúp
    $("#search-icon").on("click", function () {
        searchProduct();
        console.log("click chua ?");
    });

    function searchProduct() {
        var searchTerm = $("#search-box").val().trim();
        var sortOption = $("#sortSelect").val();

        if (!searchTerm) {
            alert("Vui lòng nhập từ khóa tìm kiếm.");
            return;
        }

        var url = 'search.php?name=' + encodeURIComponent(searchTerm);
        if (sortOption) {
            url += '&sort=' + encodeURIComponent(sortOption);
        }

        window.location.href = url;
    }

});


