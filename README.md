# H.A.I Learning

Website hailearning.edu.vn và trang quản trị (CMS), viết bằng PHP Kohana 3.3.

## Chạy thử trên máy (Docker)

Cần cài Docker Desktop. Mở terminal ở thư mục chứa `compose.yaml`:

```bash
docker compose up -d --build
```

Lần đầu mất vài phút, dữ liệu mẫu được nạp tự động. Tạo tài khoản quản trị (lệnh sẽ hỏi mật khẩu, từ 8 ký tự):

```bash
docker compose exec php php index.php --task=admin:create --username=admin --email=ban@example.com
```

- Website: http://localhost:2612
- Quản trị: http://localhost:2612/admin/auth/login

### Quên mật khẩu quản trị

1. Mở Docker Desktop, chờ báo đang chạy.
2. Mở terminal ở thư mục chứa `compose.yaml`. Trên Windows: mở thư mục đó trong File Explorer, gõ `powershell` vào thanh địa chỉ rồi Enter.
3. Bật website nếu chưa chạy:

   ```bash
   docker compose up -d
   ```

4. Chạy lệnh đặt lại, thay `admin` bằng tên đăng nhập của bạn (không cần `--email`):

   ```bash
   docker compose exec php php index.php --task=admin:create --username=admin
   ```

5. Khi hiện `Mật khẩu (8-72 ký tự, không hiện khi gõ):`, gõ mật khẩu mới rồi Enter. Màn hình không hiện gì trong lúc gõ là bình thường.
6. Thấy `Đã đặt lại mật khẩu cho "admin".` là xong. Đăng nhập lại tại http://localhost:2612/admin/auth/login

Lệnh này giữ nguyên quyền của tài khoản, mở lại nếu tài khoản đang bị khoá (kể cả khoá 15 phút do nhập sai quá 5 lần) và đăng xuất tài khoản đó khỏi mọi thiết bị.

Trên hosting có SSH (không dùng Docker), vào thư mục `sourcecode/` rồi chạy:

```bash
php index.php --task=admin:create --username=admin
```

Nếu lệnh báo `Cần --email= hợp lệ` nghĩa là chưa có tài khoản tên đó, hãy kiểm tra lại tên đăng nhập. Không nhớ tên thì xem danh sách:

```bash
docker compose exec db sh -c 'MYSQL_PWD=$MYSQL_PASSWORD mysql -u$MYSQL_USER $MYSQL_DATABASE -e "SELECT username, email FROM users"'
```

## Đưa lên hosting

Cần **PHP 8.4** (từ bản 8.4.29, có mysqli, mbstring, dom, fileinfo) và MySQL 8.4. Không dùng PHP 8.1 trở xuống vì đã ngừng vá bảo mật.

1. Trỏ thư mục web (document root) vào `sourcecode/`. Hosting Apache dùng sẵn `.htaccess`; máy chủ nginx xem `docker/nginx/default.conf`.
2. Tạo CSDL rồi nạp `db/1-schema.sql`, sau đó `db/2-seed.sql`.
3. Chép `.env.example` thành `.env`, đặt **cạnh** thư mục `sourcecode/` (không đặt bên trong) và điền thông tin thật.
4. Cho phép ghi vào `sourcecode/uploads`, `sourcecode/application/cache`, `sourcecode/application/logs`.
5. Chạy lệnh `php index.php --task=admin:create ...` trong `sourcecode/` để tạo tài khoản quản trị.

## Giữ an toàn

- Mỗi tháng cập nhật bản vá một lần: `docker compose build --pull`, `docker compose pull --ignore-buildable`, rồi `docker compose up -d`. Trên hosting thì chọn bản PHP 8.4 mới nhất.
- Đặt mật khẩu CSDL và `APP_COOKIE_SALT` riêng cho máy chủ thật, bật HTTPS.
- Không đưa `.env` lên GitHub. Sao lưu CSDL và `sourcecode/uploads` thường xuyên.

## Trang quản trị

| Mục | Dùng để |
| --- | --- |
| Nội dung trang | Sửa chữ, ảnh, menu, chân trang, SEO của từng trang |
| Chương trình học | Thêm/sửa chương trình, học phí, lộ trình, câu hỏi |
| Tin tức, Thẻ bài viết | Soạn, hẹn ngày đăng, ẩn/hiện bài viết |
| Liên hệ & đặt lịch | Xem khách gửi form, đánh dấu đã xử lý |
| Bình luận | Duyệt bình luận trước khi hiện trên website |
| Tài khoản quản trị | Tạo tài khoản, phân quyền từng mục |
| Nhật ký thay đổi | Xem ai đã sửa gì (chỉ tài khoản toàn quyền) |

## Cấu trúc

```
db/                         Cấu trúc và dữ liệu ban đầu
docker/, compose.yaml       Môi trường chạy thử
sourcecode/
  assets/, cms/, uploads/   CSS, JS, font và hình ảnh của website
  media/themes/admin/       Giao diện quản trị
  application/
    bootstrap.php           Đường dẫn (route)
    config/content.php      Khai báo các ô nhập trong quản trị
    classes/Controller/Home   Trang website, API form
    classes/Controller/Admin  Trang quản trị
    classes/Model/Service     Đọc/ghi dữ liệu
    views/home, views/admin   Giao diện HTML
```

Thêm một ô nội dung mới: khai báo trong `config/content.php`, rồi in ra trong `views/home/...`. Form quản trị tự có ô đó.

Lỗi hệ thống được ghi trong `sourcecode/application/logs`.
