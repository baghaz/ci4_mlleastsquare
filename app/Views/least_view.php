<!DOCTYPE html>
<html>
<head>
    <title>SVC Classification</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .error { color: red; background-color: #ffebee; padding: 10px; border-radius: 4px; }
        .stats { margin: 20px 0; padding: 15px; background-color: #f5f5f5; border-radius: 4px; }
        .probability-value { font-size: 11px; color: #666; }
    </style>
</head>
<body>

<div class="container">
    <h1><i class="fas fa-chart-line"></i> SVC Classification Results</h1>
    
    <div style="margin: 20px 0;">
        <a href="/csv-upload" class="btn" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
            <i class="fas fa-upload"></i> Upload CSV Data
        </a>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="error">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <div class="stats">
        <strong>Total Data:</strong> <?= esc($totalData ?? 0) ?> | 
        <strong>Current Page:</strong> <?= esc($currentPage ?? 1) ?>
    </div>

    <div id="mainContent" class="fade-in">
        <?php if (!empty($data)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Actual Score</th>
                        <th>Thumbs Up</th>
                        <th>Predicted</th>
                        <th>Probability</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                        <tr>
                            <td><?= esc($row['score']) ?></td>
                            <td><?= esc($row['thumbsUpCount']) ?></td>
                            <td><?= esc($row['prediction']) ?></td>
                            <td>
                                <?php if (isset($row['probability'])): ?>
                                    <span class="probability-value">
                                        <?php 
                                            if (is_array($row['probability'])) {
                                                echo implode(', ', array_map(function($k, $v) { return $k . ': ' . round($v, 4); }, array_keys($row['probability']), $row['probability']));
                                            } else {
                                                echo esc($row['probability']);
                                            }
                                        ?>
                                    </span>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?= $pager->links() ?? '' ?>
        <?php else: ?>
            <p>No data available for classification.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>