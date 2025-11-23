#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <WiFiClient.h>
#include <DHT.h>
#include <OneWire.h>
#include <DallasTemperature.h>

#define DHTPIN D4
#define DHTTYPE DHT11
#define ONE_WIRE_BUS D5

DHT dht(DHTPIN, DHTTYPE);
OneWire oneWire(ONE_WIRE_BUS);
DallasTemperature sensors(&oneWire);

const char *ssid = "Capstone 2025";
const char *password = "bagsakan2025";

// CHANGE THIS TO YOUR COMPUTER'S LOCAL IP ADDRESS
// Find it by running 'ipconfig' in CMD (look for IPv4 Address)
// Example: "http://192.168.1.100/solarupdated/insert.php"
const char *serverName = "http://192.168.68.1/solarupdated/insert.php";

const long sendInterval = 3600000;
unsigned long lastSendTime = 0;
bool initialDataSent = false;

void setup()
{
    Serial.begin(9600);
    dht.begin();
    sensors.begin();

    connectToWiFi();

    Serial.println("System initialized - 24/7 Data Collection");
    Serial.println("Sending data every 1 hour");
    Serial.println("Heavy rain detection handled by server (pause 15-30 mins)");
    
    // Wait a bit for WiFi to fully stabilize
    delay(1000);
    
    // Send initial data immediately after connection
    Serial.println("\n=== Checking WiFi Status for Initial Send ===");
    Serial.print("WiFi Status: ");
    Serial.println(WiFi.status());
    
    if (WiFi.status() == WL_CONNECTED)
    {
        Serial.println("WiFi is connected! Preparing to send initial data...");
        Serial.println("=== Sending Initial Data ===");
        delay(3000); // Wait 3 seconds for sensors to stabilize
        
        float temp = dht.readTemperature();
        float humidity = dht.readHumidity();
        int rawSoil = analogRead(A0);
        int soilValue = map(rawSoil, 0, 1023, 0, 100);
        if (soilValue > 100)
            soilValue = 100;
        sensors.requestTemperatures();
        float dsTemp = sensors.getTempCByIndex(0);

        Serial.print("  DHT Temp (C): ");
        Serial.println(temp);
        Serial.print("  Humidity (%): ");
        Serial.println(humidity);
        Serial.print("  Soil Moisture (%): ");
        Serial.println(soilValue);
        Serial.print("  DS18B20 Temp (C): ");
        Serial.println(dsTemp);
        
        Serial.println("\nValidating sensor readings...");
        Serial.print("  temp isNaN: ");
        Serial.println(isnan(temp) ? "YES (INVALID)" : "NO (VALID)");
        Serial.print("  humidity isNaN: ");
        Serial.println(isnan(humidity) ? "YES (INVALID)" : "NO (VALID)");
        Serial.print("  dsTemp > -50: ");
        Serial.println(dsTemp > -50 ? "YES (VALID)" : "NO (VALID)");

        if (!isnan(temp) && !isnan(humidity) && dsTemp > -50)
        {
            Serial.println("  All sensors valid! Sending to server...");
            sendDataToServer(soilValue, temp, humidity, dsTemp);
            initialDataSent = true;
            lastSendTime = millis(); // Reset timer after initial send
            Serial.println("=== Initial Data Sent Successfully ===\n");
        }
        else
        {
            Serial.println("  ❌ Sensor read failed! Will retry in next interval.");
            Serial.print("  Reason: ");
            if (isnan(temp)) Serial.print("Temp is NaN. ");
            if (isnan(humidity)) Serial.print("Humidity is NaN. ");
            if (dsTemp <= -50) Serial.print("DS18B20 temp invalid. ");
            Serial.println();
        }
    }
    else
    {
        Serial.println("❌ WiFi not connected! Cannot send initial data.");
        Serial.println("Will retry when WiFi reconnects or in next interval.");
    }
}

