<?php
// Đa hình (Polymorphism) trong OOP
// Đa hình là một tính chất cho phép các đối tượng thuộc các lớp khác 
// nhau có thể được xử lý thông qua cùng một giao diện (interface)
// hoặc lớp cha (parent class)
// Khai đa hình 
interface HinhHoc {
    public function tinhDienTich();
    public function tinhChuVi();
}
class HinhTron implements HinhHoc {
    public $banKinh;
    public function __construct($banKinh) {
        $this->banKinh = $banKinh;
    }
    public function tinhDienTich() {
        return pi() * pow($this->banKinh, 2);
    }
    public function tinhChuVi() {
        return 2 * pi() * $this->banKinh;
    }
}
/*
Xây dựng chương trình quản lý phương tiện giao thông gồm:
1. Lớp cha PhuongTien
Có các thuộc tính:
ten
hangSanXuat
Có phương thức:
hienThiThongTin()
tinhVanToc()
(phương thức này sẽ được các lớp con tự định nghĩa lại)
2. Lớp con XeMay
Có thêm thuộc tính dungTich
Ghi đè phương thức:
tinhVanToc() → trả về "Vận tốc trung bình của xe máy: 60 km/h"
3. Lớp con OTo
Có thêm thuộc tính soChoNgoi
Ghi đè phương thức:
tinhVanToc() → trả về "Vận tốc trung bình của ô tô: 100 km/h"
4. Lớp con XeTai
Có thêm thuộc tính taiTrong
Ghi đè phương thức:
tinhVanToc() → trả về "Vận tốc trung bình của xe tải: 70 km/h"
5. Yêu cầu thực hiện
Tạo mảng chứa nhiều đối tượng: xe máy, ô tô, xe tải
Duyệt mảng và gọi chung phương thức:
hienThiThongTin()
tinhVanToc()
Quan sát: cùng 1 lời gọi nhưng mỗi đối tượng cho kết quả khác nhau
*/