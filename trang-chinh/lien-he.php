<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="../../bigshoes/css/lien-he/products.css">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/products.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.carousel.min.css">
    <link rel="stylesheet" href="../../bigshoes/css/chi-tiet-sp/plugin/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Liên Hệ</title>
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
        .form-container {
    margin-top: 0px;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-container h6 {
    font-weight: bold;
    font-size: 24px;
    color: #333;
    margin-bottom: 20px;
}

.form-container .form-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.form-container .form-row input {
    width: 48%;
}

.form-container .form-row textarea {
    width: 100%;
}

.form-container input,
.form-container textarea {
    width: 100%; /* Đảm bảo textarea chiếm toàn bộ chiều rộng của form */
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: all 0.3s ease;
    resize: vertical; /* Cho phép thay đổi kích thước chiều dọc của textarea */
}


.form-container input:focus,
 .form-container textarea:focus {
    border-color: #007bff;
    outline: none;
}

.form-container input[type="text"]:focus, .form-container input[type="email"]:focus, 
.form-container textarea:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.form-container button {
    padding: 12px 20px;
    background-color:rgb(213, 28, 7);
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.form-container button:hover {
    background-color:rgb(252, 122, 120);
}

.form-container .alert {
    margin-bottom: 20px;
    padding: 10px;
    font-size: 16px;
    border-radius: 5px;
}

.form-container .alert-success {
    background-color: #d4edda;
    color: #155724;
}

.form-container .alert-danger {
    background-color: #f8d7da;
    color: #721c24;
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
                    <p><span>TRANG CHỦ </span> / LIÊN HỆ</p>
                </div>
            </div>
        </div>
    </div>
    <?php
// Kết nối cơ sở dữ liệu
$conn = new mysqli("localhost", "root", "", "bigshoes");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra nếu biểu mẫu được gửi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // Validate dữ liệu đầu vào
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
    } else {
        // Lưu thông tin vào cơ sở dữ liệu
        $stmt = $conn->prepare("INSERT INTO lien_he (name, email, phone, address, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $address, $message);

        if ($stmt->execute()) {
            // Chỉ hiển thị thông báo thành công khi thông tin được lưu thành công
            $success = "Cảm ơn bạn đã gửi thông tin, chúng tôi sẽ phản hồi sớm!";
        } else {
            $error = "Lỗi: " . $conn->error;
        }
        $stmt->close();
    }
}



$conn->close();
?>

   
<div class="container" style="margin-top: 30px;">
    <div class="row">
        <!-- Thông tin liên hệ -->
        <div class="col-md-6">
            <div class="lienhe">
                <h6>THÔNG TIN LIÊN HỆ</h6>

                <table class="tus">
                    <tr>
                        <td><img src="../../bigshoes/css/lien-he/img/a.png" alt=""></td>
                        <td>2 Hải Đông, Hồng Hà, Hạ Long, Quảng Ninh, Việt Nam</td>
                    </tr>
                    <tr>
                        <td><img src="../../bigshoes/css/lien-he/img/f.png" alt=""></td>
                        <td>0987992831</td>
                    </tr>
                    <tr>
                        <td><img src="../../bigshoes/css/lien-he/img/s.png" alt=""></td>
                        <td>phamminhquang1903@gmail.com</td>
                    </tr>
                    <tr>
                        <td><img src="../../bigshoes/css/lien-he/img/d.png" alt=""></td>
                        <td>bigshoes.com</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td class="nu"><img src="../../bigshoes/css/lien-he/img/u.png" alt=""></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Form liên hệ -->
        <div class="col-md-6">
    <div class="form-container">
        
        <!-- Hiển thị thông báo thành công nếu có -->
        <?php if (isset($success) && !empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <!-- Hiển thị thông báo lỗi nếu có -->
        <?php if (isset($error) && !empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <!-- Họ và tên + Email cùng dòng -->
            <div class="form-row">
                <input type="text" name="name" placeholder="Họ và tên" required>
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <!-- Số điện thoại + Địa chỉ cùng dòng -->
            <div class="form-row">
                <input type="text" name="phone" placeholder="Số điện thoại">
                <input type="text" name="address" placeholder="Địa chỉ">
            </div>

            <textarea name="message" placeholder="Lời nhắn" rows="4" required></textarea>
            <button type="submit">GỬI</button>
        </form>
        
    </div>
</div>



    
    <div class="container-fluid" style="margin-top: 40px;">
        <div class="row">
            <div class="col-md-12">
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d10952.96438287425!2d107.114287091231!3d20.94567036436513!3m2!1i1024!2i768!4f13.1!5e0!3m2!1svi!2s!4v1735388715510!5m2!1svi!2s"
                        width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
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