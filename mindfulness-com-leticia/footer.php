<?php
/**
 * Theme footer.
 *
 * @package mindfulness-com-leticia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="footer">
	<div class="container footer-grid">
		<div>
			<a class="brand brand-footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-badge">L</span>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
			<p><?php esc_html_e( 'Edtech dedicada a ensinar mindfulness de forma consistente, acessivel e baseada em evidencias.', 'mindfulness-com-leticia' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Links rapidos', 'mindfulness-com-leticia' ); ?></h3>
			<a href="#inicio"><?php esc_html_e( 'Inicio', 'mindfulness-com-leticia' ); ?></a>
			<a href="#beneficios"><?php esc_html_e( 'Beneficios', 'mindfulness-com-leticia' ); ?></a>
			<a href="#aulas"><?php esc_html_e( 'Aulas', 'mindfulness-com-leticia' ); ?></a>
			<a href="#depoimentos"><?php esc_html_e( 'Depoimentos', 'mindfulness-com-leticia' ); ?></a>
			<a href="#inscricao"><?php esc_html_e( 'Inscricao', 'mindfulness-com-leticia' ); ?></a>
		</div>
		<div>
			<h3><?php esc_html_e( 'Programa', 'mindfulness-com-leticia' ); ?></h3>
			<p><?php esc_html_e( 'Mindfulness Essencial', 'mindfulness-com-leticia' ); ?></p>
			<p><?php esc_html_e( 'Respiracao Consciente', 'mindfulness-com-leticia' ); ?></p>
			<p><?php esc_html_e( 'Mindfulness no cotidiano', 'mindfulness-com-leticia' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Contato', 'mindfulness-com-leticia' ); ?></h3>
			<p><?php esc_html_e( 'Condicao antecipada: R$1097', 'mindfulness-com-leticia' ); ?></p>
			<p><?php esc_html_e( 'Valor regular: R$1300', 'mindfulness-com-leticia' ); ?></p>
			<p><?php esc_html_e( 'Vagas limitadas por turma', 'mindfulness-com-leticia' ); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
