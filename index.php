<?php

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

$categoryMap = [];

foreach ($categories as $category) {
    $categoryMap[$category['id']] = $category['name'];
}

$categoryId = null;

if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
    $categoryId = (int) $_GET['category_id'];
}

$filteredProducts = filterByCategory($products, $categoryId);

$totalInventory = inventoryValue($products);
$inventoryRank = rankInventory($totalInventory);

$checkProduct = findProductBySku($products, 'MN-02');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MiniShop - Bao cao kho</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1,
        h2 {
            color: #0f172a;
        }

        .nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .nav a {
            padding: 10px 16px;
            text-decoration: none;
            color: white;
            background: #2563eb;
            border-radius: 6px;
        }

        .nav a:hover {
            background: #1d4ed8;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .card p {
            margin: 0 0 8px;
            color: #64748b;
        }

        .card strong {
            font-size: 22px;
        }

        .section {
            background: white;
            padding: 22px;
            margin-bottom: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 11px;
            text-align: left;
        }

        th {
            background: #e2e8f0;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .empty {
            padding: 20px;
            text-align: center;
            color: #64748b;
        }

        .check {
            padding: 12px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
        }

        @media (max-width: 800px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- MS_EXPECT inventory_value=41380000 rank=Lon -->

<div class="container">

    <h1>MiniShop - Bao cao kho</h1>

    <div class="nav">
        <a href="index.php">Tat ca</a>
        <a href="index.php?category_id=1">Ban phim</a>
        <a href="index.php?category_id=2">Chuot</a>
        <a href="index.php?category_id=3">Man hinh</a>
    </div>

    <div class="info-grid">
        <div class="card">
            <p>Tong gia tri kho</p>
            <strong><?= $totalInventory ?></strong>
        </div>

        <div class="card">
            <p>Quy mo kho</p>
            <strong><?= h($inventoryRank) ?></strong>
        </div>

        <div class="card">
            <p>So san pham dang hien thi</p>
            <strong><?= count($filteredProducts) ?></strong>
        </div>
    </div>

    <section class="section">
        <h2>Danh sach san pham</h2>

        <?php if (count($filteredProducts) === 0): ?>
            <p class="empty">Khong co san pham phu hop.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th>SKU</th>
                    <th>Ten</th>
                    <th>Danh muc</th>
                    <th>Gia</th>
                    <th>So luong</th>
                    <th>Thanh tien</th>
                    <th>Muc ton</th>
                </tr>
                </thead>

                <tbody>
                    <?php renderProductRows($filteredProducts, $categoryMap); ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section class="section">
        <h2>Bao cao theo danh muc</h2>

        <table>
            <thead>
            <tr>
                <th>Danh muc</th>
                <th>So san pham</th>
                <th>Tong gia tri</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= h($category['name']) ?></td>

                    <td>
                        <?= countByCategory($products, $category['id']) ?>
                    </td>

                    <td>
                        <?= categoryInventoryValue($products, $category['id']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="section">
        <h2>Checkpoint</h2>

        <div class="check">
            MN-02:
            <?= h($checkProduct['name'] ?? 'NOT FOUND') ?>
        </div>
    </section>

</div>

</body>
</html>