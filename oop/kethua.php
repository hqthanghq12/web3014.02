<?php
// Tính chất kế thừa (Inheritance) trong OOP
// Kế thừa là một tính chất cho phép tạo ra một lớp mới (Lớp con) dựa trên
// một lớp đã tồn tại (lớp cha), lớp mới sẽ kế thừa một phần hoặc tất cả các thuộc tính
// và phương thức của lớp đã tồn tại
// Lớp cha
class Nguoi {
    // Thuộc tính
    public $hoTen;
    public $ngaySinh;
    public function __construct($hoTen, $ngaySinh) {
        $this->hoTen = $hoTen;
        $this->ngaySinh = $ngaySinh;
    }
    // Phương thức
    public function an() {
        echo "Tôi đang ăn.<br>";
    }
}
// Lớp con kế thừa từ lớp cha Nguoi
// Kế thừa được thực hiện bằng cách sử dụng từ khóa extends
// Trong PHP chỉ hỗ trợ kế thừa đơn,
// tức là một lớp con chỉ có thể kế thừa từ một lớp cha duy nhất
class SinhVien extends Nguoi {
    // Thuộc tính riêng của lớp con
    public $maSinhVien;
    public $diemTrungBinh;
    // Phương thức khởi tạo của lớp con
    public function __construct($hoTen, $ngaySinh, $maSinhVien, $diemTrungBinh) {
        // Gọi phương thức khởi tạo của lớp cha để khởi tạo thuộc tính của lớp cha
        parent::__construct($hoTen, $ngaySinh);
        // Khởi tạo thuộc tính riêng của lớp con
        $this->maSinhVien = $maSinhVien;
        $this->diemTrungBinh = $diemTrungBinh;
    }
    // Phương thức riêng của lớp con
    public function hoc() {
        echo "Tôi đang học.<br>";
    }
}
/*
Xây dựng chương trình quản lý nhân viên gồm:
1. Lớp cha NhanVien
Có các thuộc tính:
maNV
hoTen
luongCoBan
Có các phương thức:
Hàm khởi tạo __construct()
Phương thức hienThiThongTin()
2. Lớp con NhanVienVanPhong kế thừa từ NhanVien
Bổ sung:
phuCap
Có thêm phương thức:
tinhLuong() = luongCoBan + phuCap
3. Lớp con NhanVienSanXuat kế thừa từ NhanVien
Bổ sung:
soSanPham
donGiaSanPham
Có thêm phương thức:
tinhLuong() = luongCoBan + (soSanPham * donGiaSanPham)
4. Yêu cầu thực hiện
Tạo ít nhất 1 nhân viên văn phòng
Tạo ít nhất 1 nhân viên sản xuất
Hiển thị đầy đủ thông tin và lương của từng nhân viên
*/