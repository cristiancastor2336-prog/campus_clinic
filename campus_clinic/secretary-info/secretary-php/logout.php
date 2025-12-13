// logout.php
<?php
session_start();
session_unset();
session_destroy();
header("Location: ../secretary_login.php?logout=tenant");
exit();
