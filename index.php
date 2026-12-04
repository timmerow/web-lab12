<?php
$name = '';
$email = '';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $message = trim((string) filter_input(INPUT_POST, 'message'));

    if ($name === '' || mb_strlen($name) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 254 || $message === '' || mb_strlen($message) > 2000) {
        $error = 'Проверьте имя, электронную почту и текст сообщения.';
    } else {
        // Файл находится вне папки, доступной через сайт.
        $file = dirname($_SERVER['DOCUMENT_ROOT']) . '/lab12-feedback.jsonl';
        $entry = json_encode([$name, $email, $message], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        umask(0077);
        if (@file_put_contents($file, $entry . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            $error = 'Не удалось сохранить сообщение. Попробуйте ещё раз.';
        } else {
            header('Location: index.php?sent=1#contacts', true, 303);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ВебСлово — словарь веб-разработки</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    <header class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-7">
                    <h1 class="display-4 fw-bold">ВебСлово</h1>
                    <p class="lead">Онлайн-словарь для тех, кто учится делать сайты. В нём собраны термины веб-разработки с короткими объяснениями и иллюстрациями.</p>
                    <a class="btn btn-light" href="https://timmerow.alwaysdata.net/lr5/">Открыть словарь</a>
                </div>
                <div class="col-md-5">
                    <div class="bg-white text-dark rounded p-4">
                        <h2 class="h4">Пример из словаря</h2>
                        <p class="mb-0"><strong>HTML</strong> — язык разметки, с помощью которого задают структуру страницы: заголовки, абзацы, ссылки и другие элементы.</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="container py-5">
            <h2 class="mb-4">Что есть в словаре</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <h3 class="h5">Короткие определения</h3>
                    <p class="mb-0">Можно быстро вспомнить, что означают HTML, CSS, PHP и другие термины.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h5">Иллюстрации</h3>
                    <p class="mb-0">Картинки помогают запомнить термины и отличать их друг от друга.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="h5">Пополнение словаря</h3>
                    <p class="mb-0">В словарь можно добавить новый термин, его определение и иллюстрацию.</p>
                </div>
            </div>
        </section>

        <section id="contacts" class="bg-body-tertiary py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-7">
                        <h2>Обратная связь</h2>
                        <p>Напишите, какого термина вам не хватает или какое объяснение стоит уточнить.</p>
                        <?php if ($error !== '') { ?>
                            <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
                        <?php } elseif (($_GET['sent'] ?? '') === '1') { ?>
                            <p class="alert alert-success" role="status">Спасибо! Сообщение сохранено.</p>
                        <?php } ?>
                        <form action="index.php#contacts" method="post">
                            <div class="mb-3">
                                <label class="form-label" for="name">Имя</label>
                                <input class="form-control" id="name" name="name" autocomplete="name" maxlength="80"
                                       value="<?= htmlspecialchars($name) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="email">Электронная почта</label>
                                <input class="form-control" type="email" id="email" name="email" autocomplete="email"
                                       maxlength="254" value="<?= htmlspecialchars($email) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="message">Сообщение</label>
                                <textarea class="form-control" id="message" name="message" rows="4" maxlength="2000"
                                          required><?= htmlspecialchars($message) ?></textarea>
                            </div>
                            <button class="btn btn-primary" type="submit">Отправить</button>
                        </form>
                    </div>
                    <div class="col-md-5">
                        <h2>Контакты</h2>
                        <p class="mb-0">Вопросы по сайту можно оставить <a href="https://github.com/timmerow/web-lab12/issues">в Issues на GitHub</a>.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
