<?php
require 'db.php';



$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 6; 
$offset = ($page - 1) * $limit;

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// запрос
$sql = "SELECT * FROM services";
$count_sql = "SELECT COUNT(*) FROM services";
$params = [];

//  категория — фильтр
if (!empty($category_filter)) {
    $sql .= " WHERE category = ?";
    $count_sql .= " WHERE category = ?";
    $params[] = $category_filter;
}

// лимиты для пагинации
$sql .= " LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

//  общее количество услуг для пагинации
$stmt_count = $pdo->prepare($count_sql);
$stmt_count->execute($params);
$total_services = $stmt_count->fetchColumn();
$total_pages = ceil($total_services / $limit);

//  список всех категорий для выпадающего списка
$cats_stmt = $pdo->query("SELECT DISTINCT category FROM services");
$categories = $cats_stmt->fetchAll(PDO::FETCH_COLUMN);
// -----------------------------------

// запрос для мастеров (оставляем как было)
$stmt_masters = $pdo->query("SELECT * FROM masters");
$masters = $stmt_masters->fetchAll(PDO::FETCH_ASSOC);


$stmt_masters = $pdo->query("SELECT * FROM masters");
$masters = $stmt_masters->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['client_name'])) {
    $name = $_POST['client_name'];
    $phone = $_POST['client_phone'];
    $service_id = $_POST['service_id'];
    $master_id = $_POST['master_id'];
    $date = $_POST['booking_date'];
    $time = $_POST['booking_time'];

    //  запрос для сохранения заявки
    $sql = "INSERT INTO bookings (client_name, client_phone, service_id, master_id, booking_date, booking_time) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $phone, $service_id, $master_id, $date, $time]);

    $success_message = "Спасибо! Ваша заявка отправлена на обработку.";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UT<-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Афинская ложа</title>
<link rel="stylesheet" href="style.css">
</head>
<script>
  // База данных всех мастеров
  const mastersData = {
    1: {
      name: 'Александр',
      role: 'Основатель • Барбер',
      s1: 'Стрижка',
      s2: 'Бритьё',
      calendar: `
        <div class="day free">ПН<br><span>12</span><div class="status">✓</div></div>
        <div class="day busy">ВТ<br><span>13</span><div class="status">●</div></div>
        <div class="day free">СР<br><span>14</span><div class="status">✓</div></div>
        <div class="day free">ЧТ<br><span>15</span><div class="status">✓</div></div>
        <div class="day busy">ПТ<br><span>16</span><div class="status">●</div></div>
        <div class="day free">СБ<br><span>17</span><div class="status">✓</div></div>
      `
    },
    2: {
      name: 'Дмитрий',
      role: 'Ведущий мастер',
      s1: 'Стрижка',
      s2: 'Укладка',
      calendar: `
        <div class="day free">ПН<br><span>12</span><div class="status">✓</div></div>
        <div class="day free">ВТ<br><span>13</span><div class="status">✓</div></div>
        <div class="day free">СР<br><span>14</span><div class="status">✓</div></div>
        <div class="day free">ЧТ<br><span>15</span><div class="status">✓</div></div>
        <div class="day free">ПТ<br><span>16</span><div class="status">✓</div></div>
        <div class="day busy">СБ<br><span>17</span><div class="status">●</div></div>
      `
    },
    3: {
      name: 'Никита',
      role: 'Специалист по бороде',
      s1: 'Оформление бороды',
      s2: 'Королевское бритьё',
      calendar: `
        <div class="day busy">ПН<br><span>12</span><div class="status">●</div></div>
        <div class="day busy">ВТ<br><span>13</span><div class="status">●</div></div>
        <div class="day free">СР<br><span>14</span><div class="status">✓</div></div>
        <div class="day free">ЧТ<br><span>15</span><div class="status">✓</div></div>
        <div class="day free">ПТ<br><span>16</span><div class="status">✓</div></div>
        <div class="day free">СБ<br><span>17</span><div class="status">✓</div></div>
      `
    }
  };

  function openModal(id) {
    var data = mastersData[id];
    if(!data) return;

    document.getElementById('modal-name').innerText = data.name;
    document.getElementById('modal-role').innerText = data.role;
    document.getElementById('modal-service-1').innerText = data.s1;
    document.getElementById('modal-service-2').innerText = data.s2;
    
    // Вставляем календарь
    document.getElementById('modal-calendar').innerHTML = data.calendar;
    
    document.getElementById('masterModal').classList.add('active');
  }

  function closeModal() {
    document.getElementById('masterModal').classList.remove('active');
  }

  // Закрытие по клику на фон
  document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('masterModal');
    if(modal) {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
      });
    }
  });

