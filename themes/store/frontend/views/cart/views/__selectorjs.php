<?php
$js = <<<JS
$(".address").click(function () {
    $(".address").removeClass("addressActive");
    $(this).addClass("addressActive");
    $(this).find('input[type=radio]').prop("checked", true);;
});
JS;
$this->registerJs($js);
