<?php
/*
Ôn tập lập trình hướng đối tượng (OOP) trong PHP
đối tượng là gì?
đối tượng là 1 thực thể cụ thể
 Đối tượng có 2 đặc điểm chính:
 - Thuộc tính (properties): là những đặc điểm, tính chất của đối tượng
 - Phương thức (methods): là những hành động, chức năng mà đối tượng 
có thể thực hiện
Ví dụ: Đối tượng sinh viên
- Thuộc tính: Họ tên, Mã sinh viên, Ngày sinh, Điểm trung bình, ...
- Phương thức: Ăn , ngủ, chơi, học,...
Đặt câu hỏi: Sinh viên A = Sinh viên B
Class (Lớp): là một khuôn mẫu, một bản thiết kế để tạo ra các đối tượng
*/
// Định nghĩa lớp SinhVien
class SinhVien {
    // Thuộc tính (Hiểu đơn giản là các biến trong lớp)
    // Công thức: phạm vi truy cập $tên_thuộc_tính;
    // Phạm vi truy cập: public, private, protected
    // public: có thể truy cập từ bất kỳ đâu (trong lớp, ngoài lớp, lớp con)
    // private: chỉ có thể truy cập từ trong lớp
    // protected: có thể truy cập từ trong lớp và lớp con, 
    // nhưng không thể truy cập từ ngoài lớp (Thấy rõ hơn vào buổi sau)
    private $hoTen;
    public $maSinhVien; 
    public $ngaySinh;
    public $diemTrungBinh;
    // Phương thức khởi tạo (constructor): 
    // là một phương thức đặc biệt được gọi tự động khi tạo đối tượng từ lớp
    // Công thức: function __construct(tham_số) { code triển khai }
    // Tham số có thể có hoặc không, nếu có thì cách nhau bằng dấu phẩy
    public function __construct($hoTen, $maSinhVien, $ngaySinh, $diemTrungBinh) {
        $this->hoTen = $hoTen;
        $this->maSinhVien = $maSinhVien;
        $this->ngaySinh = $ngaySinh;
        $this->diemTrungBinh = $diemTrungBinh;
    }
    // Phương thức (Hiểu đơn giản là các hàm trong lớp)
    // Công thức: phạm vi truy cập 
    // function tên_phương_thức(tham_số) 
    // { code triển kh }
    // Tham số có thể có hoặc không, nếu có thì cách nhau bằng dấu phẩy
    // Phương thức có return hoặc không có return, 
    // nếu có return thì trả về giá trị sau khi thực hiện xong
    public function an() {
        echo "Tôi đang ăn.<br>";
    }
    public function noi(){
        echo "Tôi tên là: " . $this->hoTen;
        // Trong class muốn truy cập đện thuộc tính hoặc phương thức 
        // của chính nó thì sử dụng từ khóa $this
        // ví dụ:
        // Gọi thuộc tính: $this->tên_thuộc_tính
        // Gọi phương thức: $this->tên_phương_thức()
    }
    // => Tính chất đóng gói (Encapsulation):
    // Đóng gói thuộc tính và phương thức cỉa đối tượng 
    // hoặc lớp thong việc giới hạn quyền truy cập vào chúng thông 
    // qua phạm vi truy cập
    // Phương thức getter và setter: là những phương thức được sử dụng để
    // truy cập và thay đổi giá trị của thuộc tính 
    // có phạm vi truy cập là private
    // setter: là phương thức được sử dụng để gán giá trị cho thuộc tính
    public function setHoTen($hoTen) {
        $this->hoTen = $hoTen;
    }
    // getter: là phương thức được sử dụng để lấy giá trị của thuộc tính
    public function getHoTen() {
        return $this->hoTen;
    }

}
// Khởi tạo đối tượng từ lớp SinhVien
// Công thức: $tên_biến = new TênLớp();
// Nếu lớp có phương thức khởi tạo thì phải truyền giá trị vào trong dấu ngoặc đơn
$sv = new SinhVien("Nguyễn Văn A", "SV001", "01/01/2000", 8.5); // Tạo ra một đối tượng có tên là $sv từ lớp SinhVien
// Gán giá trị cho thuộc tính của đối tượng
// Công thức: $tên_biến(tên biến được gán khởi tạo)->tên_thuộc_tính = giá_trị;
// $sv->hoTen = "Nguyễn Văn A"; // Phạm vi truy cập không cho phép
$sv->maSinhVien = "SV001";
$sv->ngaySinh = "01/01/2000";
$sv->diemTrungBinh = 8.5;
// Gọi phương thức của đối tượng
// Công thức: $tên_biến->tên_phương_thức();
// Nếu phương thức có tham số thì truyền giá trị vào trong dấu ngoặc đơn
// Có bao nhiêu tham số thì truyền bấy nhiêu giá trị, cách nhau bằng dấu phẩy
// Nếu phạm vi truy cập không cho phép thì phải sử dụng 
// phương thức getter và setter
$sv->setHoTen("Nguyễn Văn A");
// Nếu phương thức có return thì có thể gán giá trị trả về cho một biến hoặc in ra
$sv->an(); // Kết quả: Tôi đang ăn.
$sv->noi(); // Kết quả: Tôi tên là: Nguyễn Văn A
// Lưu ý: Khi phạm vi truy cập cho phép thì có thể truy cập trực tiếp vào 
// thuộc tính của đối tượng để lấy giá trị hoặc gán giá trị
// Tạo thêm 1 đối tượng nữa
$sv2 = new SinhVien();
// BT lấy điểm LAB 1
// Khai báo lớp Nhân Viên
// Có những thuộc tính: Họ tên, Mã nhân viên, Năm sinh, Lương cơ bản
/// Phạm vi truy cập của tất cả các thuộc tính là private
// Có những phương thức: 
// + Getters và Setters cho tất cả các thuộc tính
// + Tính tuổi của nhân viên
// + Hiển thị thông tin nhân viên: 
/// Họ tên, Mã nhân viên, Năm sinh, Lương cơ bản, Tuổi