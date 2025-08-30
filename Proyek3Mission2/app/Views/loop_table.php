<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        .tables-container { display: flex; gap: 20px; flex-wrap: wrap; }
        .table-wrapper { flex: 1; min-width: 300px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #4CAF50; color: white; }
        .highlight { background-color: #ffeb3b; }
    </style>
</head>
<body>
    <h1><?= $title ?></h1>
    
    <div class="tables-container">
        <div class="table-wrapper">
            <h2>Tabel Perkalian 10x10</h2>
            <table>
                <tr>
                    <th>×</th>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <th><?= $i ?></th>
                    <?php endfor; ?>
                </tr>
                <?php foreach ($multiplication as $row => $cols): ?>
                <tr>
                    <th><?= $row ?></th>
                    <?php foreach ($cols as $col => $value): ?>
                        <td class="<?= ($value % 10 == 0) ? 'highlight' : '' ?>">
                            <?= $value ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
        
        <div class="table-wrapper">
            <h2>Deret Fibonacci</h2>
            <table>
                <tr>
                    <th>Index</th>
                    <th>Nilai</th>
                </tr>
                <?php foreach ($fibonacci as $index => $value): ?>
                <tr>
                    <td><?= $index ?></td>
                    <td><?= $value ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>