<?php
// Khái niệm
// Namespace giúp tạo ra 1 vùng không gian cho hàm và lớp nói chung và trong
// PHP nói riêng
// Ví dụ
// include "nsp1.php";
// include "nsp2.php";
// Khai báo namespace 
// Ct: namespace Name;
// Namespace luôn được tạo ở đâu file 
use nsp1\SinhVien;
use nsp2\SinhVien as SV;
include "nsp1.php";
include "nsp2.php";
$sv2 = new SV();
$sv2->hoTen;
$sv1 = new SinhVien();
$sv1->hoTen;
?>