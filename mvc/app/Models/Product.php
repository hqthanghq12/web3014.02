<?php
include 'Model.php';
class Product extends Model{
    // Thuộc tính tên bảng
    protected $table = 'products';
    // Thực hiện công việc
    // Phương thức lấy tất cả bản ghi
    public function getAllProduct(){
        $sql = "SELECT * FROM  {$this->table}";
        $this->setSql($sql);
        return $this->all();
    }
    // Lấy ra theo id 
}
?>