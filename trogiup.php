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
    <link rel="stylesheet" href="trogiup.css">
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
    <!-- Main -->
    <main>
        <div class="tab">
            <button class="tablinks" onclick="openCity(event, 'a1')" id="defaultOpen">Hướng dẫn chọn size</button>
            <button class="tablinks" onclick="openCity(event, 'a2')">Chăm sóc giày</button>
            <button class="tablinks" onclick="openCity(event, 'a3')">Đổi-Trả</button>
            <button class="tablinks" onclick="openCity(event, 'a4')">Liên hệ</button>
        </div>

        <div id="a1" class="tabcontent">
            <div class="size-tables">
                    <!-- Bảng Size Giày Nam -->
                    <div>
                        <h3>Bảng Size Giày Nam</h3>
                        <table class="size-table">
                            <tr>
                                <th>US</th>
                                <td>7</td>
                                <td>8</td>
                                <td>8.5</td>
                                <td>9</td>
                                <td>9.5</td>
                                <td>10</td>
                                <td>11</td>
                                <td>12</td>
                                <td>13</td>
                            </tr>
                            <tr>
                                <th>VN</th>
                                <td>40</td>
                                <td>41</td>
                                <td>42</td>
                                <td>42.5</td>
                                <td>43</td>
                                <td>44</td>
                                <td>45</td>
                                <td>46</td>
                                <td>47</td>
                            </tr>
                            <tr>
                                <th>Centi</th>
                                <td>25</td>
                                <td>26</td>
                                <td>26.5</td>
                                <td>27</td>
                                <td>27.5</td>
                                <td>28</td>
                                <td>29</td>
                                <td>30</td>
                                <td>31</td>
                            </tr>
                        </table>
                    </div>
        
                    <!-- Bảng Size Giày Nữ -->
                    <div>
                        <h3>Bảng Size Giày Nữ</h3>
                        <table class="size-table">
                            <tr>
                                <th>US</th>
                                <td>5</td>
                                <td>5.5</td>
                                <td>6</td>
                                <td>6.5</td>
                                <td>7</td>
                                <td>8</td>
                                <td>8.5</td>
                                <td>9.5</td>
                                <td>10</td>
                            </tr>
                            <tr>
                                <th>VN</th>
                                <td>35.5</td>
                                <td>36</td>
                                <td>36.5</td>
                                <td>37.5</td>
                                <td>38</td>
                                <td>39</td>
                                <td>40</td>
                                <td>41</td>
                                <td>42</td>
                            </tr>
                            <tr>
                                <th>Centi</th>
                                <td>22</td>
                                <td>22.5</td>
                                <td>23</td>
                                <td>23.5</td>
                                <td>24</td>
                                <td>25</td>
                                <td>25.5</td>
                                <td>26.5</td>
                                <td>27</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
           
            
        </div>

        <div id="a2" class="tabcontent">
            <h1>Chăm sóc giày</h1>
            <p>Giày Một không cần giặt. Nhưng nếu muốn, bạn có thể thử những cách sau.</p> 
            <h1>Với giày vải:</h1>
            <p>Tìm mua dung dịch vệ sinh giày vải chuyên dụng, dùng khăn mềm và bàn chải nhẹ nhàng vệ sinh. Rửa sạch bằng nước, quấn khăn giấy quanh giày và phơi khô tự nhiên, tránh ánh nắng trực tiếp.</p>
            <p>Giày vải sẽ phai màu một cách tự nhiên theo thời gian. Nên hạn chế để giày bị bẩn và giặt nhiều để giày lâu phai màu.</p>
            <p>Vệ sinh ngay khi giày bị bám bẩn. Giày bị ố vàng nên đem ra tiệm chuyên vệ sinh giày để xử lý.</p>
            <div class="edit">
                <h1>Với giày da:</h1>
             <p>Vì giày da không nên đụng nước, dùng dung dịch vệ sinh giày da chuyên dụng và khăn và bàn chải mềm để nhẹ nhàng vệ sinh bề mặt giày. Sấy khô giày ngay sau khi vệ sinh.</p>
             <p>Dùng xi đánh giày để giữ màu giày và độ bền của da tốt hơn.</p>
             <p>Dùng đồ giữ form giày để hạn chế mũ giày bị sập sệ hoặc biến dạng.</p>
             <p>Sấy khô giày ngay khi đụng mưa/nước để tránh ẩm mốc, bốc mùi.</p>
            </div>
        </div>

        <div id="a3" class="tabcontent">
            <p>Một thực hiện chính sách đổi-trả dễ dàng để bạn luôn vui khi mua hàng!</p>
            <p>Mọi sản phẩm của Một đều được đổi-trả trong vòng 30 ngày kể từ ngày bạn nhận được hàng và chưa qua sử dụng.<br> Nếu bạn đã mang giày hoặc sử dụng sản phẩm của Một và phát hiện sản phẩm bị lỗi (sản xuất) thì có thể liên hệ Một để phản ánh và được đổi trả nhé!</p>
            <p>Mời bạn lưu ý các điều sau khi đổi-trả Một sản phẩm:</p>
            <img src="https://file.hstatic.net/200000727021/file/doi_b849a87f941349a683408417edc5f60e_grande.jpg">
            <img src="https://file.hstatic.net/200000727021/file/tra_595c0b922b6e48e39b3cda33b8735306_grande.jpg">  
        </div>
        <div id="a4" class="tabcontent">
            <form>
                <input type="text" placeholder="Tên của bạn" required>
                <input type="tel" placeholder="Số điện thoại" required>
                <input type="email" placeholder="Mail của bạn" required>
                <textarea placeholder="" rows="5"></textarea>
                <button type="submit" class="submit-btn">GỬI</button>
            </form>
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
                    <a href="#"><img src="" alt="Instagram"></a>
                    <a href="#"><img src="" alt="Zalo"></a>`

                </div>

            </div>

            </div>

        </div>
        <p>&copy; 2024 Shop Giày Thời Trang. Bản quyền thuộc về chủ sở hữu.</p>
    </footer>

    <script src="trogiup.js"></script>
</body>
</html>