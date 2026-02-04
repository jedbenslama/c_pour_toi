<?php 
    ob_start();
?>
<body>
    <h1>
        hola welcome on index.php
    </h1>
    <p>
        la papaya
    </p>
</body>

<?php
    $content=ob_get_clean();
?>

<?php require("template.php");?>