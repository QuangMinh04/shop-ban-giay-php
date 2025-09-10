<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/products.css">
    <link rel="stylesheet" href="../../bigshoes/css/tin-tuc/tintuc.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Tin Tức</title>
    
    <style>
        .icon-container {
            text-align: center;
            color: rgb(255, 255, 255);
        }
        .icon-container p {
            color: rgb(212, 212, 212);
            font-size: 14px;
            margin: 0;
        }
        .icon-container:hover p {
            display: block;
        }
    </style>

    
</head>

<body>
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script type="text/javascript" src="../../bigshoes/css/chi-tiet-sp/plugin/js/owl.carousel.min.js"></script>


    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4" style="background-color: rgb(54, 54, 54);text-align: center">
                <div class="login">


                  <!-- CODE CHECK ĐĂNG NHẬP -->
                  <?php 
                    session_start();
                    if(!isset($_SESSION['user'])){
                  ?>
                  <a href="../../bigshoes/tai-khoan/dang-nhap.php"><p><strong>ĐĂNG NHẬP / ĐĂNG KÍ</strong></p></a> 
                    <?php }else{ ?>
                  <a href="../../bigshoes/tai-khoan/thong-tin-tk.php"><p><strong>XIN CHÀO <?=$_SESSION['user']['ho_ten']?></strong></p></a>
                  <?php } ?>
                </div>



            </div>
            <div class="col-md-4" style="background-color: rgb(54, 54, 54);text-align: center">
                <div class="logo">
                <a href="index.php"><img src="../../bigshoes/css/danh-sach-sp/img/y.png" alt="anh"></a>
                </div>
            </div>
            <div class="col-md-4" style="background-color: rgb(54, 54, 54); text-align: center; position: relative;">
    <!-- Hiển thị số lượng sản phẩm trong giỏ hàng -->
    <div class="giohang">
        <?php
        // Kiểm tra và tính số lượng sản phẩm trong giỏ hàng
        $sll = 0;
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $sll += $item['sl']; // 'sl' là số lượng sản phẩm trong mỗi mặt hàng
            }
        }
        ?>
        <!-- Hiển thị số lượng trên biểu tượng -->
        <span 
            style="position: absolute; padding: 3px 8px; background-color: #fff; color: #000; 
            border-radius: 50%; left: 235px; top: 10px; font-size: 12px;">
            <?= $sll ?>
        </span>

        <!-- Danh sách các biểu tượng -->
        <ul style="list-style: none; padding: 0; margin: 0;">
            
            <a href="danh-sach-gio-hang.php" style="text-decoration: none;">
                <li class="icon-container">
                    <i class="fa fa-shopping-basket" style="font-size: 28px; color: rgb(255, 255, 255);"></i>
                    <p>GIỎ HÀNG</p>
                </li>
            </a>
            <a href="lich-su-mua-hang.php" style="text-decoration: none;">
                <li class="icon-container">
                    <i class="fa fa-history" style="font-size: 28px; color: rgb(255, 255, 255);"></i>
                    <p>LỊCH SỬ</p>
                </li>
            </a>
        </ul>
    </div>
</div>

        </div>
    </div>







    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12" style="background-color: rgb(211, 211, 211);">
                <div class="nav">
                    <ul>
                        <li><a href="danh-sach-sp.php">TRANG CHỦ</a></li>
                        <li><a href="danh-sach-sp.php">SẢN PHẨM</a></li>
                            <li><a href="gioi-thieu.php">GIỚI THIỆU</a></li>
                            <li><a href="tin-tuc.php">TIN TỨC</a></li>
                            <li><a href="lien-he.php">LIÊN HỆ</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <div class="container" style="margin-top: 20px;">
        <div class="row">
            <div class="col-md-7" style="
    padding-left: 0px;
