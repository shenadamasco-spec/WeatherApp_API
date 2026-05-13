<?php
$apiKey = "bdce9b0fa4c962b101fdb2c67f42e6a3";//Your API key here
$lat = 9.82;
$lon = 110.83;
$city = "Puerto Princesa";

$weatherData = null;
$error = null;

// Function to fetch weather data
function getWeatherData($apiKey, $lat, $lon) {
    $url = "https://api.openweathermap.org/data/2.5/weather?lat=$lat&lon=$lon&appid=$apiKey&units=metric";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    
    $response = curl_exec($ch);
    
    if ($response === false) {
        return ["error" => "CURL Error: " . curl_error($ch)];
    }
    
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    if (isset($data['cod']) && $data['cod'] != 200) {
        return ["error" => $data['message'] ?? "Unknown API error"];
    }
    
    return $data;
}

// Fetch weather data on page load
if (!empty($apiKey) && $lat && $lon) {
    $weatherData = getWeatherData($apiKey, $lat, $lon);
    if (isset($weatherData['error'])) {
        $error = $weatherData['error'];
        $weatherData = null;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App | Puerto Princesa</title>
    <link rel="stylesheet" href="weather.css">
</head>
<body>
    <div class="container">
        <div class="weather-card">
            <div class="weather-header">
                <h1>🌤️ Weather Forecast</h1>
                <p class="location"><?php echo htmlspecialchars($city); ?></p>
                <p class="coordinates">📍 Lat: <?php echo $lat; ?> | Lon: <?php echo $lon; ?></p>
            </div>

            <div class="weather-body">
                <?php if ($error): ?>
                    <div class="error-message">
                        <span class="error-icon">⚠️</span>
                        <p>API Error: <?php echo htmlspecialchars($error); ?></p>
                        <p class="error-hint">Please check your API key or internet connection.</p>
                    </div>
                <?php elseif ($weatherData && isset($weatherData['main'])): ?>
                    <div class="weather-info">
                        <div class="temp-section">
                            <div class="temperature">
                                <span class="temp-value"><?php echo round($weatherData['main']['temp']); ?></span>
                                <span class="temp-unit">°C</span>
                            </div>
                            <div class="feels-like">
                                Feels like: <?php echo round($weatherData['main']['feels_like']); ?>°C
                            </div>
                        </div>

                        <div class="weather-details">
                                                        <div class="detail-card">
                                <div class="detail-icon">🌤️</div>
                                <div class="detail-label">Weather</div>
                                <div class="detail-value"><?php echo ucfirst($weatherData['weather'][0]['description']); ?></div>
                            </div>

                            <div class="detail-card">
                                <div class="detail-icon">🌡️</div>
                                <div class="detail-label">Temperature</div>
                                <div class="detail-value"><?php echo $weatherData['main']['temp']; ?> °C</div>
                            </div>

                            <div class="detail-card">
                                <div class="detail-icon">💧</div>
                                <div class="detail-label">Humidity</div>
                                <div class="detail-value"><?php echo $weatherData['main']['humidity']; ?>%</div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="error-message">
                        <span class="error-icon">❓</span>
                        <p>Unable to fetch weather data.</p>
                        <p class="error-hint">Please check your API configuration.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="weather-footer">
                <p>Data provided by OpenWeatherMap</p>
                <p class="update-time">Last update: <?php echo date('Y-m-d H:i:s'); ?></p>
            </div>
        </div>
    </div>
</body>
</html>