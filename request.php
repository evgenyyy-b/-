
<!DOCTYPE html>
<html lang='ru'>
<head>
<meta charset='UTF-8'>
<title>Оформление заявки</title>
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
<h2>Оформление заявки</h2>

<form>
<select>
<option>Выберите курс</option>
<option>Веб-разработка</option>
<option>Охрана труда</option>
<option>Повышение квалификации</option>
</select>

<input type='text' placeholder='Дата начала ДД.ММ.ГГГГ'>

<select>
<option>Способ оплаты</option>
<option>Карта</option>
<option>Наличные</option>
</select>

<button>Отправить заявку</button>
</form>

<br>
<a href='cabinet.php'>← Назад</a>
</div>

<footer>
<p>© 2026 Учусь.РФ — дистанционное обучение</p>
</footer>

</body>
</html>
