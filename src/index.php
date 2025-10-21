<?php
$comment_array = array();
$pdo = null;
$stmt = null;

// === データベース接続 ===
try {
    $pdo = new PDO(
        'mysql:host=mariadb;dbname=bbs-yt;charset=utf8',
        "root",
        "root",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage());
}

// === formのとき ===
if (!empty($_POST["submitButton"])) {
    $postDate = date("Y-m-d H:i:s");

    $stmt = $pdo->prepare("INSERT INTO `bbs-table` (`username`, `comment`, `postDate`) VALUES (:username, :comment, :postDate)");
    $stmt->bindValue(':username', $_POST["username"], PDO::PARAM_STR);
    $stmt->bindValue(':comment', $_POST["comment"], PDO::PARAM_STR);
    $stmt->bindValue(':postDate', $postDate, PDO::PARAM_STR);
    $stmt->execute();
}

// === コメント取得 ===
$sql = "SELECT `id`, `username`, `comment`, `postDate` FROM `bbs-table`";
$comment_array = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP掲示板</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1 class="title">PHP掲示板　文化祭の感想　思いなどを共有しましょう！</h1>
    <hr>

    <div class="boardWrapper">
        <section>
            <?php foreach ($comment_array as $comment): ?>
                <article>
                    <div class="wrapper">
                        <div class="nameArea">
                            <p class="username"><?php echo htmlspecialchars($comment['username']); ?></p>
                            <time><?php echo htmlspecialchars($comment['postDate']); ?></time>
                        </div>
                        <p class="comment">
                            <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
                        </p>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <form class="formWrapper" method="POST">
            <div>
                <input type="submit" value="書き込む" name="submitButton">
                <label for="name">名前</label>
                <input type="text" id="name" name="username">
            </div>
            <div>
                <textarea class="commentTextArea" name="comment"></textarea>
            </div>
        </form>
    </div>
</body>
</html>
