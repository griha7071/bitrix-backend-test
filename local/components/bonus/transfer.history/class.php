<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Application;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Loader;
use Bitrix\Main\UI\PageNavigation;
use Bonus\Models\BonusTable;
use Bonus\Models\TransferTable;
use Bonus\Services\TransferService;
use Bitrix\Main\Engine\ActionFilter;

class BonusTransferComponent extends \CBitrixComponent implements Controllerable
{
    public function executeComponent()
    {
        global $USER;
        if (!$USER->IsAuthorized()) return;

        //конечно не правильно писать тут метод создания таблиц,
        // но чтобы вам было удобнее сразу же запустить с коробки, не вызывая другой файл/скрипт
        if (!$this->installDb()) return;

        $this->arResult['CURRENT_BALANCE'] = $this->getBalance();
        $this->arResult['HISTORY'] = $this->getHistory($GLOBALS['USER']->GetID());

        $this->includeComponentTemplate();

    }

    public function configureActions()
    {
        return [
            'makeTransfer' => [
                'prefilters' => [new ActionFilter\Csrf(), new ActionFilter\Authentication()]
            ],
            'addBonus' => [
                'prefilters' => [new ActionFilter\Csrf(), new ActionFilter\Authentication()]
            ],
        ];
    }

    public function makeTransferAction($email, $amount): array
    {
        global $USER;
        $result = TransferService::makeTransfer((int)$USER->GetID(), (string)$email, (float)$amount);

        if (!$result->isSuccess()) {
            return ['status' => 'error', 'errors' => implode('<br>', $result->getErrorMessages())];
        }

        return ['success' => true, 'newBalance' => $this->getBalance()];
    }

    public function addBonusAction() : array
    {
        global $USER;
        $res = TransferService::addBonus((int)$USER->GetID(), 100.0);

        if (!$res->isSuccess()) {
            return ['status' => 'error', 'errors' => implode('<br>', $res->getErrorMessages())];
        }

        return [
            'success' => $res,
            'newBalance' => $this->getBalance()
        ];
    }

    private function getBalance() : float
    {
        global $USER;

        $balanceUser = BonusTable::query()
            ->setSelect(['ID', 'BALANCE'])
            ->setFilter(['=USER_ID' => $USER->GetID()])
            ->setLimit(1)
            ->fetchObject();

        return $balanceUser ? (float)$balanceUser->getBalance() : 0;
    }

    private function getHistory($userId)
    {
        $nav = new \Bitrix\Main\UI\PageNavigation("nav-bonus");
        $nav->allowAllRecords(false)
            ->setPageSize(10)
            ->initFromUri();

        $query = TransferTable::query()
            ->setSelect([
                'ID',
                'AMOUNT',
                'DATE_CREATE',
                'SENDER_EMAIL' => 'USER_SENDER.EMAIL',
                'RECIPIENT_EMAIL' => 'USER_RECIPIENT.EMAIL'
            ])
            ->setFilter([
                'LOGIC' => 'OR',
                ['=USER_SENDER_ID' => $userId],
                ['=USER_RECIPIENT_ID' => $userId],
            ])
            ->setOrder(['DATE_CREATE' => 'DESC'])
            ->setOffset($nav->getOffset())
            ->setLimit($nav->getLimit())
            ->countTotal(true);

        $result = $query->exec();

        $nav->setRecordCount($result->getCount());
        $this->arResult['NAV'] = $nav;

        return $result->fetchAll();
    }

    private function installDb()
    {

        $connection = \Bitrix\Main\Application::getConnection();

        try {

            if (!$connection->isTableExists(BonusTable::getTableName())) {
                BonusTable::getEntity()->createDbTable();
            }

            if (!$connection->isTableExists(TransferTable::getTableName())) {
                TransferTable::getEntity()->createDbTable();
            }

            return true;

        } catch (\Exception $e) {
            return false;
        }
    }
}