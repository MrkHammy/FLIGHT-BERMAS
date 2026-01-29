<?php
/**
 * Stellar Airlines - Flight Schedule Page
 * Created by: Bermas, Estella Mae E.
 * Course: 6DWEB - CYB201 - 2091
 * 
 * This page displays flight schedules using PHP DateTime functions
 * with card layout for International and Domestic flights.
 */

// ============================================
// FLIGHT DATA ARRAY
// ============================================

$flights = [
    // INTERNATIONAL FLIGHTS (5 flights with different timezones)
    'international' => [
        [
            'flightNo' => 'SA 1001',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Tokyo',
            'destCode' => 'NRT',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Tokyo',
            'dep' => '2026-01-30 08:00:00',
            'duration' => 240, // 4 hours
            'originImg' => 'manila.png',
            'destImg' => 'osaka.png',
            'status' => 'On Time'
        ],
        [
            'flightNo' => 'SA 1002',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Singapore',
            'destCode' => 'SIN',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Singapore',
            'dep' => '2026-01-30 10:30:00',
            'duration' => 210, // 3.5 hours
            'originImg' => 'manila.png',
            'destImg' => 'singapore.png',
            'status' => 'Boarding'
        ],
        [
            'flightNo' => 'SA 1003',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Seoul',
            'destCode' => 'ICN',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Seoul',
            'dep' => '2026-01-30 14:00:00',
            'duration' => 270, // 4.5 hours
            'originImg' => 'manila.png',
            'destImg' => 'seoul.png',
            'status' => 'On Time'
        ],
        [
            'flightNo' => 'SA 1004',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Hong Kong',
            'destCode' => 'HKG',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Hong_Kong',
            'dep' => '2026-01-30 16:45:00',
            'duration' => 120, // 2 hours
            'originImg' => 'manila.png',
            'destImg' => 'hongkong.png',
            'status' => 'Departed'
        ],
        [
            'flightNo' => 'SA 1005',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Sydney',
            'destCode' => 'SYD',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Australia/Sydney',
            'dep' => '2026-01-30 22:00:00',
            'duration' => 480, // 8 hours
            'originImg' => 'manila.png',
            'destImg' => 'sydney.png',
            'status' => 'On Time'
        ]
    ],
    
    // DOMESTIC FLIGHTS (5 flights - all Asia/Manila timezone)
    'domestic' => [
        [
            'flightNo' => 'SA 2001',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Cebu',
            'destCode' => 'CEB',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Manila',
            'dep' => '2026-01-30 06:00:00',
            'duration' => 75, // 1 hour 15 mins
            'originImg' => 'manila.png',
            'destImg' => 'cebu.png',
            'status' => 'On Time'
        ],
        [
            'flightNo' => 'SA 2002',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Davao',
            'destCode' => 'DVO',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Manila',
            'dep' => '2026-01-30 09:30:00',
            'duration' => 105, // 1 hour 45 mins
            'originImg' => 'manila.png',
            'destImg' => 'davao.png',
            'status' => 'Boarding'
        ],
        [
            'flightNo' => 'SA 2003',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Iloilo',
            'destCode' => 'ILO',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Manila',
            'dep' => '2026-01-30 12:15:00',
            'duration' => 65, // 1 hour 5 mins
            'originImg' => 'manila.png',
            'destImg' => 'iloilo.png',
            'status' => 'On Time'
        ],
        [
            'flightNo' => 'SA 2004',
            'airline' => 'Stellar Airlines',
            'origin' => 'Manila',
            'originCode' => 'MNL',
            'destination' => 'Cagayan de Oro',
            'destCode' => 'CGY',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Manila',
            'dep' => '2026-01-30 15:00:00',
            'duration' => 95, // 1 hour 35 mins
            'originImg' => 'manila.png',
            'destImg' => 'cagayandeoro.png',
            'status' => 'On Time'
        ],
        [
            'flightNo' => 'SA 2005',
            'airline' => 'Stellar Airlines',
            'origin' => 'Clark',
            'originCode' => 'CRK',
            'destination' => 'Batanes',
            'destCode' => 'BSO',
            'originTZ' => 'Asia/Manila',
            'destTZ' => 'Asia/Manila',
            'dep' => '2026-01-30 18:30:00',
            'duration' => 90, // 1 hour 30 mins
            'originImg' => 'clark.png',
            'destImg' => 'batanes.png',
            'status' => 'Departed'
        ]
    ]
];

// ============================================
// FUNCTION TO CALCULATE FLIGHT TIMES
// ============================================

/**
 * Calculate arrival time and duration using PHP DateTime functions
 * 
 * @param string $depTime - Departure time string
 * @param int $durationMins - Duration in minutes
 * @param string $originTZ - Origin timezone
 * @param string $destTZ - Destination timezone
 * @return array - Array containing formatted times and duration
 */
