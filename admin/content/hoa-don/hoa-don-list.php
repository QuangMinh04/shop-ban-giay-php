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
            <h1>QUẢN LÝ ĐƠN HÀNG</h1>
            <p>Dưới đây là danh sách các đơn hàng mà khách hàng đã đặt mua:</p>

            <!-- /. XỬ LÝ CODE PHP  -->
            <?php
                require_once ('../../dao/hoa-don.php');

                // Kiểm tra và xử lý yêu cầu hủy đơn hàng
                if (isset($_GET['cancel_order_id'])) {
                    $cancel_order_id = $_GET['cancel_order_id'];
                    $query = "UPDATE hoa_don SET tinh_trang = 2 WHERE ma_hd = $cancel_order_id AND tinh_trang != 1";
                    $mysqli = new mysqli("localhost", "root", "", "bigshoes");
                    $mysqli->query($query);
                    $mysqli->close();
                }

                $items = hoa_don_select_all();
            ?>
            <!-- /. CONTENT  -->
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>MÃ HĐ</th>
                        <th>MÃ KH</th>
                        <th>NGÀY MUA</th>
                        <th>GHI CHÚ</th>
                        <th>TÌNH TRẠNG</th>
                        <th>CHI TIẾT</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($items as $item) { 
                    extract($item);
                ?> 
                    <tr>
                        <td><?=$ma_hd?></td>
                        <td><?=$ma_kh?></td>
                        <td><?=$ngay_mua?></td>
                        <td><?=$ghi_chu?></td>
                        <td>
                            <?php
                                if ($tinh_trang == 0) {
                                    echo '<a href="thanh-toan-gio-hang.php?ma_hd=' . $ma_hd . '">';
                                    echo '<button class="btn btn-danger name="thanh_toan">Chưa thanh toán</button>';
                                    echo '</a>';
                                } elseif ($tinh_trang == 1) {
                                    echo '<button class="btn btn-primary name="thanh_toan">Đã thanh toán</button>';
                                } elseif ($tinh_trang == 2) {
                                    echo '<button class="btn btn-secondary">Đã hủy</button>';
                                }
                            ?>
                        </td>
                        <td><a href="chi-tiet-hoa-don.php?ma_hd=<?=$ma_hd?>&ma_kh=<?=$ma_kh?>"><button class="btn btn-success">Chi tiết</button></a></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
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
    
   
</body>
</html>
