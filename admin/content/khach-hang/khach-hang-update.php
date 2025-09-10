<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta content="" name="description" />
    <meta content="webthemez" name="author" />
    <title>ADMIN</title>
	<!-- Bootstrap Styles-->
    <link href="../../../css/admin/css/bootstrap.css" rel="stylesheet" />
     <!-- FontAwesome Styles-->
    <link href="../../../css/admin/css/font-awesome.css" rel="stylesheet" />
        <!-- Custom Styles-->
    <link href="../../../css/admin/css/custom-styles.css" rel="stylesheet" />
     <!-- Google Fonts-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <div id="wrapper">
        <nav class="navbar navbar-default top-navbar" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="../../../../bigshoes/trang-chinh/"><strong style = "margin-left: 40px;">BIG SHOES</strong></a>
            </div>
           
    <!-- Nav bar-->

            <ul class="nav navbar-top-links navbar-right">
                
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="../../../../bigshoes/tai-khoan/dang-xuat.php"><i class="fa fa-sign-out fa-fw"></i> Đăng xuất</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>

        </nav>
        <!--/. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                <li>
                        <a href="../thong-ke/thong-ke-list.php"><i class="fa fa-dashboard"></i>TRANG CHỦ</a>
                    </li>
                    <li>
                        <a href="../loai-hang/loai-hang-list.php"><i class="fa fa-list-alt" aria-hidden="true"></i>LOẠI HÀNG</a>
                    </li>
                    <li>
                        <a href="../hang-hoa/hang-hoa-list.php"><i class="fa fa-qrcode"></i>HÀNG HÓA</a>
                    </li>
                    
                    <li>
                        <a href="../khach-hang/khach-hang-list.php"><i class="fa fa-user"></i>KHÁCH HÀNG</a>
                    </li>
                    <li>
                        <a href="../binh-luan/binh-luan-list.php"><i class="fa fa-comment-o" aria-hidden="true"></i>BÌNH LUẬN</a>
                    </li>
                    <li>
                        <a href="../hoa-don/hoa-don-list.php"><i class="fa fa-edit"></i>ĐƠN HÀNG</a>
                    </li>
                    <li><a href="../lien-he/lien-he-list.php"><i class="fa fa-phone"></i>LIÊN HỆ</a></li>       
                </ul>
            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
		  <div class="header"> 
                        <div class="page-header">
                            <h1>QUẢN LÝ KHÁCH HÀNG</h1>
                            <p>Cập nhật lại thông tin khách hàng: </p>

                            <!-- /. CODE XỬ LÝ PHP  -->
                            <?php
                                require_once ('../../dao/khach-hang.php');
                                extract($_REQUEST);
                                $item = khach_hang_select_by_id($ma_kh);
                                extract($item);

                                extract($_REQUEST);
                                if(array_key_exists("btn_update",$_REQUEST)){
                                    khach_hang_update($ma_kh,$ho_ten,$mat_khau,$email,$dia_chi);
                                }
                            ?>
                            <!-- /. CONTENT  -->
                            <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">

                            <div class="form-group">
                            <label for="">Tên đăng nhập:</label>
                            <input type="text" class="form-control" name="ma_kh"
                                placeholder="Nhập tên đăng nhập ..." value="<?=$ma_kh?>" readonly>
                            </div>

                            <div class="form-group">
                            <label for="">Họ và tên:</label>
                            <input type="text" class="form-control" name="ho_ten"
                                placeholder="Nhập họ và tên ..." value="<?=$ho_ten?>">
                            </div>

                            <div class="form-group">
                            <label for="">Mật khẩu:</label>
                            <input type="text" class="form-control" name="mat_khau"
                                placeholder="Nhập mật khẩu ..." value="<?=$mat_khau?>">
                            </div>
                            
                            <div class="form-group">
                            <label for="">Email:</label>
                            <input type="text" class="form-control" name="email"
                                placeholder="Nhập email ..." value = "<?=$email?>">
                            </div>

                            <div class="form-group">
                            <label for="">Địa chỉ:</label>
                            <input type="text" class="form-control" name="dia_chi"
                                placeholder="Nhập địa chỉ ..." value = "<?=$dia_chi?>">
                            </div>

                            <div class="form-group">
                            <label for="">Vai trò:</label>
                            <input type="text" class="form-control"
                                placeholder="Khách hàng ..." readonly>
                            </div>

                            <button type="submit" name="btn_update" class="btn btn-danger">Cập nhật</button>
                        </form>
                        </div>
		</div>
            </div>
         <!-- /. PAGE WRAPPER  -->
        </div>
     <!-- /. WRAPPER  -->
    <!-- JS Scripts-->
    <!-- jQuery Js -->
    <script src="../../../css/admin/js/jquery-1.10.2.js"></script>
      <!-- Bootstrap Js -->
    <script src="../../../css/admin/js/bootstrap.min.js"></script>
    <!-- Metis Menu Js -->
    <script src="../../../css/admin/js/jquery.metisMenu.js"></script>
      <!-- Custom Js -->
    <script src="../../../css/admin/js/custom-scripts.js"></script>
    <script>
function validateForm() {
    let isValid = true;

    // Lấy giá trị từ input
    let hoTen = document.getElementsByName("ho_ten")[0].value.trim();
    let matKhau = document.getElementsByName("mat_khau")[0].value.trim();
    let email = document.getElementsByName("email")[0].value.trim();
    let diaChi = document.getElementsByName("dia_chi")[0].value.trim();

    // Xóa thông báo lỗi cũ
    document.querySelectorAll(".error-msg").forEach(el => el.remove());

    // Kiểm tra Họ và tên
    if (hoTen === "") {
        showError("ho_ten", "Họ và tên không được để trống");
        isValid = false;
    }

    // Kiểm tra Mật khẩu
    if (matKhau.length < 6) {
        showError("mat_khau", "Mật khẩu phải có ít nhất 6 ký tự");
        isValid = false;
    }

    // Kiểm tra Email
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        showError("email", "Email không hợp lệ");
        isValid = false;
    }

    // Kiểm tra Địa chỉ
    if (diaChi === "") {
        showError("dia_chi", "Địa chỉ không được để trống");
        isValid = false;
    }

    return isValid;
}

// Hàm hiển thị lỗi
function showError(inputName, message) {
    let inputElement = document.getElementsByName(inputName)[0];
    let errorElement = document.createElement("div");
    errorElement.className = "error-msg";
    errorElement.style.color = "red";
    errorElement.style.fontSize = "14px";
    errorElement.innerText = message;
    inputElement.parentNode.appendChild(errorElement);
}
</script>

   
</body>
</html>
