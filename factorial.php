
<html>
<body>
<form method="post">
    Enter a number:
    <input type="number" name="num">
    <input type="submit" value="Submit">
</form>

<?php
if(isset($_POST['num']))
{
    $n = $_POST['num'];
    $fact = 1;

    for($i=1; $i<=$n; $i++)
    {
        $fact = $fact * $i;
    }

    echo "Factorial = $fact";
}
?>
</body>
</html>
