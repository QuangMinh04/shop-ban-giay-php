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
        <p class="card-text">Top 10 những đôi giày nổi bật tại BIGSHOES</p>
        <p class="gach"></p>
        <p class="nho">Với hệ thống giày lớn đầy đủ mẫu mã đa dạng thì Top 10 Đôi Giày Nổi Bật Tại BIGSHOES: Phong Cách, Chất Lượng Và Đẳng Cấp <br>

BIGSHOES luôn tự hào là hệ thống cửa hàng giày uy tín, mang đến cho khách hàng những sản phẩm chất lượng và phong cách thời thượng nhất. Trong số hàng trăm mẫu mã đa dạng, 10 đôi giày dưới đây đã và đang làm mưa làm gió trên thị trường, trở thành lựa chọn hàng đầu của giới trẻ và những người yêu thích thời trang. Hãy cùng khám phá tại sao chúng lại nổi bật và được săn đón đến vậy!
<br>
1. Nike Air Max – Biểu Tượng Của Sự Đẳng Cấp <br>
Nike Air Max luôn đứng đầu trong danh sách những đôi giày bán chạy nhất tại BIGSHOES. Với thiết kế độc đáo, tích hợp công nghệ đệm khí tiên tiến, đôi giày này không chỉ mang lại sự êm ái khi di chuyển mà còn thể hiện phong cách thời trang sành điệu. Không quá ngạc nhiên khi Air Max luôn cháy hàng ngay khi vừa ra mắt.
<br>
2. Adidas Ultraboost – Sự Hoàn Hảo Của Công Nghệ Và Phong Cách <br>
Được biết đến với công nghệ Boost độc quyền, Adidas Ultraboost mang đến cảm giác nhẹ nhàng và thoải mái tuyệt đối. Đây là lựa chọn hoàn hảo cho những ai yêu thích vận động và muốn thể hiện cá tính qua từng bước chân.
<br>
3. Converse Chuck Taylor – Huyền Thoại Không Bao Giờ Lỗi Mốt <br>
Với thiết kế cổ điển và đơn giản nhưng vô cùng tinh tế, Converse Chuck Taylor đã ghi dấu ấn trong lòng giới trẻ suốt nhiều thập kỷ. Đôi giày này không chỉ dễ phối đồ mà còn tạo nên phong cách năng động, trẻ trung.
<br>
4. Vans Old Skool – Phong Cách Đường Phố Đầy Cá Tính <br>
Vans Old Skool luôn là biểu tượng của thời trang đường phố. Với thiết kế sọc trắng đặc trưng và chất liệu bền bỉ, đôi giày này phù hợp cho cả nam và nữ yêu thích sự thoải mái và phóng khoáng.
<br>
5. Puma RS-X – Phá Cách Và Hiện Đại <br>
Puma RS-X nổi bật với thiết kế độc đáo và phối màu ấn tượng. Không chỉ mang lại sự thoải mái, đôi giày này còn giúp bạn nổi bật giữa đám đông với phong cách trẻ trung, hiện đại.
<br>
6. Nike Jordan – Sự Kết Hợp Hoàn Hảo Giữa Thời Trang Và Thể Thao <br>
Được lấy cảm hứng từ huyền thoại bóng rổ Michael Jordan, dòng Nike Jordan luôn khẳng định đẳng cấp với thiết kế mạnh mẽ, cá tính. Đây là sự lựa chọn không thể thiếu của các tín đồ sneaker.
<br>
7. Balenciaga Triple S – Đôi Giày "Hầm Hố" Được Săn Đón <br>
Với thiết kế "hầm hố" và độc lạ, Balenciaga Triple S đã tạo nên cơn sốt trong giới thời trang. Đôi giày này không chỉ gây ấn tượng bởi vẻ ngoài khác biệt mà còn mang lại cảm giác thoải mái và đẳng cấp.
<br>
8. Gucci Ace – Sự Sang Trọng Và Đẳng Cấp <br>
Đôi giày thể thao Gucci Ace mang đậm dấu ấn thời trang cao cấp với họa tiết logo đặc trưng. Đây là sự lựa chọn hoàn hảo cho những ai yêu thích phong cách sang trọng, lịch lãm.
<br>
9. New Balance 990 – Phong Cách Retro Đầy Cuốn Hút <br>
New Balance 990 chinh phục khách hàng bởi thiết kế retro cổ điển cùng sự thoải mái khi mang. Với chất liệu cao cấp và độ bền tuyệt vời, đôi giày này đã khẳng định được vị thế trong làng thời trang.
<br>
10. Yeezy Boost – Cơn Sốt Chưa Bao Giờ Hạ Nhiệt <br>
Là sự kết hợp hoàn hảo giữa Adidas và Kanye West, Yeezy Boost luôn trong tình trạng cháy hàng ngay khi vừa ra mắt. Thiết kế tối giản, độc đáo cùng công nghệ Boost êm ái đã khiến đôi giày này trở thành biểu tượng của thời trang đường phố.
<br>
Tại Sao Nên Chọn Mua Giày Tại BIGSHOES? <br>
BIGSHOES không chỉ cung cấp sản phẩm chất lượng mà còn cam kết mang lại trải nghiệm mua sắm tuyệt vời cho khách hàng. Với chính sách đổi trả linh hoạt, đội ngũ nhân viên tư vấn tận tình và nhiều chương trình khuyến mãi hấp dẫn, BIGSHOES tự hào là điểm đến tin cậy của những tín đồ yêu giày.
<br>
Kết Luận <br>
Top 10 đôi giày nổi bật tại BIGSHOES không chỉ đại diện cho phong cách thời trang đa dạng mà còn khẳng định đẳng cấp và cá tính của người mang. Dù bạn yêu thích phong cách năng động, cổ điển hay hiện đại, BIGSHOES đều có thể đáp ứng mọi nhu cầu của bạn. Hãy ghé thăm cửa hàng hoặc website của chúng tôi để khám phá thêm nhiều mẫu giày độc đáo và cập nhật xu hướng mới nhất!</p>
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