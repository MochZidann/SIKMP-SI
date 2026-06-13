<?php
$content = file_get_contents('C:/Users/Zidan/.gemini/antigravity/brain/e696cbaf-bd10-43ba-865b-4d885ecf863d/scratch/SIKMP/app/src/main/java/com/kopdes/kopdesjajar/ui/kasir/KasirReportsFragment.kt');
$lines = explode("\n", $content);
foreach ($lines as $idx => $line) {
    if (str_contains(strtolower($line), 'total') || str_contains(strtolower($line), 'margin') || str_contains(strtolower($line), 'laba') || str_contains(strtolower($line), 'omset') || str_contains(strtolower($line), 'penjualan') || str_contains(strtolower($line), 'kpi')) {
        echo ($idx + 1) . ": " . trim($line) . "\n";
    }
}
