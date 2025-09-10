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
                            <p>Điền đầy đủ thông tin để tiến hành đăng ký khách hàng mới :</p>
                            <!-- /. CODE XỬ LÝ PHP  -->
                            <?php
require_once('../../dao/khach-hang.php');
extract($_REQUEST);
$insert_success = false; // Khởi tạo trạng thái mặc định
if (array_key_exists("btn_insert", $_REQUEST)) {
    $existing = khach_hang_select_by_id($ma_kh);
    if ($existing) {
        echo "<script>alert('Tên đăng nhập đã tồn tại! Vui lòng nhập mã khác.');</script>";
    } else {
        khach_hang_insert($ma_kh, $ho_ten, $mat_khau, $email, $dia_chi);
        $insert_success = true; // Đặt trạng thái thêm thành công
    }
}
?>


                            <!-- /. CONTENT  -->
                            <form action="" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                            <label for="">Tên đăng nhập:</label>
                            <input type="text" class="form-control" name="ma_kh"
                                placeholder="Nhập tên đăng nhập ...">
                            </div>

                            <div class="form-group">
                            <label for="">Họ và tên:</label>
                            <input type="text" class="form-control" name="ho_ten"
                                placeholder="Nhập họ và tên ...">
                            </div>

                            <div class="form-group">
                            <label for="">Mật khẩu:</label>
                            <input type="text" class="form-control" name="mat_khau"
                                placeholder="Nhập mật khẩu ...">
                            </div>
                            
                            <div class="form-group">
                            <label for="">Email:</label>
                            <input type="text" class="form-control" name="email"
                                placeholder="Nhập email ...">
                            </div>

                            <div class="form-group">
                            <label for="">Địa chỉ:</label>
                            <input type="text" class="form-control" name="dia_chi"
                                placeholder="Nhập địa chỉ ...">
                            </div>

                            <div class="form-group">
                            <label for="">Vai trò:</label>
                            <input type="text" class="form-control"
                                placeholder="Khách hàng ..." readonly>
                            </div>

                            <button type="submit" name="btn_insert" class="btn btn-primary">Thêm mới</button>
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
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    form.addEventListener("submit", function (e) {
        // Lấy các giá trị từ các trường
        const maKh = document.querySelector("input[name='ma_kh']").value.trim();
        const hoTen = document.querySelector("input[name='ho_ten']").value.trim();
        const matKhau = document.querySelector("input[name='mat_khau']").value.trim();
        const email = document.querySelector("input[name='email']").value.trim();
        const diaChi = document.querySelector("input[name='dia_chi']").value.trim();

        // Kiểm tra dữ liệu
        if (!maKh) {
            alert("Tên đăng nhập không được để trống!");
            e.preventDefault(); // Ngăn gửi form
            return;
        }

        if (!hoTen) {
            alert("Họ và tên không được để trống!");
            e.preventDefault();
            return;
        }

        if (!matKhau) {
            alert("Mật khẩu không được để trống!");
            e.preventDefault();
            return;
        }

        if (matKhau.length < 6) {
            alert("Mật khẩu phải có ít nhất 6 ký tự!");
            e.preventDefault();
            return;
        }

        if (!email) {
            alert("Email không được để trống!");
            e.preventDefault();
            return;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            alert("Email không đúng định dạng!");
            e.preventDefault();
            return;
        }

        if (!diaChi) {
            alert("Địa chỉ không được để trống!");
            e.preventDefault();
            return;
        }
    });

    // Thông báo từ PHP nếu thêm thành công
    const insertSuccess = <?php echo json_encode($insert_success); ?>;
    if (insertSuccess) {
        alert("Thêm khách hàng thành công. Xin cảm ơn!");
    }
});
</script>


   
</body>
</html>
