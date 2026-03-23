<?php

use Bitrix\Main\Loader;

Loader::registerAutoLoadClasses(null, [
    'Bonus\Models\BonusTable' => '/local/lib/Bonus/Models/BonusTable.php',
    'Bonus\Models\TransferTable' => '/local/lib/Bonus/Models/TransferTable.php',
    'Bonus\Services\TransferService' => '/local/lib/Bonus/Services/TransferService.php',
]);