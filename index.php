<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Бонусная система");

?>

    <main class="container mt-4">

        <?php
        $APPLICATION->IncludeComponent(
                "bonus:transfer.history",
                "",
                []
        );
        ?>
    </main>

<?php require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php"); ?>