function openProfile() {
  document.getElementById('profileModal').classList.add('active');
}
function closeProfile() {
  document.getElementById('profileModal').classList.remove('active');
}

function toggleMenu() {
  var nav = document.getElementById("navLinks");
  nav.classList.toggle("active");
}

const policies = {
  privacy: {
    title: 'Политика конфиденциальности',
    text: `
      <p>1. Общие положения. Настоящая политика конфиденциальности определяет порядок обработки и защиты информации о пользователях сайта.</p>
      <p>2. Сбор данных. Мы можем собирать имя, контактный телефон, адрес электронной почты и технические данные (cookies, IP-адрес), которые вы добровольно оставляете в формах на сайте.</p>
      <p>3. Использование данных. Информация используется исключительно для связи с вами, оказания услуг и улучшения работы сайта.</p>
      <p>4. Защита данных. Мы не передаём ваши данные третьим лицам, за исключением случаев, предусмотренных законодательством РФ.</p>
    `
  },
  personal: {
    title: 'Политика обработки персональных данных',
    text: `
      <p>1. Настоящая политика составлена в соответствии с требованиями Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных».</p>
      <p>2. Оставляя заявку на сайте, пользователь выражает согласие на сбор, систематизацию, хранение и уточнение своих персональных данных.</p>
      <p>3. Согласие действует бессрочно и может быть отозвано пользователем в любой момент путём направления уведомления на электронную почту владельца сайта.</p>
    `
  }
};

function openPolicy(type) {
  document.getElementById('policyTitle').textContent = policies[type].title;
  document.getElementById('policyText').innerHTML = policies[type].text;
  document.getElementById('policyModal').classList.add('active');
  document.body.style.overflow = 'hidden'; // чтобы фон не скроллился
}

function closePolicy() {
  document.getElementById('policyModal').classList.remove('active');
  document.body.style.overflow = '';
}

// Закрытие по кнопке Esc
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closePolicy();
});
</script>
<body>
  <!-- Слой с песком -->
<div class="sand-container">
  <div class="sand-layer layer-back"></div>
  <div class="sand-layer layer-mid"></div>
  <div class="sand-layer layer-front"></div>
</div>
<div class="ticker-wrap">
  <div class="ticker-move">
   
    <div class="ticker__group">
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    </div>
    
    <div class="ticker__group">
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span>Афинская ложа &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
    </div>
  </div>
</div>
  </div>
</div>
<header>
  <div class="logo">Афинская ложа<span>Barbershop</span></div>
  <div class="phone">+7 (000) 000-00-00</div>
</header>

<nav>
  <div class="burger" onclick="toggleMenu()">
    <span></span>
    <span></span>
    <span></span>
  </div>

  <div class="nav-links" id="navLinks">
    <a href="#story">О нас</a>
    <a href="#services">Услуги</a>
    <a href="#masters">Мастера</a>
    <a href="#masters">Запись</a>
    <a href="#contacts">Контакты</a>
  </div>
  <a href="#" onclick="openProfile(); return false;" class="profile-btn">
    <div class="user-icon">
      <div class="user-head"></div>
      <div class="user-body"></div>
    </div>
    <span>Профиль</span>
  </a>


</nav>
</nav>

<div class="hero">
  <h1>Афинская ложа</h1>
  <div class="subtitle">Барбершоп</div>
  <p>Место, где стрижка становится ритуалом</p>
</div>

<section class="story" id="story">
  <h2>О нас</h2>
  <div class="section-subtitle">Наша история</div>
  <p>Издревне, вся знать и элита общества ходила с роскошной шевелюрой на голове, показывая свой статус не только вещами, но и ухожеными волосами, прическами.</p>
  <p>В ложе вы сможете прикоснуться к этой античной атмосфере и получить один из лучших сервсисов в Москве.</p>
</section>

<section id="about">
  <h2>О барбершопе</h2>
  <div class="section-subtitle">Наша философия</div>
  <div class="about-content" style="max-width: 800px; margin: 0 auto; text-align: center; color: #b0a595; line-height: 1.8;">
    <p>«Афинская ложа» — это не просто барбершоп. Это мужской клуб, где античные традиции переплетаются с современным мастерством. Мы верим, что уход за собой — это ритуал.</p>
    <p>В нашей атмосфере вы можете расслабиться, обсудить последние новости за чашкой кофе и доверить свою внешность лучшим мастерам Москвы!</p>
    <div style="margin-top: 30px; padding: 20px; border: 1px solid #c9a961; display: inline-block; background: #241d18;">
      <h3 style="color: #c9a961; margin-bottom: 10px; font-weight: normal;">Режим работы</h3>
      <p style="color: #e8e0d5; margin: 0;">Пн-Пт: 10:00 — 22:00 | Сб-Вс: 12:00 — 20:00</p>
    </div>
  </div>