function calculateFlightTimes($depTime, $durationMins, $originTZ, $destTZ) {
    // Create DateTime object for departure with origin timezone
    $departure = new DateTime($depTime, new DateTimeZone($originTZ));
    
    // Create a copy for arrival calculation
    $arrival = clone $departure;
    
    // Use DateInterval to add duration
    $interval = new DateInterval('PT' . $durationMins . 'M');
    $arrival->add($interval);
    
    // Convert arrival to destination timezone
    $arrival->setTimezone(new DateTimeZone($destTZ));
    
    // Calculate duration using diff()
    $depForDiff = new DateTime($depTime, new DateTimeZone($originTZ));
    $arrForDiff = clone $depForDiff;
    $arrForDiff->add($interval);
    $duration = $depForDiff->diff($arrForDiff);
    
    // Format duration string
    $durationStr = '';
    if ($duration->h > 0) {
        $durationStr .= $duration->h . 'h ';
    }
    if ($duration->i > 0) {
        $durationStr .= $duration->i . 'm';
    }
    
    return [
        'depDate' => $departure->format('D, M d, Y'),
        'depTime' => $departure->format('h:i A'),
        'arrDate' => $arrival->format('D, M d, Y'),
        'arrTime' => $arrival->format('h:i A'),
        'duration' => trim($durationStr),
        'durationHours' => $duration->h,
        'durationMins' => $duration->i
    ];
}

/**
 * Get status CSS class based on flight status
 * 
 * @param string $status - Flight status
 * @return string - CSS class name
 */
function getStatusClass($status) {
    switch ($status) {
        case 'On Time':
            return 'status-ontime';
        case 'Boarding':
            return 'status-boarding';
        case 'Departed':
            return 'status-departed';
        default:
            return 'status-ontime';
    }
}

