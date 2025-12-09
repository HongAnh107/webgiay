<?php
    session_start();
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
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
                <li><a href="index.html">Trang chủ</a></li>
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

    <!------------------------------------------------------------- Main -->
    
    <main class="shop-main">
        <div class="shop-header">
            <h1>Giỏ hàng của bạn</h1>
        </div>
        <div class="shop-cart">
            <div class="cart-table">
                <table border="1">
                    
                    <tr>
                        <th style="width: 50px;"></th>
                        <th style="width: 250px;">Tên</th>
                        <th style="width: 250px;">Ảnh</th>
                        <th style="width: 250px;">Giá</th>
                        <th style="width: 100px;"></th>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td></td>
                        <td><img src="" style="width: 50px;"></td>
                        <td class="price"></td>
                        <td><button>Xóa</button></td>
                    </tr>
                    
                </table>
            </div>
            <div class="cart-container">
                <div class="cart-content">
                    <p>THÔNG TIN ĐƠN HÀNG</p>
                </div>
                <hr>
                <div class="cart-summary">
                    <div id="total">Tổng tiền: <strong>0đ</strong></div>
                    <hr>
                    <p>Phí vận chuyển sẽ được tính ở trang thanh toán.<br>Bạn cũng có thể nhập mã giảm giá ở trang thanh toán.</p>
                </div>
                <div class="cart-buttons">
                    <button class="checkout">ĐẶT HÀNG</button>
                </div>
            </div>
        </div>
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
        const prices = document.querySelectorAll(".price");
        let total = 0;

        // Lặp qua từng ô để tính tổng tiền
        prices.forEach(priceCell => {
            const price = parseInt(priceCell.textContent.replace(/\D/g, ""), 10);
            total += price; // Cộng dồn giá tiền
        });

        // Cập nhật tổng tiền vào giao diện
        document.getElementById("total").innerHTML = 'Tổng tiền: ${total.toLocaleString()}đ';

    
    </script>
    <script src="script.js"></script>
</body>
</html>