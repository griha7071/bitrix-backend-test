<?
namespace Bonus\Services;

use Bitrix\Main\Application;
use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\UserTable;
use Bonus\Models\BonusTable;
use Bonus\Models\TransferTable;

class TransferService
{
    public static function makeTransfer(int $senderId, string $recipientEmail, float $amount): Result
    {
        $result = new Result();
        $amount = round($amount, 2);

        if ($amount <= 0) {
            return $result->addError(new Error('Сумма должна быть положительной'));
        }

        $recipientUser = UserTable::query()
            ->setSelect(['ID', 'EMAIL'])
            ->setFilter(['=EMAIL' => $recipientEmail])
            ->setLimit(1)
            ->fetchObject();

        if (!$recipientUser) {
            return $result->addError(new Error('Пользователь с таким Email не найден'));
        }

        $recipientId = $recipientUser->getId();

        if ($recipientId === $senderId) {
            return $result->addError(new Error('Нельзя переводить баллы самому себе'));
        }

        $connection = Application::getConnection();
        $connection->startTransaction();

        try {
            // отправитель
            $senderAccount = BonusTable::query()
                ->setSelect(['ID', 'BALANCE'])
                ->setFilter(['=USER_ID' => $senderId])
                ->setLimit(1)
                ->fetchObject();

            if (!$senderAccount || (float)$senderAccount->getBalance() < $amount) {
                throw new \Exception('Недостаточно баллов на балансе');
            }

            $currentBalance = (float) $senderAccount->getBalance();
            $senderAccount->setBalance(round($currentBalance - $amount, 2));
            $saveSender  = $senderAccount->save();

            if (!$saveSender->isSuccess()) {
                throw new \Exception('Ошибка обновления баланса отправителя');
            }

            // получатель
            $recipientAccount = BonusTable::query()
                ->setSelect(['ID', 'BALANCE'])
                ->setFilter(['=USER_ID' => $recipientId])
                ->setLimit(1)
                ->fetchObject();


            if (!$recipientAccount) {
                $recipientAccount = BonusTable::createObject();
                $recipientAccount->setUserId($recipientId);
                $recipientAccount->setBalance(0.0);
            }

            $newBalance = (float)$recipientAccount->getBalance() + $amount;
            $recipientAccount->setBalance($newBalance);
            $saveRecipient = $recipientAccount->save();

            if (!$saveRecipient->isSuccess()) {
                throw new \Exception('Ошибка обновления баланса получателя');
            }

            //история
            $historyTransfer = TransferTable::createObject();
            $historyTransfer->setUserSenderId($senderId);
            $historyTransfer->setUserRecipientId($recipientId);
            $historyTransfer->setAmount($amount);
            $historyTransfer->setDateCreate(new \Bitrix\Main\Type\DateTime());
            $logResult = $historyTransfer->save();

            if (!$logResult->isSuccess()) {
                throw new \Exception('Ошибка записи в историю: ' . implode(', ', $logResult->getErrorMessages()));
            }

            $connection->commitTransaction();

            $result->setData([
                'TRANSFER_ID' => $historyTransfer->getId(),
                'NEW_BALANCE' => (float)$senderAccount->getBalance(),
            ]);

        } catch (\Exception $e) {
            $connection->rollbackTransaction();
            $result->addError(new Error($e->getMessage()));
        }

        return $result;
    }

    public static function addBonus(int $userId, float $amountAdd) {
        $userAccountBonus = BonusTable::query()
            ->setSelect(['ID', 'BALANCE'])
            ->setFilter(['=USER_ID' => $userId])
            ->setLimit(1)
            ->fetchObject();

        if (!$userAccountBonus) {
            $userAccountBonus = BonusTable::createObject();
            $userAccountBonus->setUserId($userId);
            $userAccountBonus->setBalance(0.0);
        }

        $userAccountBonus->setBalance($userAccountBonus->getBalance() + $amountAdd);
        $result = $userAccountBonus->save();
        return $result;
    }
}