// ============================================
// INCLUDE HEADER
// ============================================
include 'includes/header.php';
?>

    <main>
        <!-- ============================================ -->
        <!-- INTERNATIONAL FLIGHTS SECTION -->
        <!-- ============================================ -->
        <section class="flights-section">
            <div class="section-title">
                <h2>🌍 International Flights</h2>
                <p class="subtitle">Connecting Manila to the World</p>
            </div>
            
            <div class="flights-container">
                <?php foreach ($flights['international'] as $flight): 
                    // Calculate times using PHP DateTime functions
                    $times = calculateFlightTimes(
                        $flight['dep'], 
                        $flight['duration'], 
                        $flight['originTZ'], 
                        $flight['destTZ']
                    );
                ?>
                <div class="flight-card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <div class="flight-info">
                            <span class="flight-number"><?php echo htmlspecialchars($flight['flightNo']); ?></span>
                            <span class="airline-name"><?php echo htmlspecialchars($flight['airline']); ?></span>
                        </div>
                        <span class="flight-status <?php echo getStatusClass($flight['status']); ?>">
                            <?php echo htmlspecialchars($flight['status']); ?>
                        </span>
                    </div>
                    
                    <!-- Card Body - Route Display -->
                    <div class="card-body">
                        <!-- FROM Section (Left) -->
                        <div class="location-section from">
                            <img src="img/<?php echo htmlspecialchars($flight['originImg']); ?>" 
                                 alt="<?php echo htmlspecialchars($flight['origin']); ?>" 
                                 class="location-image">
                            <div class="airport-code"><?php echo htmlspecialchars($flight['originCode']); ?></div>
                            <div class="city-name"><?php echo htmlspecialchars($flight['origin']); ?></div>
                            <div class="date-display"><?php echo $times['depDate']; ?></div>
                            <div class="time-display"><?php echo $times['depTime']; ?></div>
                            <span class="timezone-label"><?php echo htmlspecialchars($flight['originTZ']); ?></span>
                        </div>
                        
                        <!-- Arrow Section (Middle) -->
                        <div class="arrow-section">
                            <span class="arrow-icon">→</span>
                            <div class="duration-badge">
                                ✈️ <?php echo $times['duration']; ?>
                            </div>
                            <span class="duration-label">Flight Duration</span>
                        </div>
                        
                        <!-- TO Section (Right) -->
                        <div class="location-section to">
                            <img src="img/<?php echo htmlspecialchars($flight['destImg']); ?>" 
                                 alt="<?php echo htmlspecialchars($flight['destination']); ?>" 
                                 class="location-image">
                            <div class="airport-code"><?php echo htmlspecialchars($flight['destCode']); ?></div>
                            <div class="city-name"><?php echo htmlspecialchars($flight['destination']); ?></div>
                            <div class="date-display"><?php echo $times['arrDate']; ?></div>
                            <div class="time-display"><?php echo $times['arrTime']; ?></div>
                            <span class="timezone-label"><?php echo htmlspecialchars($flight['destTZ']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- ============================================ -->
        <!-- DOMESTIC FLIGHTS SECTION -->
        <!-- ============================================ -->
        <section class="flights-section">
            <div class="section-title">
                <h2>🇵🇭 Domestic Flights</h2>
                <p class="subtitle">Explore the Beautiful Philippines</p>
            </div>
            
            <div class="flights-container">
                <?php foreach ($flights['domestic'] as $flight): 
                    // Calculate times using PHP DateTime functions
                    $times = calculateFlightTimes(
                        $flight['dep'], 
                        $flight['duration'], 
                        $flight['originTZ'], 
                        $flight['destTZ']
                    );
                ?>
                <div class="flight-card">
                    <!-- Card Header -->
                    <div class="card-header">
                        <div class="flight-info">
                            <span class="flight-number"><?php echo htmlspecialchars($flight['flightNo']); ?></span>
                            <span class="airline-name"><?php echo htmlspecialchars($flight['airline']); ?></span>
                        </div>
                        <span class="flight-status <?php echo getStatusClass($flight['status']); ?>">
                            <?php echo htmlspecialchars($flight['status']); ?>
                        </span>
                    </div>
                    
                    <!-- Card Body - Route Display -->
                    <div class="card-body">
                        <!-- FROM Section (Left) -->
                        <div class="location-section from">
                            <img src="img/<?php echo htmlspecialchars($flight['originImg']); ?>" 
                                 alt="<?php echo htmlspecialchars($flight['origin']); ?>" 
                                 class="location-image">
                            <div class="airport-code"><?php echo htmlspecialchars($flight['originCode']); ?></div>
                            <div class="city-name"><?php echo htmlspecialchars($flight['origin']); ?></div>
                            <div class="date-display"><?php echo $times['depDate']; ?></div>
                            <div class="time-display"><?php echo $times['depTime']; ?></div>
                            <span class="timezone-label"><?php echo htmlspecialchars($flight['originTZ']); ?></span>
                        </div>
                        
                        <!-- Arrow Section (Middle) -->
                        <div class="arrow-section">
                            <span class="arrow-icon">→</span>
                            <div class="duration-badge">
                                ✈️ <?php echo $times['duration']; ?>
                            </div>
                            <span class="duration-label">Flight Duration</span>
                        </div>
                        
                        <!-- TO Section (Right) -->
                        <div class="location-section to">
                            <img src="img/<?php echo htmlspecialchars($flight['destImg']); ?>" 
                                 alt="<?php echo htmlspecialchars($flight['destination']); ?>" 
                                 class="location-image">
                            <div class="airport-code"><?php echo htmlspecialchars($flight['destCode']); ?></div>
                            <div class="city-name"><?php echo htmlspecialchars($flight['destination']); ?></div>
                            <div class="date-display"><?php echo $times['arrDate']; ?></div>
                            <div class="time-display"><?php echo $times['arrTime']; ?></div>
                            <span class="timezone-label"><?php echo htmlspecialchars($flight['destTZ']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        
        <!-- ============================================ -->
        <!-- OTHER TIMEZONES SECTION -->
        <!-- ============================================ -->
        <section class="timezones-section">
            <h3>🕐 Other Timezones Around the World</h3>
            <div class="timezone-cards">
                <?php
                // Array of timezones to display
                $worldTimezones = [
                    ['city' => 'Tokyo', 'tz' => 'Asia/Tokyo'],
                    ['city' => 'Singapore', 'tz' => 'Asia/Singapore'],
                    ['city' => 'Sydney', 'tz' => 'Australia/Sydney'],
                    ['city' => 'Dubai', 'tz' => 'Asia/Dubai'],
                    ['city' => 'London', 'tz' => 'Europe/London'],
                    ['city' => 'New York', 'tz' => 'America/New_York']
                ];
                
                foreach ($worldTimezones as $zone):
                    // Create DateTime with specific timezone
                    $tzTime = new DateTime('now', new DateTimeZone($zone['tz']));
                ?>
                <div class="timezone-card">
                    <div class="city"><?php echo htmlspecialchars($zone['city']); ?></div>
                    <div class="tz-name"><?php echo htmlspecialchars($zone['tz']); ?></div>
                    <div class="tz-time"><?php echo $tzTime->format('h:i A'); ?></div>
                    <div class="tz-date"><?php echo $tzTime->format('D, M d'); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        
    </main>

<?php
// ============================================
// INCLUDE FOOTER
// ============================================
include 'includes/footer.php';
?>
