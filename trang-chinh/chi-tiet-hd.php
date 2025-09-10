<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/products.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Giới Thiệu</title>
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
                    if (!isset($_SESSION['user'])) {
                        ?>
                        <a href="../../bigshoes/tai-khoan/dang-nhap.php">
                            <p><strong>ĐĂNG NHẬP / ĐĂNG KÍ</strong></p>
                        </a>
                    <?php } else { ?>
                        <a href="../../bigshoes/tai-khoan/thong-tin-tk.php">
                            <p><strong>XIN CHÀO <?= $_SESSION['user']['ho_ten'] ?></strong></p>
                        </a>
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
                    <span style="position: absolute; padding: 3px 8px; background-color: #fff; color: #000; 
            border-radius: 50%; left: 235px; top: 10px; font-size: 12px;">
                        <?= $sll ?>
                    </span>

                    <!-- Danh sách các biểu tượng -->
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        
                        <a href="danh-sach-gio-hang.php" style="text-decoration: none;">
                            <li class="icon-container">
                                <i class="fa fa-shopping-basket"
                                    style="font-size: 28px; color: rgb(255, 255, 255);"></i>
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

    <?php
    // Kết nối cơ sở dữ liệu
    $mysqli = new mysqli("localhost", "root", "", "bigshoes");
    if ($mysqli->connect_error) {
        die("Kết nối thất bại: " . $mysqli->connect_error);
    }

    // Lấy mã hóa đơn từ URL
    $ma_hd = isset($_GET['ma_hd']) ? $_GET['ma_hd'] : 0;

    // Lấy thông tin chi tiết hóa đơn
    $query = "SELECT hoa_don_chi_tiet.ma_hd, hoa_don_chi_tiet.so_luong, hoa_don_chi_tiet.don_gia, hang_hoa.ten_hh, hang_hoa.giam_gia
FROM hoa_don_chi_tiet
JOIN hang_hoa ON hoa_don_chi_tiet.ma_hh = hang_hoa.ma_hh
WHERE hoa_don_chi_tiet.ma_hd = $ma_hd";

    $result = $mysqli->query($query);
    $chi_tiet_hoa_don = $result->fetch_all(MYSQLI_ASSOC);

    // Đóng kết nối cơ sở dữ liệu
    $mysqli->close();
    ?>


    <div class="container" style="margin-top: 50px;">
        <h2>Chi Tiết Hóa Đơn #<?php echo $ma_hd; ?></h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sản phẩm</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (count($chi_tiet_hoa_don) > 0) {
                    $stt = 1;
                    $tong_tien = 0;
                    foreach ($chi_tiet_hoa_don as $chi_tiet) {
                        $giam_gia = $chi_tiet['giam_gia']; // Lấy giá trị giảm giá
                        $don_gia_sau_giam = $chi_tiet['don_gia'] - ($chi_tiet['don_gia'] * $giam_gia / 100); // Đơn giá sau giảm
                        $thanh_tien = $chi_tiet['so_luong'] * $don_gia_sau_giam; // Thành tiền
                        $tong_tien += $thanh_tien; // Tính tổng tiền
                
                        echo "<tr>";
                        echo "<td>{$stt}</td>";
                        echo "<td>{$chi_tiet['ten_hh']}</td>";
                        echo "<td>{$chi_tiet['so_luong']}</td>";
                        echo "<td>" . number_format($don_gia_sau_giam, 0, ',', '.') . " đ</td>"; // Hiển thị đơn giá sau giảm
                        echo "<td>" . number_format($thanh_tien, 0, ',', '.') . " đ</td>"; // Hiển thị thành tiền
                        echo "</tr>";
                        $stt++;
                    }
                    // Dòng tổng tiền
                    echo "<tr>";
                    echo "<td style='text-align: left;'><strong>Tổng tiền</strong></td>";
                    echo "<td colspan='3'></td>"; // Các ô trống để căn chỉnh
                    echo "<td style='text-align: left;'><strong>" . number_format($tong_tien, 0, ',', '.') . " đ</strong></td>";
                    echo "</tr>";
                } else {
                    echo "<tr><td colspan='6' style='text-align: center;'>Không có chi tiết hóa đơn</td></tr>";
                }
                ?>


            </tbody>
        </table>
        <a href="lich-su-mua-hang.php" class="btn btn-primary">Quay lại Lịch sử mua hàng</a>
    </div>








    <div class="container-fluid now2" style="margin-top: 70px;">
        <div class="row">
            <div class="container" style="margin-top: 50px;">
                <div class="row">
                    <div class="col-md-3">
                        <div class="fo">
                            <img src="../../bigshoes/css/danh-sach-sp/img/logooo.png" alt="" style="width:60px;">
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
                                        Nhiệm vụ của chúng tôi là mang đến những sản phẩm chất lượng với giá cả tốt nhất
                                        cho khách hàng. Được hỗ trợ khách hàng là niềm vinh dự của chúng tôi . <br><br>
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




        <script src=" https://code.jquery.com/jquery-3.2.1.slim.min.js "
            integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN "
            crossorigin="anonymous "></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js "
            integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q "
            crossorigin="anonymous "></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js "
            integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl "
            crossorigin="anonymous "></script>











</body>

</html>