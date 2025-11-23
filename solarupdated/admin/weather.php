<?php
// ---------------------------
// PHP: Kunin ang weather data
// ---------------------------
$apiKey = "f0a6be9d7e20d0d5ba1c451cd3c506cf"; 
$city = "Batangas,PH";    
$units = "metric";        

$lat = "13.7569";  // approximate latitude ng Batangas
$lon = "121.0583"; // approximate longitude ng Batangas
$apiUrl = "https://api.openweathermap.org/data/2.5/weather?q=$city&units=$units&appid=$apiKey";
$response = file_get_contents($apiUrl);
$weatherData = json_decode($response, true);

$temp = round($weatherData['main']['temp']);
$feels_like = round($weatherData['main']['feels_like']);
$desc = ucfirst($weatherData['weather'][0]['description']);
$humidity = $weatherData['main']['humidity'];
$wind = $weatherData['wind']['speed'];
$icon = $weatherData['weather'][0]['icon'];
date_default_timezone_set('Asia/Manila');
$time = date("g:i A");
?>

<!-- --------------------------- -->
<!-- HTML: I-display yung weather -->
<!-- --------------------------- -->
<div class="weather-panel">
  <div class="sunlight"></div>
  <img src="https://openweathermap.org/img/wn/<?= $icon ?>@2x.png" alt="Weather Icon" class="weather-icon">
  <div class="weather-temp"><?= $temp ?>°C</div>
  <div class="weather-desc"><?= $desc ?></div>

  <div class="weather-feels">💧 Humidity: <strong><?= $humidity ?>%</strong></div>
  <div class="weather-feels">🌬 Wind: <strong><?= $wind ?> km/h</strong></div>

  <div class="weather-time"><?= $time ?></div>
</div>