</section>

<section class="gallery" id="gallery">
<h2>Галерея</h2>
  <div class="section-subtitle">Атмосфера и работы</div> <!-- Добавил подзаголовок для красоты -->
  
  <div class="gallery-grid">
    <!-- Фото 1 -->
    <div class="gallery-item">
      <!-- Позже сюда вставишь <img src="твое_фото.jpg" alt="Фото"> -->
      <span>Фото 1</span> 
    </div>
    <!-- Фото 2 -->
    <div class="gallery-item">
      <span>Фото 2</span>
    </div>
    <!-- Фото 3 -->
    <div class="gallery-item">
      <span>Фото 3</span>
    </div>
    <!-- Фото 4 -->
    <div class="gallery-item">
      <span>Фото 4</span>
    </div>
    <!-- Фото 5 -->
    <div class="gallery-item">
      <span>Фото 5</span>
    </div>
    <!-- Фото 6 -->
    <div class="gallery-item">
      <span>Фото 6</span>
    </div>
  </div>
</section>  

<section>
  <section id="services">
  <h2>Услуги</h2>

  <div style="text-align: center; margin-bottom: 30px;">
    <form method="GET" action="index.php#services">
        <select name="category" onchange="this.form.submit()" style="padding: 10px 20px; background: #1a1512; color: #e8e0d5; border: 1px solid #c9a961; font-family: inherit; font-size: 16px; cursor: pointer;">
            <option value="">Все категории</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>" <?php if($category_filter == $cat) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

  <div class="section-subtitle">Услуги</div>
  <div class="grid">

  <!-- пагинация -->
<div style="text-align: center; margin-top: 40px; width: 100%; grid-column: 1 / -1;">
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?php echo $i; ?><?php echo !empty($category_filter) ? '&category=' . urlencode($category_filter) : ''; ?>#services" 
           style="display: inline-block; padding: 10px 15px; margin: 0 5px; background: <?php echo $i == $page ? '#c9a961' : '#241d18'; ?>; color: <?php echo $i == $page ? '#1a1512' : '#c9a961'; ?>; text-decoration: none; border: 1px solid #c9a961; font-weight: bold;">
            <?php echo $i; ?>
        </a>
    <?php endfor; ?>
</div>
    
    <?php foreach ($services as $service): ?>
      <div class="card">
        <h3><?php echo htmlspecialchars($service['title']); ?></h3>
        <p><?php echo htmlspecialchars($service['description']); ?></p>
        <div class="price"><?php echo $service['price']; ?> ₽</div>
      </div>
    <?php endforeach; ?>

    <!-- Сертификат оставляем как был, он же не услуга из базы -->
    <div class="card">
      <h3>Сертификат</h3>
      <p>Подарок близкому</p>
      <div class="price">от 2 000 ₽</div>
    </div>

  </div>
</section>

<section>
<div class="grid">
    <?php foreach ($masters as $master): ?>
        <!-- Передаем ID мастера из базы в функцию модального окна -->
        <div class="master-card" onclick="openModal(<?php echo $master['id']; ?>)">
            <h3><?php echo htmlspecialchars($master['name']); ?></h3>
            <div class="role"><?php echo htmlspecialchars($master['specialty']); ?></div>
            <div class="quote">«<?php echo htmlspecialchars($master['description']); ?>»</div>
        </div>
    <?php endforeach; ?>
</div>
</section>


