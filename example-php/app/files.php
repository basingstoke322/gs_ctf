<h1>files</h1>

<?php
    echo implode("\n", scandir("files"));
?>

<div>
    <a href="ping.php">ping</a>
    <a href="files.php">files</a>
</div>