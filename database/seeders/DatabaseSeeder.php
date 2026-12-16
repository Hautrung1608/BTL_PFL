<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Reader;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Dữ liệu mẫu cho hệ thống quản lý thư viện.
     */
    public function run(): void
    {
        $categories = collect([
            'Văn học Việt Nam' => 'Tiểu thuyết, truyện ngắn của các tác giả Việt Nam',
            'Văn học nước ngoài' => 'Tác phẩm văn học dịch',
            'Công nghệ thông tin' => 'Lập trình, cơ sở dữ liệu, mạng máy tính',
            'Kinh tế' => 'Quản trị, tài chính, kinh doanh',
            'Kỹ năng sống' => 'Phát triển bản thân',
            'Thiếu nhi' => 'Sách dành cho trẻ em',
        ])->map(fn ($desc, $name) => Category::create(['name' => $name, 'description' => $desc]));

        $authors = collect([
            ['Nguyễn Nhật Ánh', 'nhatanh@gmail.com', 'Việt Nam'],
            ['Tô Hoài', 'tohoai@gmail.com', 'Việt Nam'],
            ['Nam Cao', 'namcao@gmail.com', 'Việt Nam'],
            ['Vũ Trọng Phụng', 'vutrongphung@gmail.com', 'Việt Nam'],
            ['Paulo Coelho', 'paulo.coelho@gmail.com', 'Brazil'],
            ['Haruki Murakami', 'murakami@gmail.com', 'Nhật Bản'],
            ['Robert C. Martin', 'unclebob@gmail.com', 'Mỹ'],
            ['Andrew Hunt', 'andrew.hunt@gmail.com', 'Mỹ'],
            ['Dale Carnegie', 'dale.carnegie@gmail.com', 'Mỹ'],
            ['Antoine de Saint-Exupéry', 'saint-exupery@gmail.com', 'Pháp'],
            ['Adam Khoo', 'adam.khoo@gmail.com', 'Singapore'],
        ])->mapWithKeys(fn ($a) => [$a[0] => Author::create(['name' => $a[0], 'email' => $a[1], 'nationality' => $a[2]])]);

        // [tên sách, thể loại, tác giả, NXB, năm, số lượng]
        $books = [
            ['Mắt biếc', 'Văn học Việt Nam', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 1990, 5],
            ['Cho tôi xin một vé đi tuổi thơ', 'Văn học Việt Nam', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 2008, 4],
            ['Tôi thấy hoa vàng trên cỏ xanh', 'Văn học Việt Nam', 'Nguyễn Nhật Ánh', 'NXB Trẻ', 2010, 6],
            ['Dế Mèn phiêu lưu ký', 'Thiếu nhi', 'Tô Hoài', 'NXB Kim Đồng', 1941, 8],
            ['Chí Phèo', 'Văn học Việt Nam', 'Nam Cao', 'NXB Văn học', 1941, 3],
            ['Số đỏ', 'Văn học Việt Nam', 'Vũ Trọng Phụng', 'NXB Văn học', 1936, 3],
            ['Nhà giả kim', 'Văn học nước ngoài', 'Paulo Coelho', 'NXB Hội Nhà văn', 1988, 7],
            ['Rừng Na Uy', 'Văn học nước ngoài', 'Haruki Murakami', 'NXB Hội Nhà văn', 1987, 4],
            ['Kafka bên bờ biển', 'Văn học nước ngoài', 'Haruki Murakami', 'NXB Hội Nhà văn', 2002, 2],
            ['Clean Code', 'Công nghệ thông tin', 'Robert C. Martin', 'Prentice Hall', 2008, 5],
            ['Clean Architecture', 'Công nghệ thông tin', 'Robert C. Martin', 'Prentice Hall', 2017, 3],
            ['The Pragmatic Programmer', 'Công nghệ thông tin', 'Andrew Hunt', 'Addison-Wesley', 1999, 4],
            ['Đắc nhân tâm', 'Kỹ năng sống', 'Dale Carnegie', 'NXB Tổng hợp TP.HCM', 1936, 10],
            ['Hoàng tử bé', 'Thiếu nhi', 'Antoine de Saint-Exupéry', 'NXB Kim Đồng', 1943, 6],
            ['Tôi tài giỏi, bạn cũng thế', 'Kỹ năng sống', 'Adam Khoo', 'NXB Phụ nữ', 1998, 5],
            ['Làm giàu từ chứng khoán', 'Kinh tế', 'Adam Khoo', 'NXB Lao động', 2005, 2],
        ];

        $bookModels = [];
        foreach ($books as $i => [$title, $cat, $author, $publisher, $year, $qty]) {
            $bookModels[] = Book::create([
                'title' => $title,
                'author_id' => $authors[$author]->id,
                'category_id' => $categories[$cat]->id,
                'quantity' => $qty,
                'isbn' => '978604'.str_pad((string) ($i + 1), 7, '0', STR_PAD_LEFT),
                'publisher' => $publisher,
                'publish_year' => $year,
            ]);
        }

        $readerData = [
            ['Nguyễn Văn An', 'an.nguyen@gmail.com', '0901234567', 'Hà Nội'],
            ['Trần Thị Bình', 'binh.tran@gmail.com', '0912345678', 'Hải Phòng'],
            ['Lê Hoàng Cường', 'cuong.le@gmail.com', '0923456789', 'Đà Nẵng'],
            ['Phạm Thu Dung', 'dung.pham@gmail.com', '0934567890', 'TP. Hồ Chí Minh'],
            ['Hoàng Minh Đức', 'duc.hoang@gmail.com', '0945678901', 'Cần Thơ'],
            ['Vũ Ngọc Hà', 'ha.vu@gmail.com', '0956789012', 'Huế'],
            ['Đỗ Quang Huy', 'huy.do@gmail.com', '0967890123', 'Nam Định'],
            ['Bùi Thanh Lan', 'lan.bui@gmail.com', '0978901234', 'Hà Nội'],
        ];
        $readers = [];
        foreach ($readerData as $i => [$name, $email, $phone, $address]) {
            $readers[] = Reader::create([
                'full_name' => $name, 'email' => $email, 'phone' => $phone,
                'card_number' => 'DG'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'address' => $address,
                'date_of_birth' => now()->subYears(18 + $i * 3)->subDays($i * 37)->toDateString(),
            ]);
        }

        // [độc giả, [chỉ số sách => [số lượng, trả sau bao nhiêu ngày | null]], mượn cách đây (ngày), số ngày hạn]
        $borrowings = [
            [0, [0 => [1, 10], 6 => [1, 10]], 60, 14],
            [1, [6 => [1, 20], 12 => [1, 20]], 50, 14],   // trả trễ
            [2, [9 => [1, 15], 11 => [1, 15]], 40, 21],
            [3, [12 => [2, 12]], 35, 14],
            [4, [6 => [1, null], 3 => [1, null]], 30, 14], // quá hạn
            [5, [0 => [1, 10], 2 => [1, null]], 25, 14],   // trả 1 phần, quá hạn
            [6, [9 => [1, null]], 20, 14],                 // quá hạn
            [7, [12 => [1, null], 13 => [1, null]], 10, 14],
            [0, [6 => [1, null], 9 => [1, null]], 5, 14],
            [2, [2 => [1, null], 12 => [1, null]], 3, 14],
            [1, [7 => [1, null]], 2, 7],
            [3, [13 => [1, 7], 0 => [1, 7]], 15, 14],
        ];
        foreach ($borrowings as [$r, $items, $ago, $days]) {
            $borrowDate = today()->subDays($ago);
            $borrowing = Borrowing::create([
                'reader_id' => $readers[$r]->id,
                'borrow_date' => $borrowDate,
                'due_date' => $borrowDate->copy()->addDays($days),
            ]);
            foreach ($items as $bookIndex => [$qty, $returnAfter]) {
                $borrowing->details()->create([
                    'book_id' => $bookModels[$bookIndex]->id,
                    'quantity' => $qty,
                    'return_date' => $returnAfter ? $borrowDate->copy()->addDays($returnAfter) : null,
                ]);
            }
            $borrowing->refreshStatus();
        }

        // Tài khoản mẫu cho 3 vai trò (mật khẩu: password)
        User::create(['name' => 'Quản trị viên', 'email' => 'admin@gmail.com', 'password' => 'admin123', 'role' => User::ROLE_ADMIN]);
        User::create(['name' => 'Thủ thư Mai', 'email' => 'thuthu@gmail.com', 'password' => 'thuthu123', 'role' => User::ROLE_LIBRARIAN]);
        User::create([
            'name' => $readers[0]->full_name, 'email' => $readers[0]->email, 'password' => '123456a@',
            'role' => User::ROLE_READER, 'reader_id' => $readers[0]->id,
        ]);
    }
}
