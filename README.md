# Hệ thống quản lý thư viện trực tuyến (Laravel)

Website quản lý sách, tác giả, thể loại, độc giả và mượn/trả sách — xây dựng bằng **Laravel 13**, Blade, Bootstrap 5.

## Chức năng

| Nhóm | Chức năng |
|---|---|
| Sách | Thêm / sửa / xóa, danh sách có phân trang, tìm theo **tên sách hoặc tác giả**, lọc theo **thể loại**, xem lịch sử mượn, số cuốn còn lại |
| Thể loại | Thêm / sửa / xóa (chặn xóa khi còn sách) |
| Tác giả | Thêm / sửa / xóa (chặn xóa khi còn sách), xem sách của tác giả |
| Độc giả | Thêm / sửa / xóa (chặn xóa khi còn sách chưa trả), tìm kiếm, lịch sử mượn |
| Mượn trả | Lập phiếu mượn nhiều sách, ghi ngày mượn & ngày trả dự kiến, kiểm tra số lượng còn, **trả từng cuốn hoặc trả cả phiếu**, gia hạn, theo dõi sách **quá hạn** |
| Thống kê | Tổng số sách, tổng độc giả, số sách đang được mượn, số phiếu quá hạn, top sách được mượn nhiều nhất |

## Thiết kế cơ sở dữ liệu

| Bảng | Các trường chính | Trường bổ sung |
|---|---|---|
| categories | id, name, description | |
| authors | id, name, email | nationality, biography |
| books | id, title, author_id, category_id, quantity | isbn, publisher, publish_year, description |
| readers | id, full_name, email, phone | card_number, address, date_of_birth |
| borrowings | id, reader_id, borrow_date, due_date, status | note |
| borrowing_details | id, borrowing_id, book_id, quantity, return_date | |

### Quan hệ

```
categories 1 ──── n books               (một-nhiều)
authors    1 ──── n books               (một-nhiều)
readers    1 ──── n borrowings          (một-nhiều)
borrowings 1 ──── n borrowing_details   (một-nhiều)
borrowings n ──── n books               (nhiều-nhiều, qua bảng borrowing_details)
```

| Model | Quan hệ Eloquent |
|---|---|
| `Category` | `books()` → hasMany |
| `Author` | `books()` → hasMany |
| `Book` | `category()`, `author()` → belongsTo · `borrowingDetails()` → hasMany · `borrowings()` → belongsToMany (pivot `borrowing_details`: quantity, return_date) |
| `Reader` | `borrowings()` → hasMany |
| `Borrowing` | `reader()` → belongsTo · `details()` → hasMany · `books()` → belongsToMany |
| `BorrowingDetail` | `borrowing()`, `book()` → belongsTo |

### Quy tắc nghiệp vụ

- `borrowing_details.return_date = NULL` nghĩa là cuốn đó **chưa trả**.
- Số sách đang được mượn = tổng `quantity` của các chi tiết chưa trả; số còn lại = `books.quantity` − số đang mượn.
- `borrowings.status`: `borrowing` (còn sách chưa trả) / `returned` (đã trả hết), tự cập nhật khi trả sách.
- Phiếu **quá hạn**: `status = borrowing` và `due_date < hôm nay` (scope `Borrowing::overdue()`).

## Phân quyền

| Chức năng | Admin | Thủ thư | Độc giả |
|---|:-:|:-:|:-:|
| Thống kê | ✓ | ✓ | |
| Quản lý sách, độc giả, phiếu mượn, trả sách | ✓ | ✓ | |
| Quản lý thể loại, tác giả | ✓ | | |
| Quản lý tài khoản & phân quyền | ✓ | | |
| Tra cứu sách (tìm kiếm, lọc) | ✓ | ✓ | ✓ |
| Xem lịch sử mượn của mình | | | ✓ |

- Bảng `users` có thêm cột `role` (`admin` / `librarian` / `reader`) và `reader_id` (liên kết tài khoản độc giả với hồ sơ độc giả).
- Phân quyền bằng **Gate** (`app/Providers/AppServiceProvider.php`): `admin`, `manage-library`, `reader`; áp dụng cho route bằng middleware `can:...` (`routes/web.php`) và trong giao diện bằng `@can`.
- Độc giả có thể tự **đăng ký** tại `/register` (hệ thống tự tạo hồ sơ độc giả và cấp mã thẻ).

### Tài khoản mẫu (mật khẩu: `password`)

| Vai trò | Email |
|---|---|
| Admin | admin@gmail.com |
| Thủ thư | thuthu@gmail.com |
| Độc giả | an.nguyen@gmail.com |

## Cài đặt & chạy

Yêu cầu: PHP ≥ 8.3 (bật `mbstring`, `fileinfo`, `pdo_sqlite` hoặc `pdo_mysql`), Composer.

```bash
composer install
cp .env.example .env          # nếu chưa có .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Mở http://127.0.0.1:8000

### Dùng MySQL (XAMPP/Laragon) thay cho SQLite

Tạo database `thu_vien` rồi sửa `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thu_vien
DB_USERNAME=root
DB_PASSWORD=
```

Sau đó chạy lại `php artisan migrate:fresh --seed`.