">
                <div class="chuyen">
                    <p><span>TRANG CHỦ </span> / TIN TỨC</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: 30px;">
        <div class="row">
            <div class="col-md-4">
                <!-- ---------------------
                --------------------------- -->
                <div class="row">
                    <div class="serch">
                        <input type="text" placeholder="Tìm kiếm...">
                        <button><i class="fa fa-search"></i></button>
                    </div>
                </div>

                <!-- ---------------------
                --------------------------- -->

                <div class="row" style="margin-top: 50px;">
                    <div class="baiviet">
                        <h5>BÀI VIẾT MỚI</h5>
                    </div>
                </div>


                <div class="row">
                    <div class="out">

                        <table>
                            <tr>
                                <td>
                                    <img src="../../bigshoes/css/tin-tuc/img/1.jpg" alt="">
                                </td>
                                <td>
                                    <p>Nike Air Max làm từ tảo biển tuy xấu nhưng vẫn rất bán sạch </p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="../../bigshoes/css/tin-tuc/img/2.jpg" alt="">
                                </td>
                                <td>
                                    <p>Ai đăng ký trước mới mua được giày Pegasus Or Bike Console</p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="../../bigshoes/css/tin-tuc/img/3.jpg" alt="">
                                </td>
                                <td>
                                    <p>10 phụ kiện mà tín đồ mê giày nên am hiểu và vận dụng tốt </p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="../../bigshoes/css/tin-tuc/img/5.jpg" alt="">
                                </td>
                                <td>
                                    <p>Top giày Jordan ấn tượng sắp ra mắt vào mùa xuân 2021 </p>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <img src="../../bigshoes/css/tin-tuc/img/7.jpg" alt="">
                                </td>
                                <td>
                                    <p>Hệ thống giày BIGSHOES - Uy tín làm nên thương hiệu </p>
                                </td>
                            </tr>


                        </table>



                    </div>
                </div>

            </div>
            <div class="col-md-8">
            <div class="row">
            <div class="card-body" style="padding-top: 0px; padding-right: 0px; padding-bottom: 0px; padding-left: 10px;">
        <p class="card-text">Adidas First One – Sự lựa chọn hoàn hảo cho phong cách và hiệu suất</p>
        <p class="gach"></p>
        <p class="nho">Adidas First One – Sự lựa chọn hoàn hảo cho phong cách và hiệu suất <br>
Adidas First One hiện đang làm mưa làm gió trên thị trường giày thể thao nhờ vào thiết kế thời thượng, công nghệ tiên tiến và sự thoải mái vượt trội. Đây chính là mẫu giày được nhiều tín đồ sneaker cũng như các vận động viên yêu thích, phù hợp cho cả hoạt động thể thao lẫn phong cách thời trang hàng ngày.
<br>
<br>
🔥 Tại sao Adidas First One lại được yêu thích? <br>
✅ Thiết kế hiện đại, đa dụng – Với kiểu dáng năng động, trẻ trung cùng những đường nét tinh tế, Adidas First One phù hợp với nhiều phong cách khác nhau, từ thể thao đến streetwear.
<br>
<br>
✅ Công nghệ đệm êm ái – Được tích hợp công nghệ Boost hoặc Lightstrike, giúp giảm áp lực lên chân, mang đến sự thoải mái tối đa khi di chuyển.
<br>
<br>
✅ Chất liệu cao cấp, bền bỉ – Phần upper được làm từ vải mesh thoáng khí kết hợp với da tổng hợp, giúp giày nhẹ nhưng vẫn đảm bảo độ bền.
<br>
<br>
✅ Bộ đế ngoài linh hoạt – Đế cao su được thiết kế đặc biệt giúp tăng độ bám, hỗ trợ tối đa trong các hoạt động thể thao và di chuyển hàng ngày.
<br>
<br>
🎯 Adidas First One phù hợp với ai? <br>
Những ai yêu thích sneaker phong cách hiện đại, dễ dàng phối đồ. <br>
Người cần một đôi giày thoải mái, nhẹ nhàng để di chuyển suốt cả ngày. <br>
Các vận động viên, người tập gym, chạy bộ muốn có một đôi giày thể thao chất lượng cao. <br>
💥 Sẵn sàng trải nghiệm Adidas First One? <br>
Dòng giày này hiện có nhiều phiên bản màu sắc đa dạng, phù hợp với cả nam và nữ. Nếu bạn đang tìm kiếm một đôi sneaker đa năng, phong cách và thoải mái, Adidas First One chính là lựa chọn hoàn hảo!
<br>
👉 Bạn đã sẵn sàng để sở hữu đôi giày hot nhất này chưa? 🔥</p>
        <p class="ngay">
            
        </p>
    </div>

    </div>