<!--блок отзывов-->
<section id="reviews">
  <h2>Отзывы</h2>
  <div class="section-subtitle">Что говорят наши гости</div>
  
  <div class="grid">
    
    <div class="review-card">
      <!-- Левая колонна с базой -->
      <div class="column-wrap">
        <div class="column left-col"></div>
        <div class="pedestal"></div>
      </div>
      
      <div class="review-content">
        <div class="stars">★★★★★</div>
        <p class="review-text">«Хожу сюда уже полгода. Атмосфера просто космос, чувствуешь себя как в древнегреческом клубе. Мастера — профессионалы, стрижка держится идеально».</p>
        <div class="review-author">— Михаил, 28 лет</div>
      </div>
      
      <!-- Правая колонна с базой -->
      <div class="column-wrap">
        <div class="column right-col"></div>
        <div class="pedestal"></div>
      </div>
    </div>

    <div class="review-card">
      <div class="column-wrap">
        <div class="column left-col"></div>
        <div class="pedestal"></div>
      </div>
      <div class="review-content">
        <div class="stars">★★★★★</div>
        <p class="review-text">«Пришел первый раз на королевское бритьё и остался в восторге. Опасная бритва, горячие полотенца, виски... Это не просто поход к барберу, это настоящий ритуал».</p>
        <div class="review-author">— Артем, 34 года</div>
      </div>
      <div class="column-wrap">
        <div class="column right-col"></div>
        <div class="pedestal"></div>
      </div>
    </div>

    <div class="review-card">
      <div class="column-wrap">
        <div class="column left-col"></div>
        <div class="pedestal"></div>
      </div>
      <div class="review-content">
        <div class="stars">★★★★★</div>
        <p class="review-text">«Наконец-то нашел место, где умеют работать с бородой. Подобрали форму под мое лицо, показали, как ухаживать дома. Отдельное спасибо за кофе и разговоры».</p>
        <div class="review-author">— Сергей, 25 лет</div>
      </div>
      <div class="column-wrap">
        <div class="column right-col"></div>
        <div class="pedestal"></div>
      </div>
    </div>

  </div>
</section>
<!-- Секция записи -->
<section id="booking" style="padding: 80px 40px; max-width: 800px; margin: 0 auto;">
  <h2 style="text-align: center; margin-bottom: 15px; font-size: 36px; letter-spacing: 4px;">Запись</h2>
  <div class="section-subtitle" style="text-align: center; margin-bottom: 40px;">Оставьте заявку, и мы свяжемся с вами</div>

  <!-- Сообщение об успехе -->
  <?php if (isset($success_message)): ?>
    <div style="background: #4caf50; color: white; padding: 15px; text-align: center; margin-bottom: 20px; border-radius: 5px;">
      <?php echo $success_message; ?>
    </div>
  <?php endif; ?>

  <form class="booking-form" method="POST" action="index.php#booking" style="display: flex; flex-direction: column; gap: 15px;">
    <input type="text" name="client_name" placeholder="Ваше имя" required style="padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
    
    <input type="tel" name="client_phone" placeholder="Телефон" required style="padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
    
    <select name="service_id" required style="padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
      <option value="">Выберите услугу</option>
      <?php foreach ($services as $service): ?>
        <option value="<?php echo $service['id']; ?>"><?php echo htmlspecialchars($service['title']); ?></option>
      <?php endforeach; ?>
    </select>

    <select name="master_id" required style="padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
      <option value="">Выберите мастера</option>
      <?php foreach ($masters as $master): ?>
        <option value="<?php echo $master['id']; ?>"><?php echo htmlspecialchars($master['name']); ?></option>
      <?php endforeach; ?>
    </select>

    <div style="display: flex; gap: 15px;">
      <input type="date" name="booking_date" required style="flex: 1; padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
      <input type="time" name="booking_time" required style="flex: 1; padding: 15px; background: #1a1512; border: 1px solid #3a2f24; color: #e8e0d5; font-family: inherit;">
    </div>

    <button type="submit" class="btn-modal" style="padding: 18px; background: #c9a961; color: #1a1512; border: none; font-family: inherit; font-size: 14px; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; font-weight: bold; margin-top: 10px;">
      Отправить заявку
    </button>
  </form>
</section>


<footer>
  <div class="footer-inner">
    <div class="footer-col"><h4>Адрес</h4><p>г. Москва, ул. Афинская, 12</p><p>10:00 — 22:00</p></div>
    <div class="footer-col"><h4>Контакты</h4><p>+7 (000) 000-00-00</p><p>info@afinilodge.ru</p></div>
    <div class="footer-col"><h4>Соцсети</h4><p>Instagram</p><p>Telegram</p><p>VK</p></div>
  </div>
  <div class="footer-bottom">© 2025 Афинская ложа</div>

  <section id="contacts">
  <h2>Контакты</h2>
  <div class="section-subtitle">Ждем вас в гости</div>
  <div class="contacts-grid" style="display: flex; justify-content: center; gap: 50px; text-align: center; flex-wrap: wrap;">
    <div>
      <h3 style="color: #c9a961; font-weight: normal; margin-bottom: 10px;">📍 Адрес</h3>
      <p style="color: #b0a595;">г. Москва, ул. Афинская, д. 12</p>
    </div>
    <div>
      <h3 style="color: #c9a961; font-weight: normal; margin-bottom: 10px;">📞 Телефон</h3>
      <p style="color: #b0a595;">+7 (999) 123-45-67</p>
    </div>
    <div>
      <h3 style="color: #c9a961; font-weight: normal; margin-bottom: 10px;">✉️ Почта</h3>
      <p style="color: #b0a595;">info@afinskaya-lozha.ru</p>
    </div>
  </div>
