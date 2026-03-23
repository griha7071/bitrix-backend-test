<?php

namespace Bonus\Models;

use Bitrix\Main\Entity\FloatField;
use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\DatetimeField;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\UserTable;

class TransferTable extends DataManager
{

    public static function getTableName(): string
    {
        return 'b_transfer_bonus';
    }

    public static function getMap()
    {
        return [
            new IntegerField('ID', [
                'primary' => true,
                'autocomplete' => true,
            ]),
            new IntegerField('USER_SENDER_ID', [
                'required' => true
            ]),
            new Reference(
                'USER_SENDER',
                UserTable::class,
                ['=this.USER_SENDER_ID' => 'ref.ID']
            ),
            new IntegerField('USER_RECIPIENT_ID', [
                'required' => true
            ]),
            new Reference(
                'USER_RECIPIENT',
                UserTable::class,
                ['=this.USER_RECIPIENT_ID' => 'ref.ID']
            ),
            new FloatField('AMOUNT', [
                'required' => true,
                'default' => 0,
            ]),
            new DateTimeField('DATE_CREATE', [
                'default' => function () {
                    return new \Bitrix\Main\Type\DateTime();
                }
            ]),
        ];
    }
}
