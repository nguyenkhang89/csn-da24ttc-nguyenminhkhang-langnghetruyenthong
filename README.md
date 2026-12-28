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

## 4. Cấu trúc repository

```text
.
├── src/       # Mã nguồn website
├── thesis/    # Tài liệu đồ án
└── README.md  # Tài liệu hướng dẫn và giới thiệu dự án
```

## 5. Hướng dẫn cài đặt và chạy chương trình

Website được chạy trong môi trường máy cục bộ (localhost).

### Yêu cầu

- PHP 8.3 trở lên.
- MySQL 8.x.
- Trình duyệt web hiện đại.

### Các bước thực hiện

**Bước 1.** Tải repository về máy hoặc clone bằng Git:

```bash
git clone https://github.com/nguyenkhang89/csn-da24ttc-nguyenminhkhang-langnghetruyenthong.git
```

**Bước 2.** Khởi động dịch vụ MySQL.

**Bước 3.** Tạo cơ sở dữ liệu có tên `lang_nghe_viet` và nhập tệp SQL đi kèm dự án để tạo các bảng và dữ liệu ban đầu.

**Bước 4.** Kiểm tra cấu hình kết nối cơ sở dữ liệu trong mã nguồn, bảo đảm thông tin máy chủ, tài khoản, mật khẩu và tên cơ sở dữ liệu phù hợp với máy đang sử dụng.

**Bước 5.** Mở Command Prompt/Terminal tại thư mục chứa mã nguồn PHP của website và chạy:

```bash
php -S localhost:8000
```

**Bước 6.** Mở trình duyệt và truy cập:

```text
http://localhost:8000
```

Để sử dụng trang quản trị, truy cập đường dẫn `/admin` sau khi website đã chạy và đăng nhập bằng tài khoản quản trị được cấu hình trong dự án.

## 6. Cơ sở dữ liệu

Website sử dụng cơ sở dữ liệu MySQL có tên `lang_nghe_viet`. Các bảng dữ liệu chính gồm:

- `villages`: lưu thông tin các làng nghề.
- `village_detail_content`: lưu nội dung chi tiết của làng nghề.
- `gop_y`: lưu nội dung góp ý do người dùng gửi.

## 7. Tác giả và thông tin liên hệ

- **Sinh viên thực hiện:** Nguyễn Minh Khang
- **Lớp:** DA24TTC
- **Trường:** Trường Đại học Trà Vinh
- **Giảng viên hướng dẫn:** [Bổ sung họ tên giảng viên hướng dẫn]
- **Email:** [Bổ sung địa chỉ email]
- **Điện thoại:** [Bổ sung số điện thoại]

---

*Tài liệu README được sử dụng để giới thiệu đồ án và hướng dẫn người đọc cài đặt, chạy thử website trên máy cục bộ.*
