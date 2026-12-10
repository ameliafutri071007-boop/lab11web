<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Data Form Mahasiswa</h2>";

    foreach ($_POST as $key => $value) {
        echo "<p><strong>" . htmlspecialchars($key) . ":</strong> ";

        if (is_array($value)) {
            echo htmlspecialchars(implode(", ", $value));
        } else {
            echo htmlspecialchars($value);
        }

        echo "</p>";
    }
} else {
    echo "Tidak ada data yang dikirim.";
}
?>