void loop()
{
    // Check if it's time to send data (either initial send or 1-hour interval)
    bool shouldSend = false;
    
    if (!initialDataSent)
    {
        // If initial data not sent yet, try to send after 10 seconds (give sensors more time)
        if (millis() >= 10000 && WiFi.status() == WL_CONNECTED)
        {
            shouldSend = true;
            Serial.println("Retrying initial data send from loop()...");
        }
    }
    else if (millis() - lastSendTime >= sendInterval)
    {
        // Regular 1-hour interval
        shouldSend = true;
    }
    
    if (shouldSend)
    {
        Serial.println("-----------------------------");
        if (!initialDataSent)
        {
            Serial.println("Initial data send. Reading sensors...");
        }
        else
        {
            Serial.println("1-hour interval reached. Reading sensors...");
        }

        float temp = dht.readTemperature();
        float humidity = dht.readHumidity();
        int rawSoil = analogRead(A0);
        int soilValue = map(rawSoil, 0, 1023, 0, 100);
        if (soilValue > 100)
            soilValue = 100;
        sensors.requestTemperatures();
        float dsTemp = sensors.getTempCByIndex(0);

        Serial.print("  DHT Temp (C): ");
        Serial.println(temp);
        Serial.print("  Humidity (%): ");
        Serial.println(humidity);
        Serial.print("  Soil Moisture (%): ");
        Serial.println(soilValue);
        Serial.print("  DS18B20 Temp (C): ");
        Serial.println(dsTemp);

        if (!isnan(temp) && !isnan(humidity) && dsTemp > -50)
        {
            sendDataToServer(soilValue, temp, humidity, dsTemp);
            initialDataSent = true;
        }
        else
        {
            Serial.println(" Sensor read failed! Skipping send.");
        }

        lastSendTime = millis();
        if (initialDataSent)
        {
            Serial.println(" Next reading in 1 hour...");
        }
        Serial.println("-----------------------------");
    }

    if (WiFi.status() != WL_CONNECTED)
    {
        Serial.println("WiFi disconnected! Reconnecting...");
        connectToWiFi();
    }

    delay(1000);
}

void connectToWiFi()
{
    Serial.println("\nConnecting to WiFi...");
    Serial.print("SSID: ");
    Serial.println(ssid);
    
    WiFi.disconnect();
    delay(100);
    WiFi.mode(WIFI_STA);
    WiFi.begin(ssid, password);
    
    int attempts = 0;
    int maxAttempts = 20;
    
    while (WiFi.status() != WL_CONNECTED && attempts < maxAttempts)
    {
        delay(500);
        attempts++;
        
        if (attempts % 2 == 0)
        {
            Serial.print(".");
        }
        
        if (attempts == maxAttempts)
        {
            Serial.println();
            Serial.print("Attempt ");
            Serial.print(attempts);
            Serial.print(" of ");
            Serial.println(maxAttempts);
        }
    }

    if (WiFi.status() == WL_CONNECTED)
    {
        Serial.println();
        Serial.println("WiFi Connected!");
        Serial.print("IP Address: ");
        Serial.println(WiFi.localIP());
        Serial.print("Signal Strength (RSSI): ");
        Serial.print(WiFi.RSSI());
        Serial.println(" dBm");
        
        // Reset initial data flag when reconnecting, so data is sent immediately
        if (initialDataSent)
        {
            initialDataSent = false;
            lastSendTime = 0; // Reset timer to send data immediately after reconnection
        }
    }
    else
    {
        Serial.println();
        Serial.println("WiFi Connection Failed!");
        Serial.print("Status Code: ");
        Serial.println(WiFi.status());
        Serial.println("Possible reasons:");
        Serial.println("- Wrong SSID or password");
        Serial.println("- WiFi is 5GHz (ESP8266 needs 2.4GHz)");
        Serial.println("- Signal too weak");
        Serial.println("- Router blocking connection");
    }
}

