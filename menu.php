<?php
// Database connection
$host = "localhost";
$username = "root"; // your db username
$password = ""; // your db password
$database = "insider"; // your database

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get current page filename (to highlight active menu)
$currentPage = basename($_SERVER['PHP_SELF']);

// Fetch active menus
$sql = "SELECT * FROM menu WHERE status='active' ORDER BY menu_order ASC";
$result = $conn->query($sql);
?>

<!-- Menu CSS Styling -->
<style>
    ul.menu {
        list-style-type: none;
        margin: 0;
        padding: 0;
        background-color: #2C3E50;
        overflow: hidden;
        font-family: Arial, sans-serif;
    }
    ul.menu li {
        float: left;
    }
    ul.menu li a {
        display: block;
        color: white;
        text-align: center;
        padding: 14px 20px;
        text-decoration: none;
        transition: background-color 0.3s;
    }
    ul.menu li a:hover {
        background-color: #1ABC9C;
    }
    ul.menu li a.active {
        background-color: #3498DB;
        font-weight: bold;
    }
</style>

<!-- Menu HTML -->
<ul class="menu">
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $menuLink = $row["menu_link"];
        $menuName = $row["menu_name"];

        // Check if this menu is the current page
        $activeClass = ($currentPage == basename($menuLink)) ? 'active' : '';

        echo '<li><a href="' . htmlspecialchars($menuLink) . '" class="' . $activeClass . '">' . htmlspecialchars($menuName) . '</a></li>';
    }
} else {
    echo "<li>No menu found.</li>";
}
?>
</ul>

<?php
$conn->close();
?>
