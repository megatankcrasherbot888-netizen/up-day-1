<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета абитуриента</title>
</head>
<body>
    <h1>Анкета абитуриента</h1>
    <!-- Метод POST скрывает данные формы из адресной строки; value сохраняет ввод при ошибке -->
    <form method="post">
        <p>
            <label>ФИО:
                <input type="text" name="fio" value="<?= isset($_POST['fio']) ? htmlspecialchars($_POST['fio']) : '' ?>">
            </label>
        </p>
        <p>
            <label>Возраст:
                <input type="number" name="age" value="<?= isset($_POST['age']) ? htmlspecialchars($_POST['age']) : '' ?>">
            </label>
        </p>
        <p>
            <label>Любимый язык программирования:
                <select name="lang">
                    <?php
                    $languages = ['PHP', 'Python', 'JavaScript', 'C++'];
                    $currentLang = $_POST['lang'] ?? 'PHP';
                    foreach ($languages as $item) {
                        $selected = ($currentLang === $item) ? 'selected' : '';
                        echo "<option value=\"$item\" $selected>$item</option>";
                    }
                    ?>
                </select>
            </label>
        </p>
        <p>
            <label>
                <input type="checkbox" name="agree" <?= isset($_POST['agree']) ? 'checked' : '' ?>>
                Согласен на обработку данных
            </label>
        </p>
        <button type="submit">Отправить</button>
    </form>

    <?php
    // Обрабатываем данные только после отправки формы (POST-запроса)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Получаем поля из $_POST; ?? '' подставит пустую строку, если поле не пришло
        $fio = trim($_POST['fio'] ?? '');
        $ageRaw = trim($_POST['age'] ?? '');
        $lang = $_POST['lang'] ?? '';
        // Неотмеченный чекбокс вообще не попадает в $_POST, поэтому проверяем через isset()
        $agree = isset($_POST['agree']);

        // Собираем все ошибки валидации в один массив
        $errors = [];

        if ($fio === '') {
            $errors[] = 'Укажите ФИО.';
        }
        if ($ageRaw === '' || !is_numeric($ageRaw) || (int)$ageRaw < 14) {
            $errors[] = 'Возраст не указан или меньше 14 лет.';
        }
        if (!in_array($lang, ['PHP', 'Python', 'JavaScript', 'C++'], true)) {
            $errors[] = 'Выберите язык программирования из списка.';
        }
        if (!$agree) {
            $errors[] = 'Без согласия анкета не принимается.';
        }

        if (!empty($errors)) {
            // Выводим список ошибок красным цветом
            foreach ($errors as $error) {
                echo '<p style="color:red">' . htmlspecialchars($error) . '</p>';
            }
        } else {
            // htmlspecialchars() превращает опасные теги (<script> и т.д.) в обычный текст (защита от XSS)
            $safeFio = htmlspecialchars($fio);
            $safeAge = htmlspecialchars((string)(int)$ageRaw);
            $safeLang = htmlspecialchars($lang);

            echo '<div style="border:1px solid #444; padding:12px; margin-top:15px; max-width:420px;">';
            echo '<h3>Анкета принята!</h3>';
            echo "<p><b>Имя:</b> $safeFio</p>";
            echo "<p><b>Возраст:</b> $safeAge</p>";
            echo "<p><b>Любимый язык:</b> $safeLang</p>";
            if ($lang === 'PHP') {
                echo '<p><b>Отличный выбор!</b></p>';
            }
            echo '</div>';
        }
    }
    ?>
</body>
</html>