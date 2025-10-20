<?php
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
                            名前:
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
        <form class="formWrapper">
            <div>
                <input type="submit" value="書き込む">
                <label for="name">名前</label>
                <input type="text" id="name" name="username">
            </div>
            <div>
                <textarea class="commentTextArea"></textarea>
            </div>
        </form>
    </div>
</body>

</html>