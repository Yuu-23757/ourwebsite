<?php
session_start();
if(!isset($_SESSION["username"])){
    header("Location: login.php");
    exit;
}

$dataFile = "data.json";
$data = file_exists($dataFile) ? json_decode(file_get_contents($dataFile), true) : [];

if(isset($_GET["delete_index"])){
    $index = (int)$_GET["delete_index"];
    if(isset($data[$index]) && $data[$index]["username"] === $_SESSION["username"]){
        array_splice($data, $index, 1);
        file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
        header("Location: dashboard.php");
        exit;
    }
}

$editIndex = isset($_GET["edit_index"]) ? (int)$_GET["edit_index"] : null;
$editProfile = $editIndex !== null && isset($data[$editIndex]) ? $data[$editIndex] : null;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = trim($_POST["name"]);
    $position = trim($_POST["position"]);
    $department = trim($_POST["department"]);
    $index = isset($_POST["index"]) ? (int)$_POST["index"] : null;

    if($index !== null && isset($data[$index]) && $data[$index]["username"] === $_SESSION["username"]){
        $data[$index]["name"] = $name;
        $data[$index]["position"] = $position;
        $data[$index]["department"] = $department;
    } else {
        $data[] = [
            "username" => $_SESSION["username"],
            "name" => $name,
            "position" => $position,
            "department" => $department
        ];
    }

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
    header("Location: dashboard.php");
    exit;
}

$name = $editProfile["name"] ?? "";
$position = $editProfile["position"] ?? "";
$department = $editProfile["department"] ?? "";
$indexValue = $editIndex !== null ? $editIndex : "";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employee Profile</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #87CEEB;
    padding: 20px;
    text-align: center;
}
h1, h2 {
    color: #333;
    text-align: center;
    font-weight: bold;
}
form {
    display: inline-block;
    text-align: left;
    background: white;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #aaa;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    background: white;
}
table th, table td {
    border: 1px solid #aaa;
    padding: 8px;
    text-align: center;
}
a {
    text-decoration: none;
    color: blue;
}
a:hover {
    text-decoration: underline;
}
button {
    background: green;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: darkgreen;
}
.logout {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 12px;
    background: red;
    color: white;
    text-decoration: none;
}
.logout:hover {
    background: darkred;
}
</style>
</head>
<body>

<h1>Welcome <?php echo htmlspecialchars($_SESSION["username"]); ?></h1>

<h2>Employee Profile</h2>

<form method="POST" action="dashboard.php">
    <input type="hidden" name="index" value="<?php echo $indexValue; ?>">
    Name: <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
    Position: <input type="text" name="position" value="<?php echo htmlspecialchars($position); ?>" required>
    Department: <input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>" required>
    <button type="submit"><?php echo $editProfile ? "Update Profile" : "Add Profile"; ?></button>
</form>

<h2>Your Profiles</h2>
<table>
<tr>
    <th>Name</th>
    <th>Position</th>
    <th>Department</th>
    <th>Actions</th>
</tr>
<?php foreach($data as $i => $item): ?>
<?php if($item["username"] === $_SESSION["username"]): ?>
<tr>
    <td><?php echo htmlspecialchars($item["name"]); ?></td>
    <td><?php echo htmlspecialchars($item["position"]); ?></td>
    <td><?php echo htmlspecialchars($item["department"]); ?></td>
    <td>
        <a href="?edit_index=<?php echo $i; ?>">Edit</a> |
        <a href="?delete_index=<?php echo $i; ?>" onclick="return confirm('Delete this profile?')">Delete</a>
    </td>
</tr>
<?php endif; ?>
<?php endforeach; ?>
</table>

<h2>All Employees</h2>
<table>
<tr>
    <th>Username</th>
    <th>Name</th>
    <th>Position</th>
    <th>Department</th>
</tr>
<?php foreach($data as $item): ?>
<tr>
    <td><?php echo htmlspecialchars($item["username"]); ?></td>
    <td><?php echo htmlspecialchars($item["name"]); ?></td>
    <td><?php echo htmlspecialchars($item["position"]); ?></td>
    <td><?php echo htmlspecialchars($item["department"]); ?></td>
</tr>
<?php endforeach; ?>
</table>

<a href="logout.php" class="logout">Logout</a>

</body>
</html>