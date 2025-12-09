<?php
    include 'connect.php';

    // Truy vấn dữ liệu sản phẩm
    $sql = "SELECT * FROM products ";
    $result = $conn->query($sql);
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
    <div class="product-container">
        <?php
        // Hiển thị dữ liệu sản phẩm nếu có
        if ($result->num_rows > 0) {
            
            while ($row = $result->fetch_assoc()) {
                echo "
                    <a href='CTSP1.php?id={$row['id']}'>
                    <div class='product-item'>
                    <img src='{$row['img']}'>
                    <p class='price'>". number_format($row['price'], 0, ',', '.') ."</p>
                    <p class='name1'>{$row['name']}</p>
                    <p class='category'>{$row['bland']}</p>
                    </div></a>";
            }
        } else {
            echo "<p>Không có sản phẩm nào.</p>";
        }
        ?>
    </main>
    <!-- Footer -->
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
                    <a href=""><img src="" alt="Facebook"></a>
                    <a href=""><img scr="" alt="Instagram"></a>
                    <a href=""><img scr="" alt="Zalo"></a>
                </div>

            </div>

            </div>

        </div>
        <p>&copy; 2024 Shop Giày Thời Trang. Bản quyền thuộc về chủ sở hữu.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
