<!DOCTYPE html> 
<html lang="ru"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Генератор таблицы умножения</title> 
</head> 
<body> 
    <form method="get"> 
        <label for="n">Выберите число:</label> 
        <select name="n" id="n"> 
            <?php 
            $selectedN = isset($_GET['n']) ? (int)$_GET['n'] : null; 
            for ($i = 2; $i <= 9; $i++) { 
                $selected = ($selectedN === $i) ? 'selected' : ''; 
                echo "<option value=\"$i\" $selected>$i</option>"; 
            } 
            ?> 
        </select> 
        <button type="submit">Показать</button> 
    </form> 
 
    <?php if (isset($_GET['n']) && (int)$_GET['n'] >= 2 && (int)$_GET['n'] <= 9): ?> 
        <?php $n = (int)$_GET['n']; ?> 
        <h2>Таблица умножения на <?= $n ?></h2> 
        <table border="1" cellpadding="6" cellspacing="0"> 
            <?php for ($i = 1; $i <= 10; $i++): ?> 
                <?php 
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
        <p>Выберите число и нажмите "Показать"</p> 
    <?php endif; ?> 
</body> 
</html> 