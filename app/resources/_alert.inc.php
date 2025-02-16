<?php

if(isset($_SESSION['flash'])):
    $status = $_SESSION['flash'];
    if($status['status'] == "success"):
?>

        <div class="alert alert-success"><?=$status['message'];?></div>
<?php
    else:
?>
        <div class="alert alert-danger"><?=$status['message'];?></div>

<?php
    endif;
endif;
?>
