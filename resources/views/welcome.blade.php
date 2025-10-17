<?php
$default_city = "Jakarta";
$current_city = isset($_GET['city']) ? $_GET['city'] : $default_city;

function getWeatherData($city) {
    $api_key = "d9c4ac48719f786c260d41c5fddd749b";
    $api_url = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($city) . "&appid=" . $api_key . "&units=metric&lang=id";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return $response ? json_decode($response, true) : null;
}

$weather_data = getWeatherData($current_city);
if (!$weather_data || $weather_data['cod'] != 200) {
    $current_city = $default_city;
    $weather_data = getWeatherData($default_city);
}

$city_name = $weather_data['name'];
$country = $weather_data['sys']['country'];
$temp = round($weather_data['main']['temp']);
$humidity = $weather_data['main']['humidity'];
$desc = ucfirst($weather_data['weather'][0]['description']);
$icon = $weather_data['weather'][0]['icon'];
$wind = round($weather_data['wind']['speed'] * 3.6);
$sunrise = date('H:i', $weather_data['sys']['sunrise']);
$sunset = date('H:i', $weather_data['sys']['sunset']);

$forecast_hours = [
    ['hour' => '10:00', 'temp' => $temp - 1, 'icon' => '02d', 'rain' => '2%'],
    ['hour' => '11:00', 'temp' => $temp, 'icon' => '03d', 'rain' => '9%'],
    ['hour' => '12:00', 'temp' => $temp + 1, 'icon' => '04d', 'rain' => '19%'],
    ['hour' => '13:00', 'temp' => $temp, 'icon' => '10d', 'rain' => '49%'],
    ['hour' => '14:00', 'temp' => $temp - 1, 'icon' => '10d', 'rain' => '54%'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>CuacaNow</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
body {
  height:100vh; width:100%;
  background: linear-gradient(180deg, #5EA0E0 0%, #3A70B5 100%);
  color:#fff; display:flex; justify-content:center; align-items:center;
  overflow:hidden; /* tidak bisa di-scroll */
}
.container {
  width:90%; max-width:800px; padding:25px;
  background:rgba(255,255,255,0.15); backdrop-filter:blur(18px);
  border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.2);
}
header { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
header .logo { font-size:24px; font-weight:bold; }
.search-container { display:flex; margin-bottom:15px; }
.search-input {
  flex:1; padding:10px 15px; border:none; border-radius:10px 0 0 10px;
  font-size:16px; outline:none;
}
.search-button {
  background-color:#1a73e8; border:none; color:#fff; padding:0 20px;
  border-radius:0 10px 10px 0; cursor:pointer;
}
.search-button:hover { background:#0d62d9; }

.weather-now { text-align:center; margin-bottom:15px; }
.weather-now img { width:90px; height:90px; }
.temp { font-size:70px; font-weight:bold; }
.desc { text-transform:capitalize; font-size:18px; }
.details { display:flex; justify-content:space-evenly; margin-top:15px; font-size:14px; }
.details div { text-align:center; }

.forecast {
  margin-top:20px; display:flex; justify-content:space-between;
}
.hour-box {
  flex:1; margin:0 4px; background:rgba(255,255,255,0.15);
  padding:10px; border-radius:12px; text-align:center;
}
.hour-box img { width:45px; height:45px; }
.hour { font-size:13px; margin-top:4px; }
.temp-small { font-size:16px; font-weight:bold; }
.rain { font-size:12px; opacity:0.9; }

.sunrise-sunset {
  display:flex; justify-content:space-evenly; margin-top:20px;
  font-size:14px;
}
footer {
  text-align:center; font-size:12px; margin-top:15px; color:#ddd;
}
</style>
</head>
<body>
<div class="container">
  <header>
    <div class="logo">☀️ CuacaNow</div>
  </header>

  <form method="GET" action="">
    <div class="search-container">
      <input type="text" class="search-input" name="city" placeholder="Cari kota..." value="<?= htmlspecialchars($current_city) ?>">
      <button type="submit" class="search-button">Cari</button>
    </div>
  </form>

  <div class="weather-now">
    <h2><?= $city_name ?>, <?= $country ?></h2>
    <img src="https://openweathermap.org/img/wn/<?= $icon ?>@2x.png" alt="icon">
    <div class="temp"><?= $temp ?>°C</div>
    <div class="desc"><?= $desc ?></div>
  </div>

  <div class="details">
    <div><b>Kelembapan</b><br><?= $humidity ?>%</div>
    <div><b>Angin</b><br><?= $wind ?> km/j</div>
    <div><b>Terbit</b><br><?= $sunrise ?></div>
    <div><b>Terbenam</b><br><?= $sunset ?></div>
  </div>

  <div class="forecast">
    <?php foreach($forecast_hours as $h): ?>
      <div class="hour-box">
        <div class="hour"><?= $h['hour'] ?></div>
        <img src="https://openweathermap.org/img/wn/<?= $h['icon'] ?>.png" alt="">
        <div class="temp-small"><?= $h['temp'] ?>°</div>
        <div class="rain">💧<?= $h['rain'] ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <footer>© 2025 CuacaNow - Data by OpenWeatherMap</footer>
</div>
</body>
</html>
