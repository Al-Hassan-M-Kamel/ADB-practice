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
                <?php /** @var array $customers */?>
                <?php foreach($customers as $customer):?>
                    <li><?php echo $customer['cust_id'] . "=>" . $customer['cust_name'] . "=>" . $customer['cust_email'] ?></li>
                <?php endforeach ;?>
                

            </ul>

        </div>
    </div>
</main>

<?php require("partials/foot.php") ?>