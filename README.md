# Student Management MVC — Hệ thống Quản lý Sinh viên (PHP Thuần)

Dự án xây dựng theo mô hình **MVC thuần PHP** kết hợp **PDO MySQL/MariaDB** và **Bootstrap 5**.

## Các tính năng đã phát triển & mở rộng

### 1. Chức năng cốt lõi & Bổ sung CRUD MVC
- **Xác thực & Phân quyền (`AuthController`, `UserModel`):** Đăng nhập, đăng xuất, phân quyền `admin` (toàn quyền) và `user` (chỉ xem), tự **Đổi mật khẩu cá nhân** (`?action=change-password`).
- **Quản lý Sinh viên (`StudentController`, `StudentModel`):** Thêm, xem chi tiết, sửa, xóa sinh viên; upload & quản lý **Ảnh đại diện (Avatar)** (`public/uploads/avatars/`); hiển thị bảng điểm cá nhân và điểm trung bình (GPA) trong trang chi tiết.
- **Quản lý Lớp học (`ClassController`, `ClassModel`):** CRUD lớp học, đếm sĩ số từng lớp, chặn xóa khi lớp vẫn còn sinh viên.
- **Quản lý Chuyên ngành (`MajorController`, `MajorModel`):** CRUD chuyên ngành, thống kê số lớp & sinh viên, chặn xóa khi chuyên ngành vẫn còn lớp trực thuộc.
- **Quản lý Môn học (`SubjectController`, `SubjectModel`):** CRUD môn học (mã môn, tên môn, số tín chỉ), chặn xóa khi môn học đã có bản ghi điểm.
- **Quản lý Bảng điểm (`GradeController`, `GradeModel`):** Nhập điểm quá trình (40%) và cuối kỳ (60%), tự động tính điểm tổng kết và xếp loại (Giỏi/Khá/Trung bình/Yếu/Kém), lọc theo lớp/môn học/từ khóa, phân trang và xuất CSV.
- **Quản lý Tài khoản (`UserController`, `UserModel`):** Chỉ `admin` truy cập được; thêm/sửa/xóa tài khoản, mã hóa mật khẩu bằng `password_hash()`, chặn tự xóa và chặn tự hạ quyền tài khoản đang đăng nhập.

### 2. Nâng cấp trải nghiệm & Tiện ích
- **Trang Tổng quan Dashboard (`DashboardController`):** Thống kê tổng số sinh viên, lớp, chuyên ngành, môn học, tài khoản; biểu đồ tỷ lệ sinh viên theo ngành và Top sinh viên có GPA cao nhất.
- **Tìm kiếm nâng cao & Phân trang:** Tìm sinh viên theo MSSV, họ tên, email, số điện thoại; lọc kết hợp theo Lớp và Chuyên ngành; chọn số dòng hiển thị mỗi trang.
- **Xuất dữ liệu ra Excel (`.csv` UTF-8 BOM):** Hỗ trợ xuất danh sách sinh viên và bảng điểm theo đúng bộ lọc hiện tại, mở trực tiếp bằng Excel không lỗi tiếng Việt.
- **Cải thiện giao diện & Flash Messages:** Sửa lỗi rớt dòng cột nút **Thao tác** (`Xem / Sửa / Xóa`) và bổ sung thông báo phản hồi cho mọi thao tác thêm/sửa/xóa.

## Hướng dẫn cài đặt & Chạy thử (XAMPP)

1. Đặt thư mục dự án trong `htdocs` (ví dụ: `D:\xampp\htdocs\ChuyenCan4\student-management-mvc`).
2. Khởi động **Apache** và **MySQL** trên XAMPP Control Panel.
3. Mở **phpMyAdmin** (`http://localhost/phpmyadmin`):
   - Cài mới hoàn toàn: Import file `database/database.sql`.
   - Nâng cấp từ CSDL cũ (giữ dữ liệu hiện có): Chạy file `database/upgrade.sql` (hệ thống cũng hỗ trợ tự động kiểm tra và bổ sung cột/bảng mới khi kết nối).
4. Truy cập trình duyệt: `http://localhost/<duong-dan-toi-du-an>/public/`
5. Tài khoản mẫu (mật khẩu mặc định `123456`):
   - Quản trị viên: `admin` / `123456`
   - Người dùng thường: `user1` / `123456`

## Cấu trúc thư mục

```text
student-management-mvc/
├── config/
│   └── DataBase.php
├── database/
│   ├── database.sql
│   └── upgrade.sql
├── routes/
│   └── Router.php
├── app/
│   ├── models/
│   │   ├── ClassModel.php
│   │   ├── GradeModel.php
│   │   ├── MajorModel.php
│   │   ├── StudentModel.php
│   │   ├── SubjectModel.php
│   │   └── UserModel.php
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── ClassController.php
│   │   ├── DashboardController.php
│   │   ├── GradeController.php
│   │   ├── MajorController.php
│   │   ├── StudentController.php
│   │   ├── SubjectController.php
│   │   └── UserController.php
│   └── views/
│       ├── auth/
│       ├── classes/
│       ├── dashboard/
│       ├── grades/
│       ├── layouts/
│       ├── majors/
│       ├── students/
│       ├── subjects/
│       └── users/
├── public/
│   ├── css/style.css
│   ├── uploads/avatars/
│   └── index.php
└── README.md
```

---

## Tuyên bố bản quyền gốc

- *Mã nguồn nền ban đầu do tác giả ThS. Phạm Thị Trúc Mai biên soạn dùng cho giáo trình Phát triển ứng dụng web mã nguồn mở.*
- *Các chức năng bổ sung và chỉnh sửa giao diện được phát triển thêm theo yêu cầu bài tập thực hành MVC thuần PHP.*