</section>


<div class="footer-col">
  <h4>Документы</h4>
  <a href="#" class="policy-link" onclick="openPolicy('privacy'); return false;">Политика конфиденциальности</a>
<a href="#" class="policy-link" onclick="openPolicy('personal'); return false;">Политика обработки персональных данных</a>
</div>

<div style="text-align: center; padding: 20px 0; border-top: 1px solid rgba(201, 169, 97, 0.2); margin-top: 20px;">
    <a href="login.php" style="color: #8a7a5a; font-size: 12px; text-decoration: none; letter-spacing: 2px; transition: color 0.3s;" onmouseover="this.style.color='#c9a961'" onmouseout="this.style.color='#8a7a5a'">
        Вход для администратора
    </a>
</div>
</footer>
<!--модальное окно мастера-->
<div class="modal-overlay" id="masterModal">
  <div class="modal-content">
    <span class="close-btn" onclick="closeModal()">&times;</span>
    
    <div class="calendar-wrap">
      <div class="calendar-title">КАЛЕНДАРЬ</div>
      <!-- Сюда скрипт вставит дни недели -->
      <div class="calendar-days" id="modal-calendar"></div>
    </div>

    <div class="modal-body">
      <div class="modal-left">
        <div class="master-photo-large">
          <span>Фото мастера</span>
        </div>
      </div>
      
      <div class="modal-right">
        <!-- Сюда скрипт вставит имя и роль -->
        <h3 id="modal-name"></h3>
        <div class="role" id="modal-role"></div>
        
        <div class="services-list">
          <div class="service-item">
            <span id="modal-service-1"></span>
            <span>2 500 ₽</span>
          </div>
          <div class="service-item">
            <span id="modal-service-2"></span>
            <span>1 800 ₽</span>
          </div>
        </div>

        <button class="btn-modal">Записаться к мастеру</button>
      </div>
    </div>
  </div>
</div>
</div>
<!-- Модальное окно: Профиль гостя -->
<div class="modal-overlay" id="profileModal">
  <div class="modal-content profile-content">
    <span class="close-btn" onclick="closeProfile()">&times;</span>
    
    <!-- Добавляем колонны по бокам окна -->
    <div class="column-wrap">
      <div class="column left-col"></div>
      <div class="pedestal"></div>
    </div>

    <!-- Мраморная табличка с контентом -->
    <div class="profile-inner-content">
      <div class="profile-header">
        <div class="profile-avatar"></div>
        <h3>Уважаемый гость</h3>
        <div class="profile-status">Статус: <span>Философ</span></div>
      </div>

      <div class="profile-body">
        <!-- Левая колонка: Бонусы и инфо -->
        <div class="profile-stats">
          <div class="stat-box">
            <div class="stat-value">450</div>
            <div class="stat-label">Драхм (бонусов)</div>
          </div>
          <div class="stat-box">
            <div class="stat-value">3</div>
            <div class="stat-label">Визита</div>
          </div>
        </div>

        <!-- Правая колонка: История -->
        <div class="profile-history">
          <h4>История визитов</h4>
          <div class="history-item">
            <span>12 Окт 2023</span>
            <span>Стрижка (Александр)</span>
          </div>
          <div class="history-item">
            <span>05 Сен 2023</span>
            <span>Бритьё (Дмитрий)</span>
          </div>
          <div class="history-item">
            <span>20 Авг 2023</span>
            <span>Комплекс (Александр)</span>
          </div>
        </div>
      </div>
      
      <div class="profile-footer">
        <p>До следующего статуса «Мудрец» осталось 50 драхм!</p>
        <button class="btn-modal">Записаться на визит</button>
      </div>
    </div>

    <!-- Вторая колонна -->
    <div class="column-wrap">
      <div class="column right-col"></div>
      <div class="pedestal"></div>
    </div>
  </div>
</div>
<!-- Модальное окно для документов -->
<div id="policyModal" class="policy-modal" onclick="if(event.target === this) closePolicy()">
  <div class="policy-modal__content">
    <button class="policy-modal__close" onclick="closePolicy()">&times;</button>
    <h2 id="policyTitle" class="policy-modal__title"></h2>
    <div id="policyText" class="policy-modal__text"></div>
  </div>
</div>
</body>
</html>