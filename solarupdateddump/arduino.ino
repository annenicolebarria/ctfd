#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <WiFiClientSecure.h>
#include <DHT.h>
#include <OneWire.h>
#include <DallasTemperature.h>

// --- LIBRARIES PARA SA ORAS (NTP) ---
#include <NTPClient.h>
#include <WiFiUdp.h>

// --- SENSOR PINS ---
#define DHTPIN D4
#define DHTTYPE DHT11
#define ONE_WIRE_BUS D5  // DS18B20 data pin
#define RAIN_PIN D6      // <-- BAGONG PIN PARA SA RAIN SENSOR (Palitan kung iba)

DHT dht(DHTPIN, DHTTYPE);
OneWire oneWire(ONE_WIRE_BUS);
DallasTemperature sensors(&oneWire);

// --- WIFI and SERVER ---
const char* ssid = "Capstone 2025";
const char* password = "bagsakan2025";
const char* serverName = "https://soilmonitoring.site/soil_monitor/upload_data.php";

// --- NTP (TIME) CONFIGURATION ---
// I-set sa GMT+8 (Asia/Manila) (8 hours * 60 mins * 60 secs)
const long gmtOffset_sec = 28800;
WiFiUDP ntpUDP;
NTPClient ntpClient(ntpUDP, "asia.pool.ntp.org", gmtOffset_sec);

// --- CLIENT'S REQUESTED LOGIC CONFIGURATION ---
// I-set ang 10 minuto (sa milliseconds)
const long COLLECTION_INTERVAL = 10 * 60 * 1000;
// I-set ang 15 minuto (sa milliseconds) bilang waiting time pagkatapos umulan (Pwedeng baguhin sa 5-30 mins)
const long WAIT_TIME_AFTER_RAIN = 15 * 60 * 1000;
// I-set ang "abnormal" na value para sa rain sensor (i-adjust ito, halimbawa 0-1023)
const int HEAVY_RAIN_THRESHOLD = 700; // <-- I-ADJUST ITO base sa sensor ninyo

// --- GLOBAL VARIABLES para sa state ---
unsigned long lastCollectionTime = 0; // Oras ng huling data collection
unsigned long rainStopTime = 0;       // Oras ng huling detect ng malakas na ulan
bool isRainingHeavily = false;      // Flag kung may heavy rain
bool isWaitingAfterRain = false;    // Flag kung naghihintay pa

void setup() {
  Serial.begin(9600);
  dht.begin();
  sensors.begin();
  pinMode(RAIN_PIN, INPUT); // I-setup ang rain pin

  Serial.println("\nConnecting to WiFi...");
  WiFi.begin(ssid, password);

  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.print(".");
  }

  Serial.println("\nConnected!");
  Serial.print("IP Address: ");
  Serial.println(WiFi.localIP());

  // Simulan ang NTP client para makuha ang oras
  ntpClient.begin();
  ntpClient.update(); // Kunin ang oras agad
  Serial.print("Current Time: ");
  Serial.println(ntpClient.getFormattedTime());
}

