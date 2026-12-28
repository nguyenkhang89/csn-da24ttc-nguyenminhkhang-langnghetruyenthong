# Website giới thiệu làng nghề truyền thống Việt Nam

## 1. Giới thiệu

Đồ án Cơ sở ngành với đề tài **Xây dựng website giới thiệu làng nghề truyền thống Việt Nam**.

Website được xây dựng nhằm giới thiệu thông tin về các làng nghề truyền thống Việt Nam, giúp người dùng tìm hiểu về lịch sử hình thành, sản phẩm tiêu biểu và quy trình sản xuất của từng làng nghề.

## 2. Chức năng chính

### Dành cho người dùng
- Xem thông tin giới thiệu về website.
- Xem danh sách các làng nghề truyền thống.
- Tìm kiếm làng nghề theo từ khóa.
- Lọc danh sách làng nghề theo khu vực/miền.
- Xem nội dung chi tiết của từng làng nghề.
- Gửi góp ý thông qua biểu mẫu liên hệ.

### Dành cho quản trị viên
- Đăng nhập trang quản trị.
- Thêm làng nghề mới.
- Chỉnh sửa thông tin làng nghề.
- Xóa làng nghề.
- Xem và quản lý nội dung góp ý do người dùng gửi.

## 3. Công nghệ sử dụng

- **HTML**: xây dựng cấu trúc các trang web.
- **CSS**: thiết kế giao diện và trình bày nội dung.
- **JavaScript**: hỗ trợ một số tương tác trên giao diện.
- **PHP**: xử lý dữ liệu và các chức năng phía máy chủ.
- **MySQL**: lưu trữ dữ liệu của website.

## 4. Yêu cầu trước khi chạy

Máy tính cần có:
1. PHP 8 trở lên và bật extension `pdo_mysql`.
2. MySQL Server đang hoạt động.
3. Công cụ nhập dữ liệu SQL, chẳng hạn MySQL Workbench.

Không bắt buộc cài XAMPP hoặc Laragon nếu máy đã có PHP và MySQL riêng.

## 5. Hướng dẫn cài đặt và chạy website

### Bước 1. Giải nén mã nguồn

Giải nén dự án vào một thư mục trên máy tính. Mở CMD/Terminal tại thư mục gốc của dự án, nơi có các file `index.php`, `config.php` và `database.sql`.

### Bước 2. Khởi động MySQL

Mở dịch vụ MySQL trên máy tính và bảo đảm dịch vụ đang chạy.

### Bước 3. Nhập cơ sở dữ liệu

Thực hiện bằng MySQL Workbench:

1. Mở MySQL Workbench và kết nối đến máy chủ MySQL trên máy tính.
2. Chọn **Server → Data Import**.
3. Chọn **Import from Self-Contained File**.
4. Chọn file `database.sql` trong thư mục gốc của dự án.
5. Nhấn **Start Import** và chờ nhập dữ liệu hoàn tất.

File SQL sẽ tạo cơ sở dữ liệu `lang_nghe_viet`, các bảng cần thiết và dữ liệu làng nghề mẫu.

**Lưu ý:** File SQL có lệnh xóa và tạo lại bảng `villages` và `village_detail_content`. Nếu đã có dữ liệu cũ trong các bảng này, hãy sao lưu trước khi nhập lại.

### Bước 4. Kiểm tra kết nối MySQL

Mở file `config.php` ở thư mục gốc và kiểm tra thông tin kết nối hiện được khai báo:

- Máy chủ: `127.0.0.1`
- Tên cơ sở dữ liệu: `lang_nghe_viet`
- Tài khoản MySQL: `root`
- Mật khẩu MySQL: `khang`

Nếu tài khoản hoặc mật khẩu MySQL trên máy đang sử dụng khác với thông tin trên, hãy sửa `DB_USER` và `DB_PASS` trong `config.php` cho phù hợp.

### Bước 5. Khởi chạy website

Trong CMD/Terminal, tại thư mục gốc dự án, chạy lệnh:

```bash
php -S localhost:8000
```

Giữ cửa sổ CMD/Terminal mở trong khi sử dụng website.

### Bước 6. Truy cập website

Mở trình duyệt và truy cập:

- Website: http://localhost:8000
- Trang quản trị: http://localhost:8000/admin

## 6. Tài khoản đăng nhập quản trị

Tài khoản được khai báo trong file `admin/index.php`:

| Thông tin | Giá trị |
|---|---|
| Tên đăng nhập | `admin` |
| Mật khẩu | `admin123` |
| Đường dẫn đăng nhập | http://localhost:8000/admin |

Sau khi đăng nhập, người quản trị có thể thêm, chỉnh sửa, xóa thông tin làng nghề và xem các góp ý từ người dùng.

## 7. Các bảng dữ liệu chính

- `villages`: lưu thông tin cơ bản của các làng nghề.
- `village_detail_content`: lưu nội dung chi tiết của các làng nghề được quản lý bằng trang quản trị.
- `gop_y`: lưu góp ý từ người dùng.

## 8. Thông tin sinh viên thực hiện

- **Sinh viên:** Nguyễn Minh Khang
- **MSSV:** 110124089
- **Email** nguyenminhkhangphucuong@gmail.com
- **SDT** 0923688031
- **Lớp:** DA24TTC
- **Trường:** Trường Đại học Trà Vinh
- **Giảng viên hướng dẫn:** Trầm Hoàng Nam
