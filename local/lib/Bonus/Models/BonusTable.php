<?php

namespace Bonus\Models;

use Bitrix\Main\Entity\FloatField;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\UserTable;

class BonusTable extends DataManager
{

    public static function getTableName(): string
    {
        return 'b_bonus';
    }

    public static function getMap(): array
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new IntegerField('USER_ID', [
                'required' => true,
            ]),
            new Reference(
                'USER',
                UserTable::class,
                ['=this.USER_ID' => 'ref.ID']
            ),
            new FloatField('BALANCE', [
                'default' => 0,
            ]),
        ];
    }
}
