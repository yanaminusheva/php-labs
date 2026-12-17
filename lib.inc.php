<?php
function drawTable($cols, $rows, $color) {
    echo "<table border='1' width='200'>";
    for ($tr = 1; $tr <= $rows; $tr++) {
        echo "<tr>";
        for ($td = 1; $td <= $cols; $td++) {
            if ($tr == 1 || $td == 1) {
                echo "<th style='background-color: $color; font-weight: bold; text-align: center;'>" . ($tr * $td) . "</th>";
            } else {
                echo "<td>" . ($tr * $td) . "</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
}

function drawMenu($menu, $vertical = true) {
    $style = '';
    if (!$vertical) {
        $style = " style='display: inline; margin-right: 15px;'";
    }
    echo "<ul>";
    foreach ($menu as $item) {
        echo "<li$style><a href='{$item['href']}'>{$item['link']}</a></li>";
    }
    echo "</ul>";
}
?>