void sendDataToServer(float soilValue, float temp, float humidity, float dsTemp)
{
    if (WiFi.status() == WL_CONNECTED)
    {
        Serial.println("Preparing HTTP connection to XAMPP...");
        
        WiFiClient client; // Regular HTTP client (not secure)
        client.setTimeout(10000); // 10 second timeout
        
        HTTPClient http;
        http.setTimeout(10000); // 10 second timeout
        http.setReuse(false); // Don't reuse - start fresh each time

        // Validate and format values before sending
        Serial.println("\n=== Preparing POST Data ===");
        Serial.print("  soilValue (int): ");
        Serial.println(soilValue);
        Serial.print("  temp (float): ");
        Serial.println(temp);
        Serial.print("  humidity (float): ");
        Serial.println(humidity);
        Serial.print("  dsTemp (float): ");
        Serial.println(dsTemp);
        Serial.println("  location: nonsolar");
        
        // Ensure float values are valid numbers (not NaN)
        // soilValue is int, so no need to check isnan
        if (isnan(temp)) {
            Serial.println("  ⚠️  temp is NaN, setting to 0");
            temp = 0;
        }
        if (isnan(humidity)) {
            Serial.println("  ⚠️  humidity is NaN, setting to 0");
            humidity = 0;
        }
        if (isnan(dsTemp) || dsTemp <= -50) {
            Serial.println("  ⚠️  dsTemp is invalid, setting to 0");
            dsTemp = 0;
        }
        
        // Format POST data - ensure all values are numeric strings
        String postData = "soil=" + String(soilValue) +
                          "&temp=" + String(temp, 2) +
                          "&soil_temp=" + String(dsTemp, 2) +
                          "&humidity=" + String(humidity, 2) +
                          "&location=nonsolar";

        Serial.println("Sending data to server...");
        Serial.print("Server URL: ");
        Serial.println(serverName);
        Serial.print("POST Data: ");
        Serial.println(postData);
        Serial.print("POST Data length: ");
        Serial.println(postData.length());

        Serial.println("Attempting to connect to XAMPP server...");
        
        bool httpBeginResult = http.begin(client, serverName);
        
        if (!httpBeginResult)
        {
            Serial.println("❌ http.begin() failed!");
            Serial.println("\nDiagnostic Information:");
            Serial.print("  Device WiFi IP: ");
            Serial.println(WiFi.localIP());
            Serial.print("  Gateway: ");
            Serial.println(WiFi.gatewayIP());
            Serial.print("  Signal Strength: ");
            Serial.print(WiFi.RSSI());
            Serial.println(" dBm");
            Serial.println("\nPossible issues:");
            Serial.println("  1. XAMPP Apache is not running");
            Serial.println("  2. Wrong local IP address in serverName");
            Serial.println("  3. Computer and ESP8266 are on different networks");
            Serial.println("  4. Windows Firewall blocking port 80");
            Serial.println("  5. Server IP address changed");
            Serial.println("\nTo find your computer's IP:");
            Serial.println("  - Open CMD and type: ipconfig");
            Serial.println("  - Look for 'IPv4 Address' under your WiFi adapter");
            Serial.println("  - Update serverName in the code with that IP");
            
            http.end();
            return;
        }
        
        Serial.println("✅ HTTP connection initialized successfully");
        
        http.addHeader("Content-Type", "application/x-www-form-urlencoded");
        http.addHeader("User-Agent", "ESP8266-NonSolar-Monitor");
        
        // Send POST request
        Serial.println("Sending POST request to XAMPP...");
        unsigned long connectStart = millis();
        
        int httpResponseCode = http.POST(postData);
        
        unsigned long connectTime = millis() - connectStart;
        Serial.print("Connection attempt took: ");
        Serial.print(connectTime / 1000.0);
        Serial.println(" seconds");
        
        Serial.print("POST completed. Response code: ");
        Serial.println(httpResponseCode);
        
        String response = "";
        if (httpResponseCode > 0)
        {
            response = http.getString();
        }
        else
        {
            Serial.println("⚠️  No response received from server");
            Serial.print("Error details: ");
            Serial.println(http.errorToString(httpResponseCode));
            
            // Additional diagnostics
            Serial.println("\nTroubleshooting steps:");
            Serial.println("1. Make sure XAMPP Apache is running");
            Serial.println("2. Check if you can access: http://YOUR_IP/solarupdated/insert.php from browser");
            Serial.println("3. Verify computer and ESP8266 are on the same WiFi network");
            Serial.println("4. Check Windows Firewall - allow port 80");
            Serial.println("5. Verify the IP address in serverName is correct");
            
            // Check if client is still connected
            Serial.print("Client connected: ");
            Serial.println(client.connected() ? "YES" : "NO");
            Serial.print("Client available: ");
            Serial.println(client.available() ? "YES" : "NO");
        }

        Serial.println("----------------------------------------");
        Serial.print("HTTP Response code: ");
        Serial.println(httpResponseCode);
        Serial.print("Server response length: ");
        Serial.println(response.length());
        Serial.print("Full server response: [");
        Serial.print(response);
        Serial.println("]");
        Serial.println("----------------------------------------");

        if (httpResponseCode > 0)
        {
            if (httpResponseCode == 200)
            {
                if (response.indexOf("Error") >= 0)
                {
                    Serial.println("❌ ERROR from server:");
                    Serial.println(response);
                }
                else if (response.indexOf("Warning") >= 0)
                {
                    Serial.println("⚠️  WARNING from server:");
                    Serial.println(response);
                }
                else if (response.indexOf("successfully") >= 0)
                {
                    Serial.println("✅ Data saved successfully!");
                }
                else
                {
                    Serial.println("⚠️  Unknown response from server:");
                    Serial.println(response);
                }
            }
            else
            {
                Serial.print("❌ HTTP Error: ");
                Serial.print(httpResponseCode);
                Serial.println(" - Server returned error code");
                Serial.print("Response: ");
                Serial.println(response);
            }
        }
        else
        {
            Serial.print("❌ Connection failed! Error code: ");
            Serial.println(httpResponseCode);
            Serial.println("Possible issues:");
            Serial.println("- Server URL incorrect");
            Serial.println("- SSL certificate problem");
            Serial.println("- Network connectivity issue");
        }

        http.end();
    }
    else
    {
        Serial.println("WiFi disconnected! Can't send data.");
        Serial.println("Attempting to reconnect...");
        connectToWiFi();
    }
}
