<?php
include 'config.php';
$sql = "SELECT * FROM conference_topics";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Conference Topics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .topic-card {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            background: #f5f6fa;
        }

        .topic-code {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Conference Topics</h2>

    <div class="row">
        <?php while($row = $result->fetch_assoc()) { ?>
            <div class="col-md-6">
                <div class="topic-card">
                    <div class="topic-code" style="background: <?= $row['color']; ?>">
                        <?= $row['topic_code']; ?>
                    </div>
                    <div>
                        <h5><?= $row['topic_name_en']; ?></h5>
                        <p class="text-muted mb-0"><?= $row['topic_name_th']; ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
