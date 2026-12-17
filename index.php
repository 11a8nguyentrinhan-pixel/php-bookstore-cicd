<?php
$books = [
    [
        "id" => 1,
        "title" => "Lập trình PHP & MySQL cơ bản",
        "author" => "Nguyễn Văn A",
        "price" => 120000,
        "category" => "Lập trình"
    ],
    [
        "id" => 2,
        "title" => "Nhập môn DevOps & CI/CD",
        "author" => "Trần Thị B",
        "price" => 155000,
        "category" => "DevOps"
    ],
    [
        "id" => 3,
        "title" => "Docker thực chiến cho lập trình viên",
        "author" => "Lê Hoàng C",
        "price" => 180000,
        "category" => "DevOps"
    ],
    [
        "id" => 4,
        "title" => "Python Flask từ cơ bản đến nâng cao",
        "author" => "Phạm Minh D",
        "price" => 145000,
        "category" => "Lập trình"
    ]
];

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$filteredBooks = $books;

if ($keyword !== '') {
    $filteredBooks = array_filter($books, function ($book) use ($keyword) {
        $text = $book['title'] . ' ' . $book['author'] . ' ' . $book['category'];
        return function_exists('mb_stripos')
            ? mb_stripos($text, $keyword) !== false
            : stripos($text, $keyword) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Bookstore - CI/CD Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            color: #1e293b;
        }

        .badge {
            display: inline-block;
            background: #2563eb;
            color: #fff;
            font-size: 13px;
            padding: 4px 10px;
            border-radius: 999px;
            vertical-align: middle;
        }

        form {
            margin: 20px 0;
            display: flex;
            gap: 8px;
        }

        input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            padding: 10px 18px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #e2e8f0;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #334155;
        }

        .price {
            color: #dc2626;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Bookstore Online <span class="badge">v1</span></h1>
        <p>Website PHP Bookstore được deploy tự động bằng GitHub Actions CI/CD. V2</p>

        <form method="GET">
            <input type="text" name="q" placeholder="Tìm theo tên sách, tác giả hoặc thể loại..."
                value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Tìm kiếm</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sách</th>
                    <th>Tác giả</th>
                    <th>Thể loại</th>
                    <th>Giá bán</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($filteredBooks)): ?>
                    <tr>
                        <td colspan="5">Không tìm thấy cuốn sách nào phù hợp.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredBooks as $book): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="price"><?= number_format($book['price'], 0, ',', '.') ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="footer">
            Thời gian máy chủ: <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
</body>

</html>