</div>
</div>
</div>









 



    <div class="container-fluid now2" style="margin-top: 70px;">
        <div class="row">
            <div class="container" style="margin-top: 50px;">
                <div class="row">
                    <div class="col-md-3">
                        <div class="fo">
                        <img src="../../bigshoes/css/danh-sach-sp/img/logooo.png" alt="" style ="width:60px;">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="fo">
                            <h5>Shop</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <h5>Hỗ trợ</h5>
                    </div>
                    <div class="col-md-3">
                        <h5>Tin khuyến mãi</h5>
                    </div>
                </div>

                <div class="row" style="margin-top: 0px;">
                    <div class="col-md-3">
                        <div class="fo">
                            <ul>

                                <li>
                                    <p>
                                    Nhiệm vụ của chúng tôi là mang đến những sản phẩm chất lượng với giá cả tốt nhất cho khách hàng. Được hỗ trợ khách hàng là niềm vinh dự của chúng tôi . <br><br>
                                    Xin cám ơn !                                    
                                </p>
                                </li>
                                <li><i class="fa fa-facebook "></i>
                                    <i class="fa fa-firefox"></i>
                                    <i class="fa fa-pinterest-p"></i>
                                    <i class="fa fa-youtube"></i>

                                </li>
                            </ul>
                        </div>

                    </div>
                    <div class="col-md-3">
                        <div class="fo">

                            <ul>

                                <li>
                                    <p>Trang chủ</p>
                                </li>
                                <li>
                                    <p>Cửa hàng</p>
                                </li>
                                <li>
                                    <p>Giới thiệu</p>
                                </li>
                                <li>
                                    <p>Liên hệ</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="fo">

                            <ul>

                                <li>
                                    <p>Ưu đãi</p>
                                </li>
                                <li>
                                    <p>Giao nhận</p>
                                </li>
                                <li>
                                    <p>Đổi trả</p>
                                </li>
                                <li>
                                    <p>Bảo mật</p>
                                </li>

                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="fo">
                            <ul>
                                <li>
                                    <p>Nhập vào email của bạn để đăng ký nhận tin khuyến mãi ...</p>
                                </li>
                                <li>
                                    <input type="text" placeholder="You@gmail.com">
                                    <a href="#">Đăng ký</a>
                                </li>
                            </ul>
                        </div>


                    </div>

                </div>

            </div>
        </div>
    </>









    <script type="text/javascript">
        const nextIcon = ' <i class="fa fa-chevron-left" style="font-size:36px;color:black"></i>';
        const preIcon = ' <i class="fa fa-chevron-right" style="font-size:36px;color:black"></i>';
        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            responsiveClass: true,
            navText: [
                nextIcon,
                preIcon
            ],
            responsive: {
                0: {
                    items: 1,
                    nav: true
                },
                600: {
                    items: 3,
                    nav: false
                },
                1200: {
                    items: 5,
                    nav: true,
                    loop: false
                }
            }
        })
    </script>




    <script src=" https://code.jquery.com/jquery-3.2.1.slim.min.js " integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN " crossorigin="anonymous "></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js " integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q " crossorigin="anonymous "></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js " integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl " crossorigin="anonymous "></script>











</body>

</html>