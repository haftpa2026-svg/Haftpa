<?php
/**
 * 404 template.
 *
 * @package HaftPa_Minimal
 */

get_header();
?>
<main id="hp-content" class="hp-main hp-wrap hp-404" role="main">
	<h1><?php esc_html_e( 'صفحه پیدا نشد', 'haftpa' ); ?></h1>
	<p><?php esc_html_e( 'نشانی وارد شده در سایت وجود ندارد. می‌توانید جست‌وجو کنید یا به صفحه اصلی بازگردید.', 'haftpa' ); ?></p>
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="hp-s404"><?php esc_html_e( 'عبارت جست‌وجو', 'haftpa' ); ?></label>
		<input id="hp-s404" type="search" name="s" placeholder="<?php esc_attr_e( 'جست‌وجو…', 'haftpa' ); ?>">
		<button type="submit"><?php esc_html_e( 'جست‌وجو', 'haftpa' ); ?></button>
	</form>
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به صفحه اصلی', 'haftpa' ); ?></a></p>
</main>
<?php
get_footer();
