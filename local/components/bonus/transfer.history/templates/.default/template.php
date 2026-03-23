<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>

<div class="bonus-app container pb-5">

    <div id="ajax-error-block" class="alert alert-danger shadow-sm" style="display: none;"></div>

    <div id="ajax-success-block" class="alert alert-success shadow-sm" style="display: none;"></div>

    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <span class="text-muted">Ваш текущий баланс:</span>
                <h3 class="mb-0 text-primary font-weight-bold">
                    <span id="balance-val"><?= number_format($arResult['CURRENT_BALANCE'], 2, '.', ' ') ?></span> баллов
                </h3>
            </div>
            <form onsubmit="addBonusAjax(event, this)" id="transfer-form">
                <div class="m-0">
                    <button type="submit"
                            class="btn btn-success font-weight-bold">
                        + Пополнить на 100
                    </button>
                </div>
            </form>
        </div>
    </div>

<!--    --><?// if($arResult['ERROR']): ?>
<!--        <div class="alert alert-danger shadow-sm">-->
<!--            <strong>Ошибка!</strong> --><?php //= is_array($arResult['ERROR']) ? implode(', ', $arResult['ERROR']) : $arResult['ERROR'] ?>
<!--        </div>-->
<!--    --><?// endif; ?>
<!--    --><?// if($arResult['SUCCESS']): ?>
<!--        <div class="alert alert-success shadow-sm">-->
<!--            <strong>Успех!</strong> --><?php //=$arResult['SUCCESS']?>
<!--        </div>-->
<!--    --><?// endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white font-weight-bold">Новый перевод</div>
        <div class="card-body">
            <form onsubmit="makeTransferAjax(event, this)" id="transfer-form">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small">Email получателя</label>
                        <input type="email" id="transfer-email" name="email" class="form-control" placeholder="example@mail.ru" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Сумма баллов</label>
                        <input type="number"
                               id="transfer-amount"
                               name="amount"
                               class="form-control"
                               step="0.01"
                               min="0.01"
                               placeholder="0.00"
                               required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Перевести</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white font-weight-bold">История 10 последних операций</div>
        <div class="p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th class="ps-4">Дата</th>
                    <th>Отправитель</th>
                    <th>Получатель</th>
                    <th class="pe-4 text-end">Сумма</th>
                </tr>
                </thead>
                <tbody>
                <? if(empty($arResult['HISTORY'])): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Операций пока нет</td>
                    </tr>
                <? else: ?>
                    <? foreach($arResult['HISTORY'] as $item): ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?=$item['DATE_CREATE']?></td>
                            <td><span class="badge bg-light text-dark font-weight-normal border"><?=$item['SENDER_EMAIL']?></span></td>
                            <td><span class="badge bg-light text-dark font-weight-normal border"><?=$item['RECIPIENT_EMAIL']?></span></td>
                            <td class="pe-4 text-end font-weight-bold text-dark"><?=number_format($item['AMOUNT'], 2, '.', ' ')?></td>
                        </tr>
                    <? endforeach; ?>
                <? endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Пагинация -->
        <div class="card-footer bg-white" id="history-table">
            <?
            $APPLICATION->IncludeComponent(
                    "bitrix:main.pagenavigation",
                    "",
                    array(
                            "NAV_OBJECT" => $arResult['NAV'],
                            "SEF_MODE" => "N",
                    ),
                    false
            );
            ?>
        </div>
    </div>
</div>