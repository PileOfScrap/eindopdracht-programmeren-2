<?php
require_once 'includes/db.php';

$cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($cat_id <= 0) {
    exit('Invalid ID');
}

// fetch category information
$queryCat = "
SELECT
    cat_name,
    cat_desc
FROM categories
WHERE cat_id = $cat_id
LIMIT 1
"; // meow

$resultCat = mysqli_query($db, $queryCat);
if (!$resultCat) {
    exit('Query error with fetching category data: ' . mysqli_error($db));
}

$category = mysqli_fetch_assoc($resultCat);
if (!$category) {
    exit('Category is not found');
}

// fetch products that have the selected category
$queryProducts = "
SELECT
    p.prod_id,
    p.prod_name
FROM products p
JOIN categories_products pc ON pc.prod_id = p.prod_id
WHERE pc.cat_id = $cat_id
ORDER BY p.prod_name
";

$resultProducts = mysqli_query($db, $queryProducts);
if (!$resultProducts) {
    exit('Query error with fetching products: ' . mysqli_error($db));
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Category</title>
</head>
<body>

<h1><?= htmlentities($category['cat_name']) ?></h1>
<p><?= htmlentities($category['cat_desc']) ?></p>

<p>All products within this category:</p>

<?php
$hasProducts = false;

while ($product = mysqli_fetch_assoc($resultProducts)) {
    $hasProducts = true;
    ?>
    <a href="details.php?id=<?= (int)$product['prod_id'] ?>">
        <?= htmlentities($product['prod_name']) ?>
    </a><br>
    <?php
}

if (!$hasProducts) {
    echo "<p>No products within this category</p>";
    // failsafe that *should* never trigger as an empty category is a useless category
}
?>

</body>
</html>