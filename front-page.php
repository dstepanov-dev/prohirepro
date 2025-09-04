<?php
/* Template: Front Page */
if (!defined('ABSPATH')) exit;
get_header();
?>

<section class="hero">
  <div class="container">
    <div class="hero-content">
      <?php if ($t = get_field('hero_title')): ?><h1><?php echo esc_html($t); ?></h1><?php endif; ?>
      <?php if ($s = get_field('hero_subtitle')): ?><p><?php echo esc_html($s); ?></p><?php endif; ?>
    </div>
  </div>
  <?php if ($img_id = get_field('hero_image')): ?>
  <?php echo wp_get_attachment_image($img_id, 'full'); ?>
<?php endif; ?>

</section>

<section class="about-us" id="about" tabindex="-1">
  <div class="container">
    <div class="about-content">
      <?php if ($t = get_field('about_title')): ?><h2><?php echo esc_html($t); ?></h2><?php endif; ?>
      <?php if ($txt = get_field('about_text')): ?><p><?php echo wp_kses_post($txt); ?></p><?php endif; ?>
        <a href="#apply" class="btn-find-job">Find a job</a>
    </div>
    <?php if ($img = get_field('about_image')): ?>
      <?php echo wp_get_attachment_image($img, 'full'); ?>
    <?php endif; ?>
  </div>
</section>

<section class="jobs" id="jobs" tabindex="-1">
  <div class="container">
    <?php if ($t = get_field('jobs_title')): ?><h2><?php echo esc_html($t); ?></h2><?php endif; ?>
    <?php if ($i = get_field('jobs_intro')): ?><p><?php echo esc_html($i); ?></p><?php endif; ?>
    <div class="jobs-grid">
      <?php if (have_rows('jobs_list')): while (have_rows('jobs_list')): the_row(); ?>
        <div class="job-card">
          <div class="job-image">
            <?php if ($img = get_sub_field('job_image')): ?>
              <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt'] ?: 'job image'); ?>">
            <?php endif; ?>
          </div>
          <div class="job-content">
            <h3><?php echo esc_html(get_sub_field('job_title')); ?></h3>
          </div>
        </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<section id="reviews" tabindex="-1">
  <div class="container">
    <?php if ($t = get_field('reviews_title')): ?><h2><?php echo esc_html($t); ?></h2><?php endif; ?>
    <div class="reviews-carousel">
      <div class="swiper reviews-swiper">
        <div class="swiper-wrapper">
          <?php if (have_rows('reviews_list')): while (have_rows('reviews_list')): the_row(); ?>
            <div class="swiper-slide review-slide">
              <blockquote class="review-text"><?php echo esc_html(get_sub_field('text')); ?></blockquote>
              <div class="review-author">— <?php echo esc_html(get_sub_field('name')); ?></div>
            </div>
          <?php endwhile; endif; ?>
        </div>
      </div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>
  </div>
</section>

<section id="apply" tabindex="-1">
  <div class="container">
    <?php if ($t = get_field('apply_title')): ?><h2><?php echo esc_html($t); ?></h2><?php endif; ?>
    <div class="apply-grid">
      <div class="apply-form">
        <?php echo do_shortcode(get_field('apply_form_shortcode') ?: ''); ?>
      </div>
      <div class="apply-aside">
          <p><?php the_field('apply_text'); ?></p>
          <span class="apply-signature">PROHIREPRO</span>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
