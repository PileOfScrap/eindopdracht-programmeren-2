<?php
require_once 'includes/db.php';

// fetch id from GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    exit('Invalid product id');
}

// Query to fetch product and company info
$queryProduct = "
SELECT
    p.prod_id,
    p.prod_name,
    p.prod_desc,
    c.comp_name,
    c.comp_id
FROM products p
JOIN companies c ON p.company_id = c.comp_id
WHERE p.prod_id = $id
LIMIT 1
";

$resultProduct = mysqli_query($db, $queryProduct);
if (!$resultProduct) {
    exit('Query error (product): ' . mysqli_error($db));
}

$product = mysqli_fetch_assoc($resultProduct);
if (!$product) {
    exit('Product does not exist');
}

// Query to fetch category info
$queryCats = "
SELECT
    c.cat_id,
    c.cat_name
FROM categories c
JOIN categories_products pc ON pc.cat_id = c.cat_id
WHERE pc.prod_id = $id
ORDER BY c.cat_name
";

$resultCats = mysqli_query($db, $queryCats);
if (!$resultCats) {
    exit('Query error (categories): ' . mysqli_error($db));
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Product Details</title>
</head>
<body>
<h1>Product Details</h1>

<p><?= htmlentities($product['prod_name']) ?></p>
<p><?= htmlentities($product['prod_desc']) ?></p>

<p>Made by:</p>
<a href="companies.php?id=<?= (int)$product['comp_id'] ?>">
    <?= htmlentities($product['comp_name']) ?>
</a>

<p>Categories:</p>
<p>
    <?php
    $hasCats = false;
    while ($cat = mysqli_fetch_assoc($resultCats)) {
        $hasCats = true;
        ?>
        <a href="category.php?id=<?= (int)$cat['cat_id'] ?>">
            <?= htmlentities($cat['cat_name']) ?>
        </a><br>
        <?php
    }
    if (!$hasCats) {
        echo 'None';
        // Failsafe, if nothing is shown it may appear as if there was an error with loading.
        // Should never appear as all products *should* have a category set.
    }
    ?>
</p>

<p>
    <a href="edit.php?id=<?= $id?>">Edit this Product</a>
</p>

<form action="delete.php" method="post" onsubmit="return confirm('Are you sure? this action cannot be undone.');">
    <input type="hidden" name="id" value="$id">
    <button type="submit">Delete product</button>
</form>
<!--done through post for security-->

</body>
</html>