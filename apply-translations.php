<?php
// PHP script to apply translations to index.php
// Run this from the command line: php apply-translations.php

$filePath = 'index.php';
$content = file_get_contents($filePath);

$replacements = [
    // Hero Section
    'Master every corner<br>with <span class="highlight">data</span>' => '<?= __("hero_title") ?>',
    'Professional Motorcycle Datalogger' => '<?= __("hero_tagline") ?>',
    'Track, analyze, and improve your performance with real-time telemetry from every session. Learn more about our' => '<?= __("hero_description") ?>',
    'complete data logging capabilities' => '<?= __("hero_link_data") ?>',
    'companion app' => '<?= __("hero_link_app") ?>',
    'Learn More' => '<?= __("hero_cta_learn") ?>',
    'Register your interest' => '<?= __("hero_cta_register") ?>',
    'The Product' => '<?= __("hero_cta_product") ?>',

    // Stats Bar
    'Timing Accuracy' => '<?= __("timing_accuracy") ?>',
    'Data Sampling' => '<?= __("data_sampling") ?>',
    'Battery Life' => '<?= __("battery_life_stats") ?>',
    'IMU Sensor' => '<?= __("imu_sensor") ?>',

    // Product Showcase
    'THE PRODUCT' => '<?= __("the_product") ?>',
    'Meet the OnaTrack Datalogger' => '<?= __("meet_onatrack") ?>',
    'A professional-grade data acquisition device designed specifically for motorcycle track enthusiasts. Compact, rugged, and packed with cutting-edge sensors.' => '<?= __("product_description") ?>',
    'High-precision GPS & 9-axis IMU' => '<?= __("feature_high_precision_gps") ?>',
    '12+ hours battery life' => '<?= __("feature_battery_life") ?>',
    'Wireless Bluetooth connectivity' => '<?= __("feature_wireless") ?>',
    'Pre-order Now - 15% Off' => '<?= __("product_cta_preorder") ?>',
    'Add to cart' => '<?= __("product_cta_shop") ?>',

    // App Showcase
    'Your data, beautifully presented' => '<?= __("app_title") ?>',
    'The OnaTrack companion app transforms raw telemetry into actionable insights. Analyze every aspect of your performance with intuitive visualizations and detailed breakdowns.' => '<?= __("app_description") ?>',
    'THE APP' => '<?= __("app_feature_label") ?>',
    'Track analysis made simple' => '<?= __("app_feature_title") ?>',
    'Connect wirelessly to your OnaTrack device and dive deep into your session data. Compare laps, study racing lines, and identify areas for improvement with professional-grade analysis tools.' => '<?= __("app_feature_desc") ?>',
    'Real-time session monitoring' => '<?= __("app_feature_monitoring") ?>',
    'Detailed lap comparison tools' => '<?= __("app_feature_comparison") ?>',
    'Interactive track maps with telemetry overlay' => '<?= __("app_feature_maps") ?>',
    'Share and compare with friends' => '<?= __("app_feature_share") ?>',
    'Explore the interface' => '<?= __("app_gallery_title") ?>',
    'Navigate through the app screens' => '<?= __("app_gallery_subtitle") ?>',
    'Session Dashboard' => '<?= __("app_screenshot_dashboard") ?>',
    'Lap Time Analysis' => '<?= __("app_screenshot_lap") ?>',
    'Track Map Overlay' => '<?= __("app_screenshot_track") ?>',
    'Telemetry Data' => '<?= __("app_screenshot_telemetry") ?>',

    // Features Section
    'Everything you need to improve' => '<?= __("features_title") ?>',
    'Comprehensive data from every session to shave seconds off your lap times' => '<?= __("features_subtitle") ?>',
    'Lap Times' => '<?= __("feature_lap_times_title") ?>',
    'Precise lap timing with sector splits to identify where you gain or lose time on track.' => '<?= __("feature_lap_times_desc") ?>',
    'Speed Tracking' => '<?= __("feature_speed_title") ?>',
    'Monitor current, average, and maximum speeds throughout your session with detailed analytics.' => '<?= __("feature_speed_desc") ?>',
    'G-Force Analysis' => '<?= __("feature_gforce_title") ?>',
    'Measure acceleration, braking, and cornering forces to understand your riding dynamics.' => '<?= __("feature_gforce_desc") ?>',
    'Lean Angles' => '<?= __("feature_lean_title") ?>',
    'Track your lean angles in real-time to push your limits safely and consistently.' => '<?= __("feature_lean_desc") ?>',
    'Performance Trends' => '<?= __("feature_trends_title") ?>',
    'Visualize your progress over time with comprehensive session comparisons and insights.' => '<?= __("feature_trends_desc") ?>',
    'Live Telemetry' => '<?= __("feature_live_title") ?>',
    'Access real-time data during your session for immediate feedback and adjustments.' => '<?= __("feature_live_desc") ?>',

    // Performance Section
    'Data-driven performance insights' => '<?= __("performance_title") ?>',
    'Every millisecond counts on the track. OnaTrack provides professional-grade telemetry that helps you understand exactly where you can improve.' => '<?= __("performance_desc1") ?>',
    'GPS-based timing accurate to 0.01 seconds with automatic lap detection and sector splits. Compare sessions, analyze racing lines, and identify braking points with detailed visualizations.' => '<?= __("performance_desc2") ?>',
    'Best Lap' => '<?= __("best_lap") ?>',
    'Max Speed' => '<?= __("max_speed") ?>',
    'Max G-Force' => '<?= __("max_gforce") ?>',

    // Testimonials
    'What riders say about OnaTrack' => '<?= __("testimonials_title") ?>',
    'Real feedback from track day enthusiasts' => '<?= __("testimonials_subtitle") ?>',

    // Data Showcase
    'Complete data logging capabilities' => '<?= __("data_title") ?>',
    'Professional-grade sensors capturing every aspect of your performance' => '<?= __("data_subtitle") ?>',

    // Data category titles
    'Timing & Position' => '<?= __("data_timing_title") ?>',
    'Speed & Acceleration' => '<?= __("data_speed_title") ?>',
    'G-Forces & Dynamics' => '<?= __("data_gforce_title") ?>',
    'Lean Angle & Orientation' => '<?= __("data_lean_title") ?>',
    'Analysis & Insights' => '<?= __("data_analysis_title") ?>',
    'Technical Specifications' => '<?= __("data_tech_title") ?>',

    // Data items - Timing & Position
    'GPS-based lap timing (0.01s accuracy)' => '<?= __("data_timing_gps") ?>',
    'Automatic lap detection' => '<?= __("data_timing_auto_lap") ?>',
    'Sector splits and analysis' => '<?= __("data_timing_sector") ?>',
    'Racing line tracking' => '<?= __("data_timing_racing_line") ?>',
    'Track position mapping' => '<?= __("data_timing_track_map") ?>',
    'GPS coordinates logging' => '<?= __("data_timing_coordinates") ?>',

    // Data items - Speed & Acceleration
    'Real-time speed monitoring' => '<?= __("data_speed_realtime") ?>',
    'Maximum speed per lap/session' => '<?= __("data_speed_max_lap") ?>',
    'Average speed calculations' => '<?= __("data_speed_average") ?>',
    'Acceleration metrics' => '<?= __("data_speed_accel") ?>',
    'Deceleration analysis' => '<?= __("data_speed_decel") ?>',
    'Speed through corners' => '<?= __("data_speed_corners") ?>',

    // Data items - G-Forces & Dynamics
    'Longitudinal G-forces' => '<?= __("data_gforce_longitudinal") ?>',
    'Lateral G-forces (cornering)' => '<?= __("data_gforce_lateral") ?>',
    'Combined G-force analysis' => '<?= __("data_gforce_combined") ?>',
    'Braking force measurement' => '<?= __("data_gforce_braking") ?>',
    'Cornering force tracking' => '<?= __("data_gforce_cornering") ?>',
    'G-force heat maps' => '<?= __("data_gforce_heatmap") ?>',

    // Data items - Lean Angle & Orientation
    'Real-time lean angle' => '<?= __("data_lean_realtime") ?>',
    'Maximum lean per corner' => '<?= __("data_lean_max_corner") ?>',
    'Left/right distribution' => '<?= __("data_lean_distribution") ?>',
    'Lean angle progression' => '<?= __("data_lean_progression") ?>',
    'Body position insights' => '<?= __("data_lean_position") ?>',
    'Gyroscope data logging' => '<?= __("data_lean_gyro") ?>',

    // Data items - Analysis & Insights
    'Session-to-session comparison' => '<?= __("data_analysis_session") ?>',
    'Best lap analysis' => '<?= __("data_analysis_best_lap") ?>',
    'Sector time comparison' => '<?= __("data_analysis_sector") ?>',
    'Performance trend tracking' => '<?= __("data_analysis_trends") ?>',
    'Braking point identification' => '<?= __("data_analysis_braking") ?>',
    'Corner entry/exit speed analysis' => '<?= __("data_analysis_corner_speed") ?>',

    // Data items - Technical Specifications
    '100 Hz logging' => '<?= __("data_tech_logging") ?>',
    '20 hours battery life' => '<?= __("data_tech_battery") ?>',
    'USB C (no fast charge)' => '<?= __("data_tech_charging") ?>',
    'Connectivity: WiFi/BLE' => '<?= __("data_tech_connectivity") ?>',

    // Steps Section
    'Simple setup, powerful results' => '<?= __("steps_title") ?>',
    'Get started in minutes and start improving immediately' => '<?= __("steps_subtitle") ?>',
    'Mount & Connect' => '<?= __("step1_title") ?>',
    'Securely mount OnaTrack to your motorcycle and connect via Bluetooth to your smartphone.' => '<?= __("step1_desc") ?>',
    'Hit the Track' => '<?= __("step2_title") ?>',
    'Start your session and let OnaTrack automatically record all your data in real-time.' => '<?= __("step2_desc") ?>',
    'Analyze & Improve' => '<?= __("step3_title") ?>',
    'Review detailed insights, compare laps, and identify areas for improvement after your session.' => '<?= __("step3_desc") ?>',

    // FAQ Section
    'Frequently Asked Questions' => '<?= __("faq_title") ?>',
    'Everything you need to know about OnaTrack' => '<?= __("faq_subtitle") ?>',
    'What motorcycles is OnaTrack compatible with?' => '<?= __("faq_q1") ?>',
    'How accurate is the GPS timing?' => '<?= __("faq_q2") ?>',
    'How long does the battery last?' => '<?= __("faq_q3") ?>',
    'Can I use OnaTrack in the rain?' => '<?= __("faq_q4") ?>',
    'Do I need my phone during track sessions?' => '<?= __("faq_q5") ?>',
    'What tracks does OnaTrack support?' => '<?= __("faq_q6") ?>',
    'Can I compare my data with friends?' => '<?= __("faq_q7") ?>',
    'When will OnaTrack be available?' => '<?= __("faq_q8") ?>',

    // CTA Form
    'Be the first to know' => '<?= __("cta_title") ?>',
    'Register now and receive <span style="color: #22d3ee; font-weight: 700;">15% discount</span> when we go live' => '<?= __("cta_description") ?>',
];

// Only replace in the body content (after <main id="main">)
// This avoids replacing text in meta tags and JSON-LD
$mainPos = strpos($content, '<main id="main">');
if ($mainPos !== false) {
    $beforeMain = substr($content, 0, $mainPos);
    $afterMain = substr($content, $mainPos);
    
    foreach ($replacements as $search => $replace) {
        $afterMain = str_replace($search, $replace, $afterMain);
    }
    
    $content = $beforeMain . $afterMain;
} else {
    foreach ($replacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
    }
}

file_put_contents($filePath, $content);
echo "index.php has been updated with translation function calls!\n";
?>