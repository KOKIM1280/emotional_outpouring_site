<?php
$conn = mysqli_connect("localhost", "root","root");
mysqli_select_db($conn, "jinwoo");
$result = mysqli_query($conn, "SELECT * FROM contents");
?>

<!DOCTYPE html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>글목록</title>
  <link rel="stylesheet" type="text/css" href="http://localhost/style.css">
  <style>
    /* 전체 레이아웃 */
    body {
      font-family: 'Noto Sans KR', sans-serif;
      margin: 0;
      background: #f8f9fa;
      color: #333;
    }

    header {
      background: #343a40;
      color: white;
      padding: 1rem 2rem;
    }
    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    nav {
      width: 250px;
      min-height: 100vh;
      background: #fff;
      border-right: 1px solid #ddd;
      padding: 1.5rem;
      position: fixed;
      top: 0;
      left: 0;
    }
    nav h2 {
      font-size: 1.2rem;
      margin-bottom: 1rem;
      color: #495057;
    }
    nav ol {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    nav li {
      margin-bottom: .8rem;
    }
    nav a {
      text-decoration: none;
      color: #007bff;
      transition: 0.2s;
    }
    nav a:hover {
      color: #0056b3;
    }
    nav .write-btn {
      display: inline-block;
      margin-top: 1.5rem;
      padding: .5rem 1rem;
      background: #007bff;
      color: #fff;
      text-decoration: none;
      border-radius: .3rem;
      transition: background .2s;
    }
    nav .write-btn:hover {
      background: #0056b3;
    }

    article {
      margin-left: 270px;
      padding: 2rem;
    }
    article h2 {
      margin-top: 0;
      font-size: 1.6rem;
      color: #212529;
    }
    article h3 {
      font-size: 1rem;
      color: #868e96;
      margin-bottom: 1rem;
    }
    article p {
      line-height: 1.6;
    }
  </style>
</head>
<body>
  <header>
    <h1>글목록</h1>
  </header>

  <nav>
    <h2>게시글</h2>
    <ol>
      <?php
      while( $row = mysqli_fetch_assoc($result)){
        echo '<li><a href="http://localhost/index.php?id='.$row['id'].'">'.$row['title'].'</a></li>'."\n";
      }
      ?>
    </ol>
    <a class="write-btn" href="http://localhost/write.php">글쓰기</a>
  </nav>

  <article>
    <?php
    if(empty($_GET['id']) === false ) {
        $sql = 'SELECT * FROM contents WHERE id='.$_GET['id'];
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        echo '<h2>'.$row['title'].'</h2>';
        echo '<h3>by '.$row['author'].'</h3>';
        echo '<p>'.$row['descript'].'</p>';
    }
    ?>
  </article>
</body>
</html>
