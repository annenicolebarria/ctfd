<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soil Collection Simulator (6am-11pm Logic)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .log-entry {
            margin-bottom: 4px;
            padding: 4px;
            border-radius: 4px;
            font-size: 0.85rem;
        }

        .log-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .log-skip {
            background-color: #ffedd5;
            color: #9a3412;
        }

        .log-wait {
            background-color: #bfdbfe;
            color: #1e40af;
        }

        .log-error {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body class="bg-gray-50 p-6 md:p-10 flex flex-col min-h-screen">

    <h1 class="text-3xl font-bold text-blue-800 mb-6 border-b pb-2">Sensor Collection Logic Simulator</h1>
    <p class="mb-4 text-gray-600">This simulates the 10-minute interval, 6 AM to 11 PM schedule, and heavy rain pause
        logic.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Control Panel -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 col-span-1">
            <h2 class="text-xl font-semibold mb-4 text-blue-700">Controls & Status</h2>

            <div class="mb-4">
                <label for="timeControl" class="block text-sm font-medium text-gray-700 mb-1">Simulated Time
                    (HH:MM):</label>
                <input type="time" id="timeControl" value="06:00"
                    class="w-full p-2 border border-gray-300 rounded-lg text-lg font-mono">
            </div>

            <div class="mb-4">
                <label for="rainStatus" class="block text-sm font-medium text-gray-700 mb-1">Simulate Rain
                    Condition:</label>
                <select id="rainStatus" class="w-full p-2 border border-gray-300 rounded-lg">
                    <option value="none">☀️ No Rain</option>
                    <option value="light">🌧️ Light Rain</option>
                    <option value="heavy">⛈️ Heavy Rain (Triggers Stop/Wait)</option>
                </select>
            </div>

            <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                <div class="text-sm font-medium text-blue-800 mb-1">Current Collection Status:</div>
                <div id="collectionStatus" class="text-lg font-bold text-blue-900">Waiting for 6 AM...</div>
            </div>

            <div class="mb-4 p-3 bg-yellow-50 rounded-lg">
                <div class="text-sm font-medium text-yellow-800 mb-1">Next Collection Check:</div>
                <div id="nextCheckTime" class="text-lg font-bold text-yellow-700">--</div>
            </div>

            <button id="stepButton"
                class="w-full py-2 bg-indigo-600 text-white font-bold rounded-lg shadow hover:bg-indigo-700 transition duration-150">
                ⏩ Run 10-Second Step (1 simulated minute)
            </button>
        </div>

        <!-- Sensor Data Output -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200 col-span-2">
            <h2 class="text-xl font-semibold mb-4 text-blue-700">Simulated Sensor Readings (Latest)</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-100 p-3 rounded-lg"><span class="font-medium text-gray-600">Soil Moisture
                        (%):</span> <strong id="simMoisture" class="text-green-600">--</strong></div>
                <div class="bg-gray-100 p-3 rounded-lg"><span class="font-medium text-gray-600">Soil Temp (°C):</span>
                    <strong id="simSoilTemp" class="text-orange-600">--</strong></div>
                <div class="bg-gray-100 p-3 rounded-lg"><span class="font-medium text-gray-600">Humidity (%):</span>
                    <strong id="simHumidity" class="text-blue-600">--</strong></div>
                <div class="bg-gray-100 p-3 rounded-lg"><span class="font-medium text-gray-600">Air Temp (°C):</span>
                    <strong id="simAirTemp" class="text-red-600">--</strong></div>
                <div class="col-span-2 bg-red-100 p-3 rounded-lg text-red-800 font-bold" id="rainWaitDisplay"
                    style="display: none;">
                    ☔️ HEAVY RAIN DETECTED. SKIPPING COLLECTION. Waiting period active.
                </div>
            </div>

            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Simulated Server Post Data:</h3>
                <div class="bg-gray-800 p-3 rounded-lg text-white font-mono text-xs overflow-x-auto"
                    id="serverPostData">No data sent yet.</div>
            </div>
        </div>
    </div>

    <!-- Log Area -->
    <div class="flex-1 bg-white p-6 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-xl font-semibold mb-4 text-blue-700">Event Log (10 sec interval = 1 simulated minute)</h2>
        <div id="eventLog" class="h-64 overflow-y-scroll bg-gray-100 p-3 rounded-lg text-gray-800">
        </div>
    </div>

    <script>
        // --- SIMULATION CONSTANTS (Based on client's requirements) ---
        const COLLECTION_INTERVAL_MINS = 10;
        const SIMULATION_STEP_SECONDS = 10; // 10 seconds of real time = 1 simulated minute
        const RAIN_WAIT_MIN_MINS = 5;
        const RAIN_WAIT_MAX_MINS = 30; // Random delay
        const COLLECTION_START_HOUR = 6; // 6 AM
        const COLLECTION_END_HOUR = 23; // 11 PM (23:00)

        // --- GLOBAL STATE ---
        let currentTime = new Date();
        let lastCollectionTime = -Infinity; // Simulate collection allowed at start
        let rainWaitEndTime = 0;
        let rainWaitDuration = 0; // The calculated random wait time

        const timeControl = document.getElementById('timeControl');
        const rainStatusSelect = document.getElementById('rainStatus');
        const eventLog = document.getElementById('eventLog');
        const collectionStatus = document.getElementById('collectionStatus');
        const nextCheckTime = document.getElementById('nextCheckTime');
        const rainWaitDisplay = document.getElementById('rainWaitDisplay');
        const stepButton = document.getElementById('stepButton');

        // --- HELPER FUNCTIONS ---

        function log(message, type = 'default') {
            const entry = document.createElement('div');
            entry.className = `log-entry ${type === 'success' ? 'log-success' : type === 'skip' ? 'log-skip' : type === 'wait' ? 'log-wait' : type === 'error' ? 'log-error' : 'bg-gray-200'}`;
            entry.innerHTML = `[${formatTime(currentTime)}] ${message}`;
            eventLog.prepend(entry);
            // Limit log entries
            while (eventLog.children.length > 50) {
                eventLog.removeChild(eventLog.lastChild);
            }
        }

        function formatTime(date) {
            const h = date.getHours();
            const m = date.getMinutes();
            const s = date.getSeconds();
            return `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
        }

        function parseTime(timeString) {
            const [hours, minutes] = timeString.split(':').map(Number);
            const date = new Date(currentTime); // Use current date for context
            date.setHours(hours, minutes, 0, 0);
            return date;
        }

        function simulateSensorReading() {
            // Simulate realistic data based on typical Philippine environment
            const moisture = (Math.random() * 40) + 30; // 30-70% moisture (Good range)
            const soilTemp = (Math.random() * 10) + 25; // 25-35°C
            const humidity = (Math.random() * 20) + 65; // 65-85%
            const airTemp = (Math.random() * 10) + 28; // 28-38°C

            return {
                soil: moisture.toFixed(1),
                soil_temp: soilTemp.toFixed(2),
                humidity: humidity.toFixed(1),
                temp: airTemp.toFixed(1),
                location: 'solar'
            };
        }

        function updateUI(data, isPost) {
            document.getElementById('simMoisture').textContent = `${data.soil}%`;
            document.getElementById('simSoilTemp').textContent = `${data.soil_temp}°C`;
            document.getElementById('simHumidity').textContent = `${data.humidity}%`;
            document.getElementById('simAirTemp').textContent = `${data.temp}°C`;

            if (isPost) {
                const postData = `soil=${data.soil}&temp=${data.temp}&soil_temp=${data.soil_temp}&humidity=${data.humidity}&location=${data.location}`;
                document.getElementById('serverPostData').textContent = postData;
            } else {
                document.getElementById('serverPostData').textContent = "Skipped posting to server.";
            }
        }

        function isHeavyRain() {
            return rainStatusSelect.value === 'heavy';
        }

        function checkRainWait() {
            const isWaiting = currentTime.getTime() < rainWaitEndTime;
            rainWaitDisplay.style.display = isWaiting ? 'block' : 'none';
            return isWaiting;
        }

        function checkCollectionWindow() {
            const hour = currentTime.getHours();
            return hour >= COLLECTION_START_HOUR && hour < COLLECTION_END_HOUR;
        }

        function checkInterval() {
            // Check if 10 minutes (in milliseconds) have passed
            return currentTime.getTime() - lastCollectionTime >= (COLLECTION_INTERVAL_MINS * 60 * 1000);
        }

        function getNextCollectionTime() {
            if (!checkCollectionWindow()) {
                // If outside window, next check is at 6 AM tomorrow
                const nextDay = new Date(currentTime);
                nextDay.setDate(nextDay.getDate() + 1);
                nextDay.setHours(COLLECTION_START_HOUR, 0, 0, 0);
                return nextDay;
            }

            if (checkRainWait()) {
                // If waiting for rain to stop, next collection time is the end of the wait period
                return new Date(rainWaitEndTime);
            }

            // Otherwise, calculate the next 10-minute interval
            return new Date(lastCollectionTime + (COLLECTION_INTERVAL_MINS * 60 * 1000));
        }


        // --- MAIN SIMULATION LOOP ---
        function runSimulationStep() {
            stepButton.disabled = true;

            // 1. Check current state and rules
            const isRainDelayActive = checkRainWait();
            const inWindow = checkCollectionWindow();
            const intervalPassed = checkInterval();
            const isHeavy = isHeavyRain();

            let statusMessage = "Checking...";
            let logType = 'default';
            let shouldCollect = false;

            if (!inWindow) {
                statusMessage = "❌ Outside Collection Window (11 PM - 5:59 AM)";
                log("Collection skipped: Outside 6 AM - 11 PM window.", 'skip');
            } else if (isHeavy) {
                // RULE: If heavy rain detected, set a new rain wait period
                if (!isRainDelayActive) {
                    // Start new wait period
                    rainWaitDuration = Math.floor(Math.random() * (RAIN_WAIT_MAX_MINS - RAIN_WAIT_MIN_MINS + 1)) + RAIN_WAIT_MIN_MINS;
                    rainWaitEndTime = currentTime.getTime() + (rainWaitDuration * 60 * 1000);

                    statusMessage = `☔️ Heavy Rain: Waiting ${rainWaitDuration} mins.`;
                    log(`Heavy rain detected. **STOPPING COLLECTION**. Wait set for ${rainWaitDuration} mins.`, 'error');
                } else {
                    // Already waiting, just log
                    const minutesLeft = Math.ceil((rainWaitEndTime - currentTime.getTime()) / (60 * 1000));
                    statusMessage = `☔️ Heavy Rain: Waiting ${minutesLeft} mins left.`;
                    log(`Still raining heavily. Waiting period extended/maintained.`, 'error');
                }

            } else if (isRainDelayActive) {
                // RULE: Not raining heavily anymore, but still inside mandatory wait period
                const minutesLeft = Math.ceil((rainWaitEndTime - currentTime.getTime()) / (60 * 1000));
                statusMessage = `⏳ Post-Rain Wait: ${minutesLeft} mins left.`;
                log(`Rain stopped, but waiting for soil stabilization (${minutesLeft} mins left).`, 'wait');
            } else if (intervalPassed) {
                // RULE: Interval passed, no rain wait, in window -> COLLECT
                shouldCollect = true;
                statusMessage = "✅ Collecting Data Now (10 min interval met).";
                log(`**Data Collected and Sent to Server.**`, 'success');
                logType = 'success';
            } else {
                // RULE: Must wait for interval
                const nextTime = new Date(lastCollectionTime + (COLLECTION_INTERVAL_MINS * 60 * 1000));
                const minutesToWait = Math.ceil((nextTime.getTime() - currentTime.getTime()) / (60 * 1000));
                statusMessage = `⌛ Waiting for interval (${minutesToWait} mins left).`;
                log("Skipped: Interval not yet met.", 'skip');
                logType = 'skip';
            }

            // 2. Perform Collection/Update State
            const sensorData = simulateSensorReading();
            updateUI(sensorData, shouldCollect);

            if (shouldCollect) {
                lastCollectionTime = currentTime.getTime();
                // If this was the first collection after a rain wait, clear the wait status
                rainWaitEndTime = 0;
            }

            // 3. Increment Time (Simulate 1 minute forward)
            currentTime.setMinutes(currentTime.getMinutes() + 1);

            // 4. Update UI time and status indicators
            timeControl.value = currentTime.toTimeString().substring(0, 5);
            collectionStatus.textContent = statusMessage;

            // Calculate next check time display
            const nextCheck = getNextCollectionTime();
            nextCheckTime.textContent = nextCheck.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', second: '2-digit' });

            stepButton.disabled = false;
        }

        // --- EVENT LISTENERS AND INITIALIZATION ---

        // Initialize current time based on input control
        function initializeTime() {
            const [h, m] = timeControl.value.split(':').map(Number);
            const now = new Date();
            now.setHours(h, m, 0, 0);
            currentTime = now;
            lastCollectionTime = currentTime.getTime() - (COLLECTION_INTERVAL_MINS * 60 * 1000); // Allow first collection immediately
            rainWaitEndTime = 0;
            updateUI(simulateSensorReading(), false);
        }

        // Handle manual time change
        timeControl.addEventListener('change', (e) => {
            initializeTime();
            eventLog.innerHTML = '';
            log(`Simulation time set to ${e.target.value}.`, 'default');
            runSimulationStep(); // Run one check immediately
        });

        rainStatusSelect.addEventListener('change', () => {
            log(`Rain status manually changed to: ${rainStatusSelect.options[rainStatusSelect.selectedIndex].text}`, 'default');
        });

        stepButton.addEventListener('click', runSimulationStep);

        // Auto-run every 10 seconds (for testing the simulation rules fast)
        // setInterval(runSimulationStep, 10000); 

        initializeTime();
        log("Simulator ready. Initializing state.", 'default');
        runSimulationStep();

    </script>

</body>

</html>