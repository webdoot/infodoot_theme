<?php 
	get_header();
?>

<!-- Single Page -->
<div class="container-fluid my-3 pt-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-3">
                <div class="row">                    
                    <div class="col-12">
                    <?php 
                        $paged = get_query_var('paged') ? absint( get_query_var('paged') ) : 1;
                        $args = array(
                            'post_type'      => 'software',
                            'posts_per_page' => 30,     // no of article per page
                            'paged'          => $paged,
                        );
                        $software_query = new WP_Query($args);

                        // Header
                        echo '<div class="section-title mb-0">';
                        echo '<h1 class="h4 m-0 text-uppercase font-weight-bold">Softwares</h1>';
                        echo '</div>';
                        
                        if ($software_query->have_posts()) {
                            // Items
                            echo '<div class="bg-white border border-top-0 p-3">';
                            echo '<div class="list-group">'; 

                            while ($software_query->have_posts()) {
                                $software_query->the_post();
                                $latest_version = doot_get_latest_version();
                                $company        = function_exists('get_field') ? (string) get_field('company') : '';

                                echo '<div class="list-group-item list-group-item-action">';
                                echo '<img class="rounded mr-3" src="'. esc_url( (string) get_the_post_thumbnail_url(get_the_ID(), "post-thumbnail") ). '" width="40" height="40" alt="'. esc_attr( get_the_title() ). '" loading="lazy">';
                                echo '<a href="'. esc_url(get_permalink() ). '" class="list-group-item-action">';
                                echo '<span class="mr-1">'. esc_html( get_the_title() ). '</span> <span class="text-muted">'. esc_html( $latest_version['text'] ). '</span>';

                                echo '<span class="text-muted ml-3">'. esc_html( $company ). '</span>';
                                echo '</a>';
                                echo '</div>';          
                            } 

                            echo '</div>';     // .list-group

                            $total_pages = $software_query->max_num_pages;
                            $current_page = max(1, $paged);

                            if ($total_pages > 1) {
                                echo '<nav class="mt-3">';
                                echo '<ul class="pagination justify-content-center">';
                                
                                // First 
                                if ($current_page == 1) {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark active" href="#">First</a></li>'; 
                                } else {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark" href="'. esc_url( get_pagenum_link(1) ). '">First</a></li>';     
                                }

                                // Second
                                if ($total_pages>2 && $current_page == 2) {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark active" href="#">2</a></li>'; 
                                } elseif ($total_pages>2) {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark" href="'. esc_url( get_pagenum_link(2) ). '">2</a></li>';     
                                }
                                                           
                                // medile pages
                                for ($i = 3; $i <= $total_pages-2; $i++) {
                                    if ($i >= $current_page-2 && $i <= $current_page+2) {
                                        if ($i == $current_page) {
                                            echo '<li class="page-item mr-1"><a class="page-link text-dark active">'. (int) $i. '</a></li>';
                                        } else {
                                            echo '<li class="page-item mr-1"><a class="page-link text-dark" href="'. esc_url( get_pagenum_link($i) ). '">'. (int) $i. '</a></li>';
                                        }
                                    } else {
                                            echo '<a class="text-dark" href="'. esc_url( get_pagenum_link($i) ). '">&nbsp;.&nbsp;</a>';
                                    }                                        
                                }

                                // pre last
                                if ($total_pages>3 && $current_page == $total_pages-1) {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark active" href="#">'. (int) ($total_pages-1). '</a></li>'; 
                                } elseif ($total_pages>3) {
                                    echo '<li class="page-item mr-1"><a class="page-link text-dark" href="'. esc_url( get_pagenum_link($total_pages-1) ). '">'. (int) ($total_pages-1). '</a></li>';     
                                }

                                // Last 
                                if ($total_pages>1 && $current_page == $total_pages) {
                                    echo '<li class="page-item"><a class="page-link text-dark active" href="#">Last</a></li>'; 
                                } elseif ($total_pages>1) {
                                    echo '<li class="page-item"><a class="page-link text-dark" href="'. esc_url( get_pagenum_link($total_pages) ). '">Last</a></li>';     
                                }

                                echo '</ul>';
                                echo '</nav>';
                            }
                            else {
                                echo '<br>';
                            }
                            
                            echo '</div>';  // .bg-white                            
                        }
                        else {
                            echo '<div class="bg-white border border-top-0 p-4">';
                            echo '<p class="m-0 text-center text-uppercase font-weight-bold">No items to display </p>';
                            echo '</div>';
                        }

                        // Reset Post Data
                        wp_reset_postdata();
                    ?>                         
                    </div>                   
                </div>
            </div>

            <div class="col-lg-4">
                <?php 
                    get_sidebar('software');
                ?> 
            </div>
        </div>
    </div>
</div>
<!-- News With Sidebar End -->

<?php 
	get_footer(); 
?>
