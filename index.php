<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="author" content="Aleksandra Łęgowik-Gałgan dla Multimedia Partner Sp. z o.o.">
  <link
    href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="css/font-awesome.css" />
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="icon" href="images/favicon.png" />
  <title>MZZPZ</title>
  <?php wp_head(); ?>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg fixed-top navbar-dark">
    <div class="container">
      <a href="<?php echo home_url(); ?>" class="navbar-brand">
        <p class="fw-bold text-white mb-0">MZZPZ SYNTHOS S.A. i Spółek</p>
      </a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNavDropdown">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">


        <?php
        wp_nav_menu(array(
          'theme_location'    => 'main_menu',
          'container' => false,
          'menu_class' => '',
          'fallback_cb' => '__return_false',
          'items_wrap' => '<ul id="%1$s" class="navbar-nav ms-auto mb-2 mb-md-0 %2$s">%3$s</ul>',
          'depth' => 2,
          'walker' => new bootstrap_5_wp_nav_menu_walker(),
        ));
        ?>
      </div>
    </div>
  </nav>



  <!-- Header -->
  <header class="header">
    <!-- Hero -->
    <div class="hero text-white pt-7">
      <div class="container-xl">
        <div class="row">
          <div class="col-md-6">
            <div class="image-container mb-5 px-4">
              <a href="<?php echo home_url(); ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/images/logo.png" alt="Logo" width="225" />
              </a>
            </div>
          </div>
          <div class="col-md-6">
            <div
              class="text-container p-4 d-flex flex-column justify-content-center h-100 mb-5">
              <?php if (is_active_sidebar('banner')) {
                dynamic_sidebar('banner');
              }
              ?>
              <!-- <h1 class="display-3 fw-bold">Witamy na stronie MZZPZ</h1> -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Baner czym jest związek -->
  <section class="statement mb-5">
    <div class="container py-6">
      <div class="row">
        <div class="col-12">
          <div class="text-container bg-light p-5 rounded-3">
            <?php if (is_active_sidebar('info')) {
              dynamic_sidebar('info');
            }
            ?>




          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Aktualności -->
  <section id="takeaways" class="takeaways my-5 bg-light">
    <div class="container">

      <?php if (is_active_sidebar('news')) {
        dynamic_sidebar('news');
      }
      ?>

    </div>
    </div>
  </section>

  <!-- Ważne informacje -->
  <section id="details" class="details my-5">
    <div class="container">
      <div class="row">

        <?php if (is_active_sidebar('docs')) {
          dynamic_sidebar('docs');
        }
        ?>

      </div>
    </div>
  </section>

  <!-- Zarząd -->
  <section class="testimonials mb-8">
    <div class="container py-6">
      <?php if (is_active_sidebar('head-ups')) {
        dynamic_sidebar('head-ups');
      }
      ?>

    </div>
  </section>

  <!-- Footer -->
  <footer class="footer mt-4 text-bg-dark py-5">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <?php if (is_active_sidebar('footer')) {
            dynamic_sidebar('footer');
          }
          ?>
          <!-- <h5>MIĘDZYZAKŁADOWY ZWIĄZEK ZAWODOWY PRACOWNIKÓW ZMIANOWYCH</h5>
            <p>
              Oświęcim ul. Chemików 1 | Budynek D-19 IIp. Tel: 33 847 20 13, 847
              28 12
            </p>
            <p>Design: MULTIMEDIA PARTNER SP. Z O.O.</p> -->
        </div>
        <div class="col-md-4">

        </div>
        <div class="col-md-4">



          <?php
          wp_nav_menu(array(
            'theme_location'    => 'footer_menu',
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => '__return_false',
            'items_wrap' => '<ul id="%1$s" class="navbar-nav ms-auto mb-2 mb-md-0 %2$s">%3$s</ul>',
            'depth' => 2,
            'walker' => new bootstrap_5_wp_nav_menu_walker(),
          ));
          ?>

        </div>
      </div>
      <div class="container">
        <div class="text-center small">
          <span class="d-block">© <?php echo date('Y'); ?> Design: MULTIMEDIA PARTNER SP. Z O.O.</span>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
  <?php wp_footer(); ?>
</body>

</html>