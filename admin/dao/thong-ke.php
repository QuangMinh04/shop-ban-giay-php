<?php
    require_once ('pdo.php');

    function thong_ke_hang_hoa(){
    $sql = "SELECT lo.ma_loai, lo.ten_loai,"
            . " COUNT(*) so_luong,"
            . " MIN(hh.don_gia) gia_min,"
            . " MAX(hh.don_gia) gia_max,"
            . " SUM(hh.don_gia) gia_sum"
            . " FROM hang_hoa hh "
            . " JOIN loai_hang lo ON lo.ma_loai=hh.ma_loai "
            . " GROUP BY lo.ma_loai, lo.ten_loai";
    return pdo_query($sql);
    }

    function thong_ke_binh_luan(){
    $sql = "SELECT hh.ma_hh, hh.ten_hh,"
            . " COUNT(*) so_luong,"
            . " MIN(bl.ngay_bl) cu_nhat,"
            . " MAX(bl.ngay_bl) moi_nhat"
            . " FROM binh_luan bl "
            . " JOIN hang_hoa hh ON hh.ma_hh=bl.ma_hh "
            . " GROUP BY hh.ma_hh, hh.ten_hh"
            . " HAVING so_luong > 0";
    return pdo_query($sql);
    }
    
    function thong_ke_doanh_thu_theo_thang(){
        $sql = "SELECT DATE_FORMAT(hd.ngay_tao, '%m-%Y') AS thang_nam, 
                       SUM(hd.tong_tien) AS tong_tien
                FROM hoa_don hd
                WHERE hd.trang_thai = 'Đã thanh toán'
                GROUP BY thang_nam
                ORDER BY STR_TO_DATE(thang_nam, '%m-%Y') DESC";
        return pdo_query($sql);
    }
    
    

?>