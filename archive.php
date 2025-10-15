<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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

  <!-- Statement -->
  <section class="statement mb-5">
    <div class="container py-6">
      <div class="row">
        <div class="col-12">
          <div class="text-container col-5 ">

            <?php my_bootstrap_breadcrumbs(); ?>
          </div>
          <div class="text-container bg-light p-5 rounded-3">
            <!-- <?php
                  if (have_posts()) :
                    while (have_posts()) : the_post();
                      the_title('<h1 class="mb-4">', '</h1>');
                      the_content();
                    endwhile;
                  endif;
                  ?> -->

            <h1 class="mb-5 text-center">
              Kategorie: <?php single_cat_title(); ?>
            </h1>

            <?php if (have_posts()) : ?>
              <div class="row g-4">
                <?php while (have_posts()) : the_post(); ?>
                  <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                      <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>">
                          <?php the_post_thumbnail('medium', ['class' => 'card-img-top']); ?>
                        </a>
                      <?php endif; ?>

                      <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                          <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark">
                            <?php the_title(); ?>
                          </a>
                        </h5>
                        <p class="card-text small text-muted mb-3">
                          <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                        </p>
                        <a href="<?php the_permalink(); ?>" class="text-decoration-none mt-auto">
                          Czytaj więcej &raquo;
                        </a>
                      </div>
                    </div>
                  </div>
                <?php endwhile; ?>
              </div>

              <!-- PAGINACJA -->
              <?php
              global $wp_query;
              $big = 999999999; // potrzebne do paginate_links

              $pages = paginate_links(array(
                'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
                'format'    => '?paged=%#%',
                'current'   => max(1, get_query_var('paged')),
                'total'     => $wp_query->max_num_pages,
                'type'      => 'array',
                'prev_text' => '«',
                'next_text' => '»',
              ));

              if (is_array($pages)) {
                echo '<div class="text-center mt-4">';
                foreach ($pages as $page) {
                  // Zamień klasę page-numbers na prostą klasę lub brak
                  $page = str_replace('page-numbers', '', $page);
                  echo '<span class="mx-1">' . $page . '</span>';
                }
                echo '</div>';
              }
              ?>

            <?php else : ?>
              <p class="text-center">Brak wpisów w tej kategorii.</p>
            <?php endif; ?>


          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Aktualności -->
  <!-- <section id="takeaways" class="takeaways my-5 bg-light">
      <div class="container">

      <?php if (is_active_sidebar('news')) {
        dynamic_sidebar('news');
      }
      ?>
        
        </div>
      </div>
    </section> -->

  <!-- Footer -->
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