
<!DOCTYPE html>
<html lang='ru'>
<head>
<meta charset='UTF-8'>
<title>Регистрация</title>
<link rel='stylesheet' href='style.css'>
</head>
<body>

<header>
<h1>Учусь.РФ</h1>
<nav>
<a href='index.php'>Главная</a>
<a href='login.php'>Вход</a>
<a href='register.php'>Регистрация</a>
<a href='cabinet.php'>Личный кабинет</a>
<a href='request.php'>Заявка</a>
<a href='admin.php'>Админ</a>
</nav>
</header>

<div class='container'>
<h2>Регистрация</h2>

<form>
<input type='text' placeholder='ФИО'>
<div class='error'>Введите ФИО</div>

<input type='text' placeholder='Логин'>
<div class='error'>Минимум 6 символов</div>

<input type='password' placeholder='Пароль'>
<div class='error'>Минимум 8 символов</div>
<input type='email' placeholder='E-mail'>
<input type='text' placeholder='Телефон'>

<button>Зарегистрироваться</button>
</form>

<br>
<a href='index.php'> Назад</a>
</div>

<footer>
<p>© 2026 Учусь.РФ — дистанционное обучение</p>
</footer>

</body>
</html>
