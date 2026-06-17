$(document).ready(function(){
    $(".approve-btn, .reject-btn, .return-btn, .renew-approve-btn").click(function(){
        let transactionId = $(this).data("id");
        let action = $(this).data("action");

        $.ajax({
            url: "function/approve_borrow.php",
            type: "POST",
            dataType: "json",
            data: { id: transactionId, action: action },
            success: function(response){
                if(response.success){
                    if(response.warning){
                        alert("⚠️ " + response.message);
                    } else {
                        alert(response.message);
                    }
                    location.reload();
                } else {
                    alert("Lỗi: " + response.message);
                }
            },
            error: function(xhr, status, error){
                console.log("AJAX error:", error);
                alert("Có lỗi xảy ra.");
            }
        });

    });
});
