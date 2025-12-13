// logout.php
<?php
session_start();
session_unset();
session_destroy();
header("Location: ../patient_login.php?logout=tenant");
exit();
