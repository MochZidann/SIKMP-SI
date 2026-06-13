<?php
$content = file_get_contents('C:/Users/Zidan/.gemini/antigravity/brain/e696cbaf-bd10-43ba-865b-4d885ecf863d/scratch/SIKMP/app/src/main/java/com/kopdes/kopdesjajar/ui/kasir/PaymentFragment.kt');
$lines = explode("\n", $content);
for ($i = 457; $i <= 560; $i++) {
    if (isset($lines[$i - 1])) {
        echo $i . ": " . $lines[$i - 1] . "\n";
    }
}
