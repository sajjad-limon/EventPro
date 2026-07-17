<!-- upcoming start  -->
<section class="upcoming">
    <div class="container">
        <div class="main-upcoming">
            <div class="row">
                <div class="col-md-12 border-1">
                    <h1 class="upcoming-title"> <?php esc_html_e('UPCOMING', 'eventpro'); ?> </h1>
                </div>

                <!--- Today --->
                <div class="col-xs-12 col-md-4 upcoming-text">
                    <h2 class="weeks-title-text">
                        <?php esc_html_e('TODAY', 'eventpro'); ?>
                    </h2>

                    <?php
                    // taxquery (today).
                    $events_args           = array(
                    'post_type'      => 'event',
                    'posts_per_page' => 3,
                    'category_name'  => 'upcoming',
                    'tax_query'      => array(
                    'relation' => 'AND',
                        array(
                            'taxonomy' => 'week',
                            'field'    => 'slug',
                            'terms'    => 'today',
                            ),
                        ),
                    );

                    $eventpro_today_events = new WP_Query($events_args);

                    if ($eventpro_today_events->have_posts() ) :
                        ?>
                        <ul class="upcoming-events-list">
                        <?php
                        while ( $eventpro_today_events->have_posts() ) :
                            $eventpro_today_events->the_post();
                            ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_the_permalink()); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </li>
                            <?php
                        endwhile;
                        ?>
                        </ul>

                        <span class="list-events-arrow">
                            <a href="<?php
                                $get_terms = get_term_by('slug', 'today', 'week');
                                $term_link = get_term_link($get_terms);
                                    echo esc_url($term_link); ?>">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </span>
                        <?php
                        else :
                            ?>
                            <p><?php esc_html_e('No Events Today'); ?></p>
                            <span class="list-events-arrow">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </span>
                            <?php
                        endif;
                        wp_reset_postdata();
                        ?>
                    </div>


                <!-- This Weekend -->
                <div class="col-xs-12 col-md-4 upcoming-text">
                    <h2 class="weeks-title-text">
                        <?php esc_html_e('THIS WEEKEND', 'eventpro'); ?>
                    </h2>

                    <?php
                    // taxquery (this-weekend).
                    $events_args             = array(
                    'post_type'      => 'event',
                    'posts_per_page' => 3,
                    'category_name'  => 'upcoming',
                    'tax_query'      => array(
                    'relation' => 'AND',
                        array(
                            'taxonomy' => 'week',
                            'field'    => 'slug',
                            'terms'    => 'this-weekend',
                            ),
                        ),
                    );
                    $eventpro_weekend_events = new WP_Query($events_args);

                    $get_terms = get_term_by('slug', 'this-week', 'week');
                    $term_link = get_term_link($get_terms);

                    if ($eventpro_weekend_events->have_posts() ) :
                        ?>
                        <ul class="upcoming-events-list">
                        <?php
                        while ( $eventpro_weekend_events->have_posts() ) :
                            $eventpro_weekend_events->the_post();
                            ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_the_permalink()); ?>">
                            <?php the_title(); ?>
                                        </a>
                                    </li>
                            <?php
                        endwhile;
                        ?>
                        </ul>

                        <span class="list-events-arrow">
                            <a href="<?php
                                $get_terms = get_term_by('slug', 'this-weekend', 'week');
                                $term_link = get_term_link($get_terms);
                                    echo esc_url($term_link); ?>">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </span>
                        <?php
                        else :
                            ?>
                            <p><?php esc_html_e('No Events This Weekend'); ?></p>
                            <span class="list-events-arrow">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </span>
                            <?php
                        endif;
                        wp_reset_postdata();
                        ?>
                    </div>


                    <!-- This Week -->
                    <div class="col-xs-12 col-md-4 upcoming-text">
                        <h2 class="weeks-title-text">
                            <?php esc_html_e('IN THE NEXT 7 DAYS', 'eventpro'); ?>
                        </h2>

                    <?php
                    // taxquery (this-week).
                    $events_args            = array(
                    'post_type'      => 'event',
                    'posts_per_page' => 3,
                    'category_name'  => 'upcoming',
                    'tax_query'      => array(
                    'relation' => 'AND',
                        array(
                            'taxonomy' => 'week',
                            'field'    => 'slug',
                            'terms'    => 'this-week',
                            ),
                        ),
                    );
                    $eventpro_weekly_events = new WP_Query($events_args);

                    if ($eventpro_weekly_events->have_posts() ) :
                        ?>
                        <ul class="upcoming-events-list">
                        <?php
                        while ( $eventpro_weekly_events->have_posts() ) :
                            $eventpro_weekly_events->the_post();
                            ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_the_permalink()); ?>">
                            <?php the_title(); ?>
                                        </a>
                                    </li>
                            <?php
                        endwhile;
                        ?>
                        </ul>

                        <span class="list-events-arrow">
                            <a href="<?php
                                $get_terms = get_term_by('slug', 'this-week', 'week');
                                $term_link = get_term_link($get_terms);
                                    echo esc_url($term_link); ?>">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        </span>
                        <?php
                        else :
                            ?>
                            <p><?php esc_html_e('No Events This Week'); ?></p>
                            <span class="list-events-arrow">
                                <i class="fas fa-arrow-right" aria-hidden="true"></i>
                            </span>
                            <?php
                        endif;
                        wp_reset_postdata();
                        ?>
                    </div>
            </div>
        </div>
    </div>
</section> <!-- upcoming end  -->
