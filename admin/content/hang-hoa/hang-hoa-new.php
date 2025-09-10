<?php
require_once ('../../dao/pdo.php');
ob_start();
session_start();
check_login();

if (isset($_SESSION['success_message'])) {
    echo "<script>alert('" . $_SESSION['success_message'] . "');</script>";
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta content="" name="description" />
    <meta content="webthemez" name="author" />
    <title>QUẢN TRỊ</title>
    <!-- Bootstrap Styles-->
    <link href="../../../css/admin/css/bootstrap.css" rel="stylesheet" />
    <!-- FontAwesome Styles-->
    <link href="../../../css/admin/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom Styles-->
    <link href="../../../css/admin/css/custom-styles.css" rel="stylesheet" />
    <!-- Google Fonts-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <script src="../../../css/admin/js/jquery-1.10.2.js"></script>
    <script src="../../../css/admin/js/bootstrap.min.js"></script>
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
                    <h1>QUẢN LÝ HÀNG HÓA</h1>
                    <p>Điền đầy đủ thông tin để tiến hành thêm hàng hóa mới :</p>
                    <!-- /. CODE XỬ LÝ PHP -->
                    <?php
require_once('../../dao/pdo.php');
require_once('../../dao/hang-hoa.php');
require_once('../../dao/loai-hang.php');


// Hàm kiểm tra tên hàng hóa có tồn tại không
function hang_hoa_ton_tai($ten_hh) {
    $sql = "SELECT COUNT(*) FROM hang_hoa WHERE ten_hh = ?";
    return pdo_query_value($sql, $ten_hh) > 0;
}

// Kiểm tra nếu yêu cầu AJAX kiểm tra tên sản phẩm
if (isset($_POST['ajax_check']) && isset($_POST['ten_hh'])) {
    echo hang_hoa_ton_tai(trim($_POST['ten_hh'])) ? "1" : "0";
    exit();
}

// Xử lý thêm hàng hóa
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['btn_insert'])) {
    $ten_hh = trim($_POST['ten_hh']);
    $don_gia = trim($_POST['don_gia']);
    $giam_gia = trim($_POST['giam_gia']);
    $mo_ta = trim($_POST['mo_ta']);
    $ma_loai = $_POST['ma_loai'];

    // Kiểm tra lỗi dữ liệu nhập vào
    if (empty($ten_hh) || empty($don_gia) || !is_numeric($don_gia) || $don_gia <= 0) {
        $_SESSION['error_message'] = "Vui lòng nhập đầy đủ và chính xác thông tin sản phẩm.";
    } elseif (hang_hoa_ton_tai($ten_hh)) {
        $_SESSION['error_message'] = "Tên sản phẩm đã tồn tại.";
    } else {
        // Xử lý hình ảnh
        $up_hinh = save_file("hinh", "../../../../bigshoes/css/admin/images/products/");
        $hinh = strlen($up_hinh) > 0 ? $up_hinh : 'product.png';

        // Chèn dữ liệu vào DB
        hang_hoa_insert($ten_hh, $hinh, $don_gia, $giam_gia, $mo_ta, $ma_loai);
        $_SESSION['success_message'] = "Thêm hàng hóa thành công!";
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}
?>

<?php
        if (isset($_SESSION['success_message'])) {
            echo "<div class='alert alert-success'>" . $_SESSION['success_message'] . "</div>";
            unset($_SESSION['success_message']);
        }
        if (isset($_SESSION['error_message'])) {
            echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
            unset($_SESSION['error_message']);
        }
        ?>

        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Tên hàng hóa:</label>
                <input type="text" class="form-control" id="ten_hh" name="ten_hh" placeholder="Nhập tên hàng hóa">
            </div>
            <div class="form-group">
                <label>Đơn giá:</label>
                <input type="number" class="form-control" id="don_gia" name="don_gia" placeholder="Nhập đơn giá">
            </div>
            <div class="form-group">
                <label>Giảm giá (%):</label>
                <input type="number" class="form-control" id="giam_gia" name="giam_gia" min="0" max="100" placeholder="Nhập giảm giá">
            </div>
            <div class="form-group">
                <label>Hình ảnh:</label>
                <input type="file" class="form-control-file" name="hinh">
            </div>
            <div class="form-group">
                <label>Mô tả:</label>
                <textarea class="form-control" rows="5" id="mo_ta" name="mo_ta" placeholder="Mô tả hàng hóa"></textarea>
            </div>
            <div class="form-group">
                <label>Mã loại:</label>
                <select name="ma_loai" class="form-control">
                    <?php
                    $loai_select_list = loai_hang_select_all();
                    foreach ($loai_select_list as $loai) {
                        echo '<option value="' . $loai['ma_loai'] . '">' . $loai['ten_loai'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <button type="submit" name="btn_insert" class="btn btn-primary">Thêm mới</button>
        </form>
    </div>

    <script>
        function validateForm() {
            var ten_hh = document.getElementById("ten_hh").value.trim();
            var don_gia = document.getElementById("don_gia").value.trim();
            var giam_gia = document.getElementById("giam_gia").value.trim();
            var isValid = true;
            var errorMsg = "";

            // Kiểm tra tên hàng hóa không được bỏ trống
            if (ten_hh === "") {
                errorMsg += "Tên sản phẩm không được bỏ trống.\n";
                isValid = false;
            }

            // Kiểm tra giá sản phẩm không được bỏ trống và phải hợp lệ
            if (don_gia === "") {
                errorMsg += "Giá sản phẩm không được bỏ trống.\n";
                isValid = false;
            } else if (isNaN(don_gia) || don_gia <= 0) {
                errorMsg += "Giá sản phẩm phải là số hợp lệ và lớn hơn 0.\n";
                isValid = false;
            }

            // Kiểm tra giảm giá (nếu nhập) phải hợp lệ
            if (giam_gia !== "" && (isNaN(giam_gia) || giam_gia < 0 || giam_gia > 100)) {
                errorMsg += "Giảm giá phải từ 0 đến 100%.\n";
                isValid = false;
            }

            if (!isValid) {
                alert(errorMsg);
                return false;
            }

            // Kiểm tra tên sản phẩm đã tồn tại hay chưa bằng AJAX
            var duplicate = false;
            $.ajax({
                url: '', // Gửi đến chính file này
                type: 'POST',
                data: { ajax_check: 1, ten_hh: ten_hh },
                async: false,
                success: function(response) {
                    if (response === "1") {
                        duplicate = true;
                    }
                }
            });

            if (duplicate) {
                alert("Tên sản phẩm đã tồn tại. Vui lòng nhập tên khác.");
                return false;
            }

            return true; // Cho phép gửi form nếu hợp lệ
        }
    </script>

                </div>
            </div>
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER -->
    <!-- JS Scripts -->
    <script src="../../../css/admin/js/jquery-1.10.2.js"></script>
    <script src="../../../css/admin/js/bootstrap.min.js"></script>
    <script src="../../../css/admin/js/jquery.metisMenu.js"></script>
    <script src="../../../css/admin/js/custom-scripts.js"></script>
    
</body>
</html>
