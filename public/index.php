
<?php
$siteName = "ShoppersMate";
$currentYear = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover products and enjoy a smarter shopping experience with ShoppersMate.">
    <title><?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>Your Smarter Shopping Experience</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>

<body>

    <!-- Allows keyboard users to skip directly to the main content. -->
    <a class="skip-link" href="#main-content">
        Skip to main content
    </a>

    <!-- WEBSITE HEADER -->
    <header class="site-header">
        <div class="container site-header__inner">
            <!-- Website logo/name -->
            <a class="site-header__logo" href="index.php">
                <?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>
            </a>
            <!-- Mobile navigation toggle -->
            <button class="site-header__menu-button" type="button" id="menu-toggle" aria-expanded="false" aria-controls="main-navigation">
                Menu
            </button>

            <!-- Main website navigation -->
            <nav class="site-header__navigation" id="main-navigation" aria-label="Main navigation">
                <a class="site-header__link" href="#home">Home</a>

                <a class="site-header__link" href="#categories">
                    Categories
                </a>

                <a class="site-header__link" href="#products">
                    Products
                </a>

                <a class="site-header__link" href="#about">
                    About
                </a>

            </nav>

        </div>

    </header>

    <!-- MAIN WEBSITE CONTENT -->
    <main id="main-content">

        <!-- HERO SECTION -->
        <section class="hero" id="home">

            <div class="container">

                <div class="hero__content">

                    <p class="hero__subtitle">
                        Welcome to ShoppersMate
                    </p>

                    <h1 class="hero__title">
                        Discover a smarter way to shop.
                    </h1>

                    <p class="hero__description">
                        Explore products, discover new favourites
                        and enjoy a simpler shopping experience.
                    </p>

                    <a class="hero__button" href="#products">
                        Explore products
                    </a>

                </div>

            </div>

        </section>

        <!-- CATEGORY SECTION -->
        <section class="section" id="categories">

            <div class="container">

                <h2 class="section__heading">
                    Explore our categories
                </h2>

                <p class="section__description">
                    Discover different collections and find
                    something that suits your needs.
                </p>

                <div class="category-grid">

                    <article class="category-card">
                        <h3 class="category-card__title">
                            Fashion
                        </h3>
                    </article>

                    <article class="category-card">
                        <h3 class="category-card__title">
                            Technology
                        </h3>
                    </article>

                    <article class="category-card">
                        <h3 class="category-card__title">
                            Lifestyle
                        </h3>
                    </article>

                </div>

            </div>

        </section>

        <!-- FEATURED PRODUCTS SECTION -->
        <section class="section" id="products">

            <div class="container">

                <h2 class="section__heading">
                    Featured products
                </h2>

                <p class="section__description">
                    Here is a preview of the kind of products
                    that will appear in our catalogue.
                </p>

                <div class="product-grid">

                    <article class="product-card">

                        <div class="product-card__image"
                             role="img"
                             aria-label="Illustration representing a wristwatch">
                            ⌚
                        </div>

                        <div class="product-card__content">

                            <h3 class="product-card__name">
                                Classic Wristwatch
                            </h3>

                            <p class="product-card__description">
                                A sample product for our future catalogue.
                            </p>

                        </div>

                    </article>

                    <article class="product-card">

                        <div class="product-card__image product-card__image--second"
                             role="img"
                             aria-label="Illustration representing headphones">
                            🎧
                        </div>

                        <div class="product-card__content">

                            <h3 class="product-card__name">
                                Wireless Headphones
                            </h3>

                            <p class="product-card__description">
                                A sample product for our future catalogue.
                            </p>

                        </div>

                    </article>

                    <article class="product-card">

                        <div class="product-card__image product-card__image--third"
                             role="img"
                             aria-label="Illustration representing a handbag">
                            👜
                        </div>

                        <div class="product-card__content">

                            <h3 class="product-card__name">
                                Everyday Handbag
                            </h3>

                            <p class="product-card__description">
                                A sample product for our future catalogue.
                            </p>

                        </div>

                    </article>

                </div>

            </div>

        </section>

        <!-- ABOUT SECTION -->
        <section class="section" id="about">

            <div class="container">

                <h2 class="section__heading">
                    Shopping made simpler
                </h2>

                <p class="section__description">
                    ShoppersMate is being developed to provide
                    a convenient, accessible and personalised
                    online shopping experience.
                </p>

            </div>

        </section>

    </main>

    <!-- WEBSITE FOOTER -->
    <footer class="site-footer">

        <div class="container">

            <p class="site-footer__text">
                &copy; <?php echo $currentYear; ?>
                ShoppersMate. All rights reserved.
            </p>

        </div>

    </footer>

</body>

</html>
