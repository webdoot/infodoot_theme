<?php
	if ( post_password_required() ) {
		return;
	}
?>

<!-- Comment List Start -->
<div class="mb-3">
    <div class="section-title mb-0">
        <h4 class="m-0 text-uppercase font-weight-bold"><?php echo get_comments_number(); ?> Comments</h4>
    </div>
    <div class="bg-white border border-top-0 p-4">
    	<?php 
	    	if ( have_comments() ) {
	    		$all_comments = get_comments( array(
				    'post_id' => get_the_ID(),
				    'status'  => 'approve',
				    'orderby' => array( 'comment_date_gmt' => 'ASC', 'comment_ID' => 'ASC' ),
				) );
				$grouped_comments = array();
				foreach ( $all_comments as $c ) {
					$grouped_comments[ (int) $c->comment_parent ][] = $c;
				}
				$top_level = isset( $grouped_comments[0] ) ? $grouped_comments[0] : array();
	    		foreach ( $top_level as $comment ) {
			        doot_comment( $comment, 0, $grouped_comments );
			    }
			}
    	?>
    </div>
</div>
<!-- Comment List End -->

<!-- Comment Form Start -->
<div class="mb-3">
    <div class="section-title mb-0">
        <h4 class="m-0 text-uppercase font-weight-bold">Leave a comment</h4>
    </div>
    
    <?php
		doot_comment_form();
	?>    
</div>
<!-- Comment Form End -->
