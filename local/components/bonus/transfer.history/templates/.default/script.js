function showMessage(type, text) {
    const errBlock = document.getElementById('ajax-error-block');
    const succBlock = document.getElementById('ajax-success-block');

    // Прячем оба блока
    errBlock.style.display = 'none';
    succBlock.style.display = 'none';

    if (type === 'error') {
        errBlock.innerHTML = '<strong>Ошибка!</strong> ' + text;
        errBlock.style.display = 'block';
    } else {
        succBlock.innerHTML = text;
        succBlock.style.display = 'block';
    }
}

function makeTransferAjax(event, form) {
    if (event) {
        event.preventDefault();
    }

    let email = document.getElementById('transfer-email').value;
    let amount = document.getElementById('transfer-amount').value;


    BX.ajax.runComponentAction('bonus:transfer.history', 'makeTransfer', {
        mode: 'class',
        data: {
            email: email,
            amount: amount
        }
    }).then(function (response) {
        if (response.data.success === true) {
            document.getElementById('balance-val').innerText = response.data.newBalance;
            showMessage('success', 'Перевод выполнен!');

            BX.ajax({
                url: window.location.href,
                method: 'GET',
                dataType: 'html',
                processData: false,
                preparePost: false,
                onsuccess: function(html) {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    const newHistory = tempDiv.querySelector('#history-table');
                    if (newHistory) {
                        document.getElementById('history-table').innerHTML = newHistory.innerHTML;
                    }
                }
            });
        } else {
            showMessage('error', response.data.errors);
        }
    });
}

function addBonusAjax(event, form) {
    if (event) {
        event.preventDefault();
    }

    BX.ajax.runComponentAction('bonus:transfer.history', 'addBonus', {
        mode: 'class'
    }).then(function (response) {

        document.getElementById('balance-val').innerText = response.data.newBalance;
        showMessage('success', 'Баланс пополнен');

    });
}