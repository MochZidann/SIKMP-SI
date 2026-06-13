<?php
$content = file_get_contents('C:/Users/Zidan/.gemini/antigravity/brain/e696cbaf-bd10-43ba-865b-4d885ecf863d/scratch/SIKMP/app/src/main/java/com/kopdes/kopdesjajar/ui/DashboardActivity.kt');
$lines = explode("\n", $content);
foreach ($lines as $idx => $line) {
    if (str_contains(strtolower($line), 'menu') || str_contains(strtolower($line), 'navigation') || str_contains(strtolower($line), 'role') || str_contains(strtolower($line), 'item') || str_contains(strtolower($line), 'nav_')) {
        echo ($idx + 1) . ": " . trim($line) . "\n";
    }
}
