<?php require("partials/head.php") ?>
<!-- 1. TOP NAVIGATION -->
<?php require("partials/nav.php") ?>

<!-- 2. PAGE HEADER -->

<?php require("partials/header.php") ?>
<!-- 3. MAIN CONTENT -->
<main>
    <div class="container">
        <!-- Put your page content here. The dashed box is only a placeholder. -->
        <div class="placeholder">
            <ul>
                <?php /** @var array $products */?>
                <?php foreach($products as $product):?>
                    <li><?php echo $product['prod_id'] . "=>" . $product['prod_name'] . "=>" . $product['prod_price'] . "=>" . $product['prod_stock']?></li>
                <?php endforeach ;?>
                

            </ul>

        </div>
    </div>
</main>

<?php require("partials/foot.php") ?>