void loop() {
  // 1. I-update ang oras galing sa NTP
  ntpClient.update();
  int currentHour = ntpClient.getHours(); // Kunin ang oras (0-23)
  unsigned long now = millis(); // Gumamit ng millis() para sa interval

  // 2. Check kung oras na ba ng pag-collect (6:00 AM - 10:59 PM)
  // currentHour >= 6 (simula 6AM)
  // currentHour < 23 (hanggang 10:59 PM)
  bool isCollectionWindow = (currentHour >= 6 && currentHour < 23);

  if (!isCollectionWindow) {
    // Kung wala sa oras (e.g., 11:01 PM - 5:59 AM), huwag mag-collect
    Serial.println("Wala sa collection window. Natutulog...");
    delay(60000); // Mag-check ulit after 1 minute
    return;
  }

  // --- Nasa loob na ng collection window (6 AM - 11 PM) ---

  // 3. Check ang environmental conditions (Heavy Rain)
  int rainSensorValue = analogRead(RAIN_PIN); // Gumamit ng analogRead kung analog ang sensor
  Serial.print("Rain Sensor Value: "); Serial.println(rainSensorValue);

  if (rainSensorValue > HEAVY_RAIN_THRESHOLD) {
    // May malakas na ulan!
    Serial.println("Malakas na ulan detected! Ititigil muna ang pag-collect.");
    isRainingHeavily = true;
    isWaitingAfterRain = true; // Simulan ang waiting period
    rainStopTime = now; // I-record ang oras
    delay(5000); // Mag-check ulit after 5 seconds
    return;
  } else {
    // Wala nang malakas na ulan
    isRainingHeavily = false;
  }

  // 4. Check kung naghihintay pa (Waiting Period after rain)
  if (isWaitingAfterRain) {
    // Check kung tapos na ang 15 minuto (o kung ano man ang naka-set)
    if (now - rainStopTime >= WAIT_TIME_AFTER_RAIN) {
      // Tapos na ang waiting time
      isWaitingAfterRain = false;
      Serial.println("Tapos na ang waiting time. Pwede na ulit mag-collect.");
      lastCollectionTime = now - COLLECTION_INTERVAL; // I-reset para makakolekta agad
    } else {
      // Naghihintay pa...
      Serial.println("Naghihintay ma-stabilize ang lupa...");
      delay(30000); // Check ulit after 30 seconds
      return;
    }
  }

  // 5. Check kung 10-minute interval na (at HINDI umuulan o naghihintay)
  if (!isRainingHeavily && !isWaitingAfterRain && (now - lastCollectionTime >= COLLECTION_INTERVAL)) {
    // Oras na para kumuha ng data!
    lastCollectionTime = now; // I-update ang huling collection time

    Serial.println("Collecting data...");

    // --- KUNIN ANG DATA (Galing sa original code ninyo) ---
    float temp = dht.readTemperature();
    float humidity = dht.readHumidity();

    int rawSoil = analogRead(A0);
    int soilValue = map(rawSoil, 0, 1023, 0, 100);
    if (soilValue > 100) soilValue = 100;

    sensors.requestTemperatures();
    float dsTemp = sensors.getTempCByIndex(0);

    String soilQuality;
    if (soilValue < 15) {
      soilQuality = "BAD";
    } else if (soilValue >= 15 && soilValue < 30) {
      soilQuality = "MODERATE";
    } else if (soilValue >= 30 && soilValue <= 40) {
      soilQuality = "GOOD";
    } else {
      soilQuality = "OUT OF RANGE";
    }
    // --- End ng Pagkuha ng Data ---


    //  Display results
    Serial.println("-----------------------------");
    Serial.print("DHT Temp (°C): "); Serial.println(temp);
    Serial.print("Humidity (%): "); Serial.println(humidity);
    Serial.print("Soil Moisture (%): "); Serial.print(soilValue); Serial.print(" → "); Serial.println(soilQuality);
    Serial.print("DS18B20 Temp (°C): "); Serial.println(dsTemp);
    Serial.print("Oras: "); Serial.println(ntpClient.getFormattedTime());
    Serial.println("-----------------------------");

    //  Send data to server if readings are valid
    if (!isnan(temp) && !isnan(humidity) && dsTemp > -100 /*Check kung valid din ang dsTemp*/) {
      if (WiFi.status() == WL_CONNECTED) {
        WiFiClientSecure client;
        client.setInsecure();  // skip SSL cert check
        HTTPClient http;

        // Send all values including soil quality
        String postData = "soil=" + String(soilValue) +
                          "&temp=" + String(temp) +
                          "&soil_temp=" + String(dsTemp) +
                          "&humidity=" + String(humidity) +
                          "&quality=" + soilQuality +
                          "&location=nonsolar"; // Naka-hardcode sa 'nonsolar' base sa code ninyo

        http.begin(client, serverName);
        http.addHeader("Content-Type", "application/x-www-form-urlencoded");

        int httpResponseCode = http.POST(postData);
        String response = http.getString();

        Serial.print("HTTP Response code: ");
        Serial.println(httpResponseCode);
        Serial.print("Server response: ");
        Serial.println(response);

        http.end();
      } else {
        Serial.println("WiFi disconnected! Reconnecting...");
        WiFi.begin(ssid, password);
      }
    } else {
      Serial.println("Sensor read failed!");
    }
  }

  // Walang delay dito para mabilis ang pag-check sa ulan
  // Pero maglagay tayo ng maliit na delay para 'di masyadong mabilis ang loop
  delay(1000); 
}