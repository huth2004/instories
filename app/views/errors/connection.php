<h1 style="text-align:center">Đã xảy ra lỗi khi kết nối <?=$type ?? "" ?></h1>
<?php
if (!empty($message)) :
?>
<h4 style="text-align:center"><?= $message ?></h4>
<?php endif; ?>