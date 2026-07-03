<!-- banner start -->
<main class="banner">
    <div class="container">
        <div class="row">
            <div class="banner-main">
                <div class="col-md-12 banner-content">
                    <h1> <?php echo esc_html("Discover Amazing Events Near You"); ?> </h1>
                    <p> <?php echo esc_html("From concerts to conferences — discover the best events happening around you."); ?> </p>
                        <a href="
                            <?php
                                $page = get_page_by_title('Event Calender');
                                echo esc_url(get_permalink($page));
                            ?>
                        "> <button class="btn"> <?php echo esc_html('Explore Events') ?></button> </a>
                </div>
            </div>
        </div>
    </div>
</main> <!-- banner end -->
