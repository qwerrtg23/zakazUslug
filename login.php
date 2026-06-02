<?php require 'src/initLogin.php' ?>

<?php include 'src/header.php' ?>

<main id="main" class="flex-shrink-0" role="main">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol id="w2" class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Главная</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        авторизация
                    </li>
                </ol>
            </nav>
            <div class="site-login">
                <h1>Авторизация</h1>

                <div class="row">
                    <div class="col-lg-5">
                        <form id="login-form" action="/site/login" method="post">
                            <input type="hidden" name="_csrf"
                                value="HXvJ_hFckZo_U4OGA9wD3wPlDEXQOLdkccRmUxtkS7BZNb2sUG_b_GUB7c9um1mzdtU0JpRb3gdBlw8kIgU6-w==">
                            <div class="mb-3 field-loginform-login required">
                                <label class="col-lg-1 col-form-label mr-lg-3" for="loginform-login">логин</label>
                                <input type="text" id="loginform-login" class="col-lg-3 form-control"
                                    name="LoginForm[login]" autofocus aria-required="true">
                                <div class="col-lg-7 invalid-feedback"></div>
                            </div>
                            <div class="mb-3 field-loginform-password required">
                                <label class="col-lg-1 col-form-label mr-lg-3" for="loginform-password">пароль</label>
                                <input type="password" id="loginform-password" class="col-lg-3 form-control"
                                    name="LoginForm[password]" value="" aria-required="true">
                                <div class="col-lg-7 invalid-feedback"></div>
                            </div>
                            <div class="mb-3 field-loginform-rememberme">
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="LoginForm[rememberMe]" value="0" /><input type="checkbox"
                                        id="loginform-rememberme" class="form-check-input" name="LoginForm[rememberMe]"
                                        value="1" checked>
                                    <label class="form-check-label" for="loginform-rememberme">запомнить меня</label>
                                </div>
                                <div class="col-lg-8">
                                    <div class="col-lg-7 invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div>
                                    <button type="submit" class="btn btn-primary" name="login-button">
                                        войти
                                    </button>
                                </div>
                            </div>
                        </form>
                        <!-- <div style="color: #999">
                            You may login with <strong>office-manager/manager123</strong> or
                            <strong>asd/asd</strong>.
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php include 'src/footer.php' ?>

<?php
class User
{
    private $id;
    private $name;
    private $login;
    private $password;
    private $email;
    private $phone;
}

public function __construct($data = [])
{
    if(!empty($data)){
        $this->load($data); 
    }
}

public function validateLogin($login, $password){
    
    if(strlen($login) < 3){
        throw new InvalidArgumentException("Логиг должен содержать минимум 3 символа");
    }
    if(strlen($password) < 6){
        throw new InvalidArgumentException("Логиг должен содержать минимум 6 символов");
    }

    return true;
}

public function login(){
 
    $requestsUser = $this->findOneByColumn('login', $this->login);
    $this->load($requestsUser);
    if(!$requestsUser){
        throw new InvalidArgumentException("");
    }  
    $this->refreshAuthToken();
    $this->creatTokenCookie();
    $fields = ['token' => $this->token];
    $this->update($fields);
}

public function logout()
{
    if($_COOKIE['token']){
        setcookie('token', '', -1, '/', false, true);
    }
}
public function identity(): ?array
{

    [$userId, $authToken] = explode(':', $token, 2);
    user = $this->getBeId((int) $userId);
    if ($user === null){
        return null;
    }
if($user['token'] !== $authToken){
    return null;
}
return $user
}
public function refreshAuthToken(): void
{
    $this->token = shal(random_bytes(100));
}

public function createTokenCookil(): void 
{
    $token = $this->id . ':' . $this->token;
    setcookie('token', $token, 0, '/', '', false, true);
}



public function save(): bool 
{
    $fields = []
}





