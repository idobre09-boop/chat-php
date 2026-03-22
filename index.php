<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔴 COMPLETEAZĂ CU DATELE TALE DE LA RAILWAY
$conn = new mysqli(
    "caboose.proxy.rlwy.net",
    "root",
    "rVcoPQYURZqqpWMZVeoKreZIAfqVEkEr",
    "railway",
    31999
);

if ($conn->connect_error) {
    die("Eroare DB: " . $conn->connect_error);
}

session_start();

// LOGIN SIMPLU
if(isset($_POST['user'])){
    $_SESSION['user'] = $_POST['user'];
}

// TRIMITE MESAJ
if(isset($_POST['msg']) && isset($_SESSION['user'])){
    $u = $_SESSION['user'];
    $m = $conn->real_escape_string($_POST['msg']);
    $conn->query("INSERT INTO messages(user, message) VALUES('$u','$m')");
}

// LOGIN FORM
if(!isset($_SESSION['user'])){
    echo '<form method="POST">
    <input name="user" placeholder="Nume">
    <button>Intră</button>
    </form>';
    exit;
}
?>

<h3>Salut <?php echo $_SESSION['user']; ?></h3>

<div>
<?php
$res = $conn->query("SELECT * FROM messages ORDER BY id DESC LIMIT 20");
while($r = $res->fetch_assoc()){
    echo "<p><b>{$r['user']}:</b> {$r['message']}</p>";
}
?>
</div>

<form method="POST">
<input name="msg" placeholder="Scrie mesaj...">
<button>Trimite</button>
</form>