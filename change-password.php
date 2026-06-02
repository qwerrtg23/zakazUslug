<!DOCTYPE html>
<html lang="ru-RU" class="h-100">

<head>
    <title>заявки</title>
    <meta name="csrf-param" content="_csrf">
    <meta name="csrf-token"
        content="YYWMo8nm2RWzZQ2blSGEi_JZkduKhNmkfzJyMJYc-_0gzLWXsbXtZP8oY8LdGMPHkzDWg-_bnOAHWyt-pUyIqg==">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <link type="image/x-icon" href="/favicon.ico" rel="icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/site.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column h-100">

    <header id="header">
        <nav id="w1" class="navbar-expand-md navbar-dark bg-dark fixed-top navbar">
            <div class="container">
                <a class="navbar-brand" href="index.php">Заказ услуги</a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#w1-collapse"
                    aria-controls="w1-collapse" aria-expanded="false" aria-label="Переключить навигацию"><span
                        class="navbar-toggler-icon"></span></button>
                <div id="w1-collapse" class="collapse navbar-collapse">
                    <ul id="w2" class="navbar-nav nav">
                        <li class="nav-item"><a class="nav-link " href="index.php">отзывы</a></li>
                        <li class="nav-item"><a class="nav-link  " href="account.php">личный кабинет</a></li>
                                          
                        <li class="nav-item"><a class="nav-link" href="logout.php">Выйти</a></li>
                        
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main id="main" class="flex-shrink-0" role="main">
        <div class="container">

            <div class="feedback-index p-3">
                <form id="w0" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_csrf"
                        value="Y8NMvvT3LR7_0FE4QlfcxYPKc6Y2OK44IrCGNdMqbagnjTjstcRneKWCP3EvEIap9vpLxXJbx1sS4-9C6ksc4w==">
                    <div class="mb-3 field-feedback-fio required">
                        <label class="form-label" for="feedback-fio">Введите текущий пароль </label>
                        <input type="password" id="app-current-password" class="form-control" name="currentPassword" value="" aria-required="true">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-fio required">
                        <label class="form-label" for="feedback-fio">Введите новый пароль</label>
                        <input type="password" id="app-new-password" class="form-control" name="newPassword" value="" aria-required="true">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-fio required">
                        <label class="form-label" for="feedback-fio">Подтветрдите новый пароль</label>
                        <input type="text" id="app-retype-password" class="form-control" name="retypePassword" value=""  aria-required="true">
                        <div class="invalid-feedback"></div>
                    </div>

                  

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">изменить пароль</button>
                    </div>
                </form>
            </div><!-- feedback-index -->
        </div>
    </main>
    <footer id="footer" class="mt-auto py-3 bg-light">
        <div class="container">
            <div class="row text-muted">


            </div>
        </div>
    </footer>

  
    <script src="js/bootstrap.bundle.js"></script>

</body>

</html>