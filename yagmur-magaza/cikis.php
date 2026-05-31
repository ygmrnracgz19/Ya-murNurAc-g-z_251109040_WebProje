<?php

session_start();

// Hocam burada kullanıcının oturumunu kapattım

session_destroy();

header("Location:giris.php");

?>