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
    <script src="../../../css/admin/js/jquery-1.10.2.js"></script>
    <script>
        // Danh sách tên loại đã có (có thể lấy từ cơ sở dữ liệu trong thực tế)
        var existingNames = ["Loại 1", "Loại 2", "Loại 3"]; // Dữ liệu mẫu, thay bằng dữ liệu thực từ DB

        function validateForm() {
            var tenLoai = document.getElementsByName("ten_loai")[0].value.trim();
            
            // Kiểm tra tên loại có rỗng không
            if (tenLoai == "") {
                alert("Tên loại không được để trống!");
                return false; // Ngừng gửi form nếu dữ liệu không hợp lệ
            }

            // Kiểm tra tên loại có bị trùng với tên đã có không
            if (existingNames.includes(tenLoai)) {
                alert("Tên loại này đã tồn tại! Vui lòng nhập tên khác.");
                return false; // Ngừng gửi form nếu tên loại đã tồn tại
            }

            // Nếu tất cả hợp lệ, form sẽ được gửi
            return true;
        }
    </script>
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
                <a class="navbar-brand" href="../../../../bigshoes/trang-chinh/"><strong style="margin-left: 40px;">BIG SHOES</strong></a>
            </div>
            <!-- Nav bar-->
            <ul class="nav navbar-top-links navbar-right">
               
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="../../../../bigshoes/tai-khoan/dang-xuat.php"><i class="fa fa-sign-out fa-fw"></i> Đăng xuất</a></li>
                    </ul>
                </li>
            </ul>
        </nav>

        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li><a href="../thong-ke/thong-ke-list.php"><i class="fa fa-dashboard"></i>TRANG CHỦ</a></li>
                    <li><a href="../loai-hang/loai-hang-list.php"><i class="fa fa-list-alt" aria-hidden="true"></i>LOẠI HÀNG</a></li>
                    <li><a href="../hang-hoa/hang-hoa-list.php"><i class="fa fa-qrcode"></i>HÀNG HÓA</a></li>
                    <li><a href="../khach-hang/khach-hang-list.php"><i class="fa fa-user"></i>KHÁCH HÀNG</a></li>
                    <li><a href="../binh-luan/binh-luan-list.php"><i class="fa fa-comment-o" aria-hidden="true"></i>BÌNH LUẬN</a></li>
                    <li><a href="../hoa-don/hoa-don-list.php"><i class="fa fa-edit"></i>ĐƠN HÀNG</a></li>    
                    <li><a href="../lien-he/lien-he-list.php"><i class="fa fa-phone"></i>LIÊN HỆ</a></li>   
                </ul>
            </div>
        </nav>

        <div id="page-wrapper">
            <div class="header">
                <div class="page-header">
                    <h1>QUẢN LÝ LOẠI HÀNG</h1>
                    <p>Điền đầy đủ thông tin để tiến hành thêm loại hàng mới :</p>

                    <!-- /. CODE XỬ LÝ PHP  -->
                    <?php
    require_once ('../../dao/loai-hang.php');

    // Kiểm tra nếu có yêu cầu thêm mới
    if(array_key_exists("btn_insert", $_REQUEST)) {
        $ten_loai = $_POST['ten_loai']; // Lấy tên loại từ form

        // Kiểm tra tên loại có bị trùng hay không
        if (check_name_exists($ten_loai)) {
            echo "<script>
                    alert('Tên loại này đã tồn tại! Vui lòng nhập tên khác.');
                    window.location.href = 'loai-hang-new.php'; // Chuyển hướng lại trang thêm loại hàng
                </script>";
        } else {
            // Nếu không trùng tên, thực hiện thêm mới
            loai_hang_insert($ten_loai);
            unset($ma_loai, $ten_loai);
            echo "<script>
                    alert('Thêm mới loại hàng thành công!');
                    window.location.href = 'loai-hang-list.php'; // Chuyển hướng tới danh sách sau khi thêm thành công
                </script>";
        }
    }

    // Hàm kiểm tra tên loại có tồn tại hay không
    function check_name_exists($ten_loai) {
        // Kết nối tới cơ sở dữ liệu
        $conn = new mysqli('localhost', 'root', '', 'bigshoes');
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Truy vấn kiểm tra tên loại
        $stmt = $conn->prepare("SELECT COUNT(*) FROM loai_hang WHERE ten_loai = ?");
        $stmt->bind_param("s", $ten_loai);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        return $count > 0; // Nếu có ít nhất 1 bản ghi trùng tên, trả về true
    }
?>

                    <!-- /. CONTENT  -->
                    <form action="" method="POST" onsubmit="return validateForm()">
                        <div class="form-group">
                            <label>Mã loại:</label>
                            <input class="form-control" placeholder="Auto number ..." name="ma_loai" readonly />
                        </div>
                        <div class="form-group">
                            <label for="">Tên loại:</label>
                            <input type="text" class="form-control" placeholder="Nhập tên loại ..." name="ten_loai" />
                        </div>
                        <div class="form-group form-check"></div>
                        <button type="submit" name="btn_insert" class="btn btn-danger">Thêm mới</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Js -->
    <script src="../../../css/admin/js/bootstrap.min.js"></script>
    <!-- Metis Menu Js -->
    <script src="../../../css/admin/js/jquery.metisMenu.js"></script>
    <!-- Custom Js -->
    <script src="../../../css/admin/js/custom-scripts.js"></script>
</body>
</html>
