<?php
include 'connect.php';

// Lấy ID sản phẩm từ URL (vd: CTSP1.php?id=1)
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0; // Kiểm tra và ép kiểu ID

// Truy vấn sản phẩm từ cơ sở dữ liệu
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

// Kiểm tra nếu sản phẩm tồn tại
$product = null; // Biến lưu trữ thông tin sản phẩm
if ($result->num_rows > 0) {
    $product = $result->fetch_assoc(); // Lấy thông tin sản phẩm
} else {
    $error_message = "Sản phẩm không tồn tại!";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Trang web bán giày thời trang đẹp, chất lượng cao.">
    <link rel="icon" href="http://www.w3.org/1999/xlink">
    <title>Shop MỘT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="CTSP1.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <h1><u>MỘT</u></h1>
        <nav>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="sanpham.php">Sản phẩm</a></li>
                <li><a href="ban.html">Giỏ hàng</a></li>
                <li><a href="trogiup.php">Trợ giúp</a></li>
            </ul>

            <!-- Thanh tìm kiếm -->
            <form class="search-form" action="#" method="get">
                <input type="text" name="search" placeholder="   Tìm kiếm sản phẩm..." required>
                <button type="submit">Tìm kiếm</button>
            </form>
            <!--header-icon-->
            <div class="header-icons">
                <button class="drop"><i class="fa-solid fa-bars fa-xl" style="color: white;"></i></button>
                <div class="drop-contents">
                    <a onclick="document.getElementById('id01').style.display='block'" href="#">Đăng nhập</a>
                    <div id="id01" class="modal">
                        <form class="modal-content animate" action="/action_page.php" method="post">
                          <div class="imgcontainer">
                            <span onclick="document.getElementById('id01').style.display='none'" class="login-close" title="Close Modal">&times;</span>
                            <img src="/img/user.jpg" alt="Avatar" class="avatar">
                          </div>
                      
                          <div class="login-container">
                            <label for="uname"><b>Username</b></label>
                            <input type="text" placeholder="Enter Username" name="uname" required>
                      
                            <label for="psw"><b>Password</b></label>
                            <input type="password" placeholder="Enter Password" name="psw" required>
                              
                            <button type="submit">Login</button>
                          </div>
                      
                          <div class="login-container" style="background-color:#f1f1f1">
                            <button type="button" onclick="document.getElementById('id01').style.display='none'" class="cancelbtn">Cancel</button>

                          </div>
                        </form>
                      </div>
                      <script>
                        // Get the modal
                        var modal = document.getElementById('id01');
                        
                        // When the user clicks anywhere outside of the modal, close it
                        window.onclick = function(event) {
                            if (event.target == modal) {
                                modal.style.display = "none";
                            }
                        }
                        </script>
                    <a href="#">Đăng kí</a>
                </div>
            </div>
        </nav>
    </header>
    <main>
    <?php if ($product): ?>
            <div class="product-main">
            <div class="product-img">
                <img class="anh" src="<?php echo $product['img']; ?>" alt="Chi tiêt sản phẩm 1">
            </div>
            <div>
                <h2><?php echo $product['name']; ?></h2> <br>
                <div class="price">
                    <span>Giá: </span><span class="new-price"><?php echo number_format($product['price'], 0, ',', '.') . ' VND'; ?></span>
                </div>
                <ul class="product-details">
                    <li>Tên sản phẩm: <?php echo $product['name']; ?></li>
                    <li>Thương hiệu: Nike</li>
                </ul>   
                <div class="size">
                    <span>Size: </span>
                    <button type="button" class="size-option">36</button>
                    <button type="button" class="size-option">37</button>
                    <button type="button" class="size-option">38</button>
                    <button type="button" class="size-option">39</button>
                    <button type="button" class="size-option">40</button>
                    <button type="button" class="size-option">41</button>
                    <button type="button" class="size-option">42</button>
                </div>
                <button class="product-btn" onclick="autoCard()"> Mua ngay</button>
            </div>

        </div>
        <?php else: ?>
    <p>Sản phẩm không tồn tại!</p>
<?php endif; ?>

        <!-- hết size -->
 
        
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-section">
                <h4>Dịch vụ khách hàng</h4>
                <ul>
                    <li><a href="#">Chính sách khách hàng thân thiết</a></li>
                    <li><a href="#">Chính sách đổi trả</a></li>
                    <li><a href="#">Chính sách thanh toán, giao nhận</a></li>
                    <li><a href="#">Hướng dẫn chọn size</a></li>
                    <li><a href="#">Đăng kí đối tác</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Về MỘT</h4>
                <ul>
                    <li><a href="#">Giới thiệu</a></li>
                    <li><a href="#">Liên hệ</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                    <li><a href="#">Tin tức</a></li>
                    <li><a href="#">Tin khuyến mãi</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Địa chỉ liên hệ</h4>
                <p>Địa chỉ: ...</p>
                <ul class="contact-info">
                    <li><strong>Liên hệ đặt hàng:</strong>024 999 86 999</li>
                    <li><strong>Góp ý khiếu nại:</strong>1800 2086</li>
                    <li><strong>Email:</strong><a href="hello@motstore.vn">hello@motstore.vn</a></li>

                </ul>
                <div class="social-media">
                    <a href="#"><img src="/img/facebook.png" alt="Facebook"></a>
                    <a href="#"><img scr="" alt="Instagram"></a>
                    <a href="#"><img scr="" alt="Zalo"></a>`

                </div>

            </div>

            </div>

        </div>
        <p>&copy; 2024 Shop Giày Thời Trang. Bản quyền thuộc về chủ sở hữu.</p>
    </footer>
    <script>
    // Xử lý chọn size
    const sizeButtons = document.querySelectorAll('.size-option');

    sizeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            // Xóa class "selected" khỏi các nút khác
            sizeButtons.forEach((btn) => btn.classList.remove('selected'));

            // Thêm class "selected" vào nút được click
            button.classList.add('selected');
        });
    });

    // Xử lý nút Mua ngay
    function addToCart() {
    const selectedSize = document.querySelector('.size-option.selected');
    if (!selectedSize) {
        alert('Vui lòng chọn size trước khi mua!');
        return;
    }

    // Lấy thông tin sản phẩm
    const productId = <?php echo json_encode($product_id); ?>; // ID sản phẩm
    const size = selectedSize.textContent; // Size đã chọn

    // Chuyển hướng đến trang giỏ hàng (cart.php) với thông tin sản phẩm
    window.location.href = `cart.php?id=${productId}&size=${size}`;
}
</script>
    <script src="script.js"></script>
</body>
</html>
