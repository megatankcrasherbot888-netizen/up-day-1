<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Генератор таблицы умножения</title>
</head>
<body>
    <!-- Форма отправляет выбранное число методом GET (параметр ?n=... попадёт в адресную строку) -->
    <form method="get">
        <label for="n">Выберите число:</label>
        <select name="n" id="n">
            <?php
            // Запоминаем выбранное число, чтобы после отправки список не сбрасывался на двойку
            $selectedN = isset($_GET['n']) ? (int)$_GET['n'] : null;
            for ($i = 2; $i <= 9; $i++) {
                $selected = ($selectedN === $i) ? 'selected' : '';
                echo "<option value=\"$i\" $selected>$i</option>";
            }
            ?>
        </select>
        <button type="submit">Показать</button>
    </form>

    <!-- Проверяем, что параметр n передан и лежит в допустимом диапазоне от 2 до 9 -->
    <?php if (isset($_GET['n']) && (int)$_GET['n'] >= 2 && (int)$_GET['n'] <= 9): ?>
        <?php $n = (int)$_GET['n']; ?>
        <h2>Таблица умножения на <?= $n ?></h2>
        <table border="1" cellpadding="6" cellspacing="0">
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <?php
                // Если результат умножения чётный — подсвечиваем строку фоном
                $result = $n * $i;
                $style = ($result % 2 === 0) ? ' style="background:#ffe9d2"' : '';
                ?>
                <tr<?= $style ?>>
                    <td><?= $n ?> × <?= $i ?></td>
                    <td><?= $result ?></td>
                </tr>
            <?php endfor; ?>
        </table>
    <?php else: ?>
        <!-- Сообщение при первом открытии страницы, пока форма не отправлена -->
        <p>Выберите число и нажмите "Показать"</p>
    <?php endif; ?>
</body>
</html>