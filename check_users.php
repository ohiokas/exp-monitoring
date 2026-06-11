<?php
// Check existing users
$conn = new mysqli('localhost', 'root', '', 'product_management');

echo "<h2>📋 DAFTAR USER TERDAFTAR</h2>";
echo "<style>body{font-family:Arial;margin:20px;} table{border-collapse:collapse;width:100%;} th,td{border:1px solid #ddd;padding:8px;text-align:left;} th{background-color:#f2f2f2;} .master{background:#fff3cd;} .pic{background:#d1ecf1;} .staff{background:#f8d7da;}</style>";

$result = $conn->query("SELECT id, nama, nik, role, is_pic, created_at FROM users ORDER BY id");

echo "<table>";
echo "<tr><th>ID</th><th>Nama</th><th>NIK</th><th>Role</th><th>PIC</th><th>Created</th></tr>";

while($user = $result->fetch_assoc()) {
    $rowClass = '';
    if ($user['role'] === 'master') $rowClass = 'master';
    elseif ($user['is_pic']) $rowClass = 'pic';
    else $rowClass = 'staff';
    
    echo "<tr class='$rowClass'>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td><strong>" . htmlspecialchars($user['nama']) . "</strong></td>";
    echo "<td><code>" . htmlspecialchars($user['nik']) . "</code></td>";
    echo "<td><span class='badge bg-" . ($user['role'] === 'master' ? 'warning text-dark' : 'secondary') . "'>" . strtoupper($user['role']) . "</span></td>";
    echo "<td>" . ($user['is_pic'] ? '<span class="badge bg-info">YES</span>' : '<span class="badge bg-secondary">NO</span>') . "</td>";
    echo "<td>" . date('d M Y', strtotime($user['created_at'])) . "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<br><h3>🔐 LOGIN CREDENTIALS:</h3>";
echo "<div style='background:#f8f9fa;padding:20px;border-radius:10px;border-left:4px solid #007bff;'>";

// Show master user clearly
$master = $conn->query("SELECT * FROM users WHERE role = 'master' LIMIT 1")->fetch_assoc();
if ($master) {
    echo "<h4>👑 MASTER USER:</h4>";
    echo "<p><strong>Nama:</strong> " . htmlspecialchars($master['nama']) . "</p>";
    echo "<p><strong>NIK:</strong> <code>" . htmlspecialchars($master['nik']) . "</code></p>";
    echo "<p><strong>Password:</strong> <em>(Tidak ditampilkan untuk keamanan)</em></p>";
    echo "<p><strong>Login URL:</strong> <a href='http://localhost/brokeup/login.php'>http://localhost/brokeup/login.php</a></p>";
    echo "<hr>";
}

echo "<h4>🔑 RESET PASSWORD:</h4>";
echo "<p>Jika lupa password, gunakan salah satu cara:</p>";
echo "<ol>";
echo "<li><strong>Reset Manual:</strong> Edit password di database phpMyAdmin</li>";
echo "<li><strong>Buat Baru:</strong> Delete user dan register ulang</li>";
echo "<li><strong>Default Check:</strong> Coba password yang sering digunakan (admin123, 123456, dll)</li>";
echo "</ol>";

echo "<h4>📝 REGISTRASI MASTER BARU:</h4>";
echo "<p>Jika tidak ada master user, buat baru di:</p>";
echo "<p><a href='http://localhost/brokeup/register_master_simple.php' target='_blank'>http://localhost/brokeup/register_master_simple.php</a></p>";

echo "</div>";

$conn->close();
?>
