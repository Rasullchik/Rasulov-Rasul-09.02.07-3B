// Ждём, пока страница полностью загрузится
document.addEventListener('DOMContentLoaded', function () {
    // Находим все кнопки «Купить»
    const buyButtons = document.querySelectorAll('.btn-buy');
    const purchaseCount = document.getElementById('purchase-count');
    let purchases = 0;

    // Для каждой кнопки добавляем обработчик клика
    buyButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            const itemName = this.closest('.shop-item').querySelector('strong').innerText;
            const isConfirmed = confirm('Вы уверены, что хотите купить: ' + itemName + '?');

            // Если пользователь нажал «Отмена», покупка не подтверждается
            if (!isConfirmed) {
                event.preventDefault();
                return;
            }

            // Если пользователь нажал «ОК»
            alert('Покупка "' + itemName + '" успешно совершена!');
            purchases += 1;
            purchaseCount.innerText = purchases;
        });
    });

    console.log('RPG Inventory: скрипт успешно загружен!');
});
