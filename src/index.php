<?php
if (!empty($_POST["submitButton"])) {
    echo $_POST["username"];
    echo $_POST["comment"];
}

// dbを接続する
try {
    $pdo = new PDO('mysql:host=mariadb;dbname=php-dev;charset=utf8', "root", "root", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">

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
            <article>
                <div class="wrapper">
                    <div class="nameArea">
                        <span>
                            <?php echo $comment['username']; ?>
                        </span>
                        <p class="username">
                            sincode
                        </p>
                        <time>:2025/4/1</time>
                    </div>
                    <p class="comment">
                        文化祭楽しかったです！
                        手書きコメントです
                    </p>
                </div>
            </article>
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