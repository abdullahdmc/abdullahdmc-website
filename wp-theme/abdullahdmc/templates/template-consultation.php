<?php
/**
 * Template Name: Enquiry
 *
 * Health research enquiries by email (page slug "enquiry"; the old /consultation/ address redirects here).
 */
defined( 'ABSPATH' ) || exit;
$amk_email = amk_email();
$amk_mail  = 'mailto:' . $amk_email . '?subject=' . rawurlencode( 'Enquiry' );
amk_head();
amk_header( 'enquiry' );
?>
<section class="wrap page-intro">
	<?php amk_crumb( 'Enquiry' ); ?>
	<div class="consultation-intro">
		<div>
			<h1>Health research<br><em>enquiries</em></h1>
			<p class="lead">I welcome enquiries from researchers, clinicians, students and organisations about health research, from study design and data analysis to publication. Email me with a short description of your work.</p>
			<a class="button gold" href="<?php echo esc_url( $amk_mail ); ?>">Email <?php echo esc_html( $amk_email ); ?> <span aria-hidden="true">→</span></a>
		</div>
		<img src="<?php echo esc_url( amk_img( 'consultation-workspace.webp' ) ); ?>" srcset="<?php echo esc_attr( amk_img( 'consultation-workspace-600.webp' ) . ' 600w, ' . amk_img( 'consultation-workspace.webp' ) . ' 1000w' ); ?>" sizes="(max-width:800px) calc(100vw - 40px), 600px" width="1000" height="1000" alt="Editorial illustration of researchers reviewing a manuscript together">
	</div>
</section>
<?php
amk_footer();
