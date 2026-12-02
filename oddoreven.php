
<!DOCTYPE html>
<html>
<head>
    <title>Odd or Even</title>
</head>
<body>
    <h2>Check Odd or Even</h2>
    <form method="get">
        Enter a number:
        <input type="number" name="num" required>
        <input type="submit" value="Check">
    </form>
    <?php
    if (isset($_GET['num'])) {
        $num = $_GET['num'];

        if ($num % 2 == 0) {
            echo "$num is an Even number";
        } else {
            echo "$num is an Odd number";
        }
}
?>
</body>
</html>
