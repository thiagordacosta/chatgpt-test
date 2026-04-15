<?php
/**
 * Front page template.
 *
 * @package mindfulness-com-leticia
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<header class="hero" id="inicio">
	<div class="container">
		<div class="topbar">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand-badge">L</span>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
			<?php mcl_render_primary_menu(); ?>
			<a class="button button-nav" href="#inscricao"><?php esc_html_e( 'Inscreva-se', 'mindfulness-com-leticia' ); ?></a>
		</div>

		<div class="hero-content">
			<div class="hero-copy">
				<div class="hero-pill"><?php esc_html_e( 'Design leve, acolhedor e contemporaneo', 'mindfulness-com-leticia' ); ?></div>
				<h1><?php esc_html_e( 'Mindfulness com', 'mindfulness-com-leticia' ); ?> <span><?php esc_html_e( 'Leticia', 'mindfulness-com-leticia' ); ?></span></h1>
				<p class="hero-description">
					<?php esc_html_e( 'Uma jornada de atencao plena com aulas ao vivo, pratica guiada e um metodo humano para cultivar calma, foco e regulacao emocional.', 'mindfulness-com-leticia' ); ?>
				</p>
				<div class="hero-actions">
					<a class="button button-primary" href="#inscricao"><?php esc_html_e( 'Comece sua jornada', 'mindfulness-com-leticia' ); ?></a>
					<a class="button button-ghost" href="#aulas"><?php esc_html_e( 'Ver aulas', 'mindfulness-com-leticia' ); ?></a>
				</div>
			</div>

			<div class="hero-showcase">
				<article class="showcase-panel showcase-main">
					<div class="showcase-main-copy">
						<p class="showcase-label"><?php esc_html_e( 'Metodo principal', 'mindfulness-com-leticia' ); ?></p>
						<h2><?php esc_html_e( 'Encontre mais paz interior e reduza o estresse', 'mindfulness-com-leticia' ); ?></h2>
						<p><?php esc_html_e( 'Aprenda a observar pensamentos, emocoes e sensacoes com mais gentileza, clareza e estabilidade.', 'mindfulness-com-leticia' ); ?></p>
					</div>
					<img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&amp;fit=crop&amp;w=900&amp;q=80" alt="<?php esc_attr_e( 'Mulher sorrindo em ambiente claro', 'mindfulness-com-leticia' ); ?>" />
				</article>

				<div class="showcase-cards">
					<article class="showcase-card mint">
						<h3><?php esc_html_e( 'Mindfulness Coaching', 'mindfulness-com-leticia' ); ?></h3>
						<p><?php esc_html_e( 'Pratica personalizada para criar constancia e presenca.', 'mindfulness-com-leticia' ); ?></p>
					</article>
					<article class="showcase-card blue">
						<h3><?php esc_html_e( 'Grupo guiado', 'mindfulness-com-leticia' ); ?></h3>
						<p><?php esc_html_e( 'Aprenda com apoio, troca e exercicios aplicaveis a rotina.', 'mindfulness-com-leticia' ); ?></p>
					</article>
					<article class="showcase-card lime">
						<h3><?php esc_html_e( 'Respiracao', 'mindfulness-com-leticia' ); ?></h3>
						<p><?php esc_html_e( 'Tecnicas simples para reduzir tensao e se recentrar.', 'mindfulness-com-leticia' ); ?></p>
					</article>
				</div>
			</div>
		</div>
	</div>
</header>

<main>
	<section class="section section-light" id="beneficios">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Por que mindfulness?', 'mindfulness-com-leticia' ); ?></p>
				<h2><?php esc_html_e( 'Beneficios que transformam sua vida', 'mindfulness-com-leticia' ); ?></h2>
				<p><?php esc_html_e( 'A pratica regular de mindfulness ajuda a cultivar foco, reduzir estresse, fortalecer o equilibrio emocional e responder com mais consciencia aos desafios do dia a dia.', 'mindfulness-com-leticia' ); ?></p>
			</div>

			<div class="benefits-grid">
				<?php
				$benefits = array(
					array( '01', 'Clareza mental', 'Desenvolva uma mente mais estavel e focada, com menos ruido e mais qualidade de atencao.' ),
					array( '02', 'Bem-estar emocional', 'Aprenda a observar emocoes com mais gentileza, reduzindo reatividade e ampliando autoconsciencia.' ),
					array( '03', 'Foco e concentracao', 'Treine o retorno ao presente e melhore sua capacidade de manter atencao no que realmente importa.' ),
					array( '04', 'Reducao de estresse', 'A pratica ajuda a interromper ciclos automaticos de tensao, ansiedade e sobrecarga.' ),
					array( '05', 'Resiliencia', 'Fortaleça sua capacidade de lidar com pressao, incerteza e mudancas sem perder o centro.' ),
					array( '06', 'Energia mais sustentavel', 'Mindfulness favorece pausas conscientes e uma relacao mais saudavel com ritmo, descanso e produtividade.' ),
				);

				foreach ( $benefits as $benefit ) :
					?>
					<article class="info-card">
						<div class="icon-box"><?php echo esc_html( $benefit[0] ); ?></div>
						<h3><?php echo esc_html( $benefit[1] ); ?></h3>
						<p><?php echo esc_html( $benefit[2] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-soft" id="aulas">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Nossas aulas', 'mindfulness-com-leticia' ); ?></p>
				<h2><?php esc_html_e( 'Escolha sua pratica ideal', 'mindfulness-com-leticia' ); ?></h2>
				<p><?php esc_html_e( 'A jornada foi desenhada para iniciantes e para quem quer retomar a pratica com consistencia, profundidade e acompanhamento.', 'mindfulness-com-leticia' ); ?></p>
			</div>

			<div class="course-grid">
				<?php
				$courses = array(
					array(
						'image'       => 'https://images.unsplash.com/photo-1528715471579-d1bcf0ba5e83?auto=format&fit=crop&w=900&q=80',
						'alt'         => 'Grupo sentado em aula de mindfulness',
						'tag'         => 'Programa principal',
						'rating'      => '4.9',
						'title'       => 'Mindfulness Essencial',
						'description' => 'Fundamentos da atencao plena, praticas guiadas e exercicios para sair do piloto automatico.',
						'footer'      => '8 encontros ao vivo',
					),
					array(
						'image'       => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80',
						'alt'         => 'Pessoa respirando de olhos fechados em ambiente claro',
						'tag'         => 'Pratica guiada',
						'rating'      => '4.8',
						'title'       => 'Respiracao Consciente',
						'description' => 'Tecnicas simples para reduzir tensao, regular o corpo e criar pausas restauradoras no dia.',
						'footer'      => 'Exercicios curtos',
					),
					array(
						'image'       => 'https://images.unsplash.com/photo-1519834022362-c4cfd7ef92d8?auto=format&fit=crop&w=900&q=80',
						'alt'         => 'Pessoa caminhando em local tranquilo',
						'tag'         => 'Aplicacao cotidiana',
						'rating'      => '4.9',
						'title'       => 'Mindfulness no cotidiano',
						'description' => 'Leve a pratica para trabalho, relacoes, decisoes e momentos de sobrecarga com mais clareza.',
						'footer'      => 'Rotina e integracao',
					),
				);

				foreach ( $courses as $course ) :
					?>
					<article class="course-card">
						<img src="<?php echo esc_url( $course['image'] ); ?>" alt="<?php echo esc_attr( $course['alt'] ); ?>" />
						<div class="course-body">
							<div class="course-meta">
								<span class="tag"><?php echo esc_html( $course['tag'] ); ?></span>
								<span class="rating"><?php echo esc_html( $course['rating'] ); ?></span>
							</div>
							<h3><?php echo esc_html( $course['title'] ); ?></h3>
							<p><?php echo esc_html( $course['description'] ); ?></p>
							<div class="course-footer">
								<span><?php echo esc_html( $course['footer'] ); ?></span>
								<a href="#inscricao"><?php esc_html_e( 'Inscrever-se', 'mindfulness-com-leticia' ); ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-light" id="depoimentos">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Depoimentos', 'mindfulness-com-leticia' ); ?></p>
				<h2><?php esc_html_e( 'O que nossos alunos dizem', 'mindfulness-com-leticia' ); ?></h2>
				<p><?php esc_html_e( 'Historias de quem encontrou uma pratica mais consistente, humana e transformadora.', 'mindfulness-com-leticia' ); ?></p>
			</div>

			<div class="testimonial-grid">
				<?php
				$testimonials = array(
					array( 'Depois de poucas semanas, eu ja percebia mais calma antes de reunioes dificeis. A pratica ficou real para a minha rotina.', 'Marina, designer' ),
					array( 'As aulas sao profundas sem serem complicadas. Consegui entender o que fazer, por que fazer e como sustentar no dia a dia.', 'Felipe, lider de produto' ),
					array( 'A forma como a Leticia conduz e muito acolhedora. Eu me senti acompanhada do comeco ao fim.', 'Bianca, empreendedora' ),
					array( 'Eu buscava reduzir ansiedade e encontrei tambem mais presenca, mais foco e uma relacao mais gentil comigo mesma.', 'Camila, advogada' ),
					array( 'As praticas curtas fizeram toda a diferenca. Hoje consigo pausar antes de reagir no automatico.', 'Rafael, analista de dados' ),
					array( 'Foi a primeira vez que mindfulness deixou de parecer abstrato. Virou uma pratica possivel de manter.', 'Juliana, medica' ),
				);

				foreach ( $testimonials as $testimonial ) :
					?>
					<article class="testimonial-card">
						<div class="stars">★★★★★</div>
						<p><?php echo esc_html( '"' . $testimonial[0] . '"' ); ?></p>
						<strong><?php echo esc_html( $testimonial[1] ); ?></strong>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section-soft" id="professora">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Quem conduz', 'mindfulness-com-leticia' ); ?></p>
				<h2><?php esc_html_e( 'Uma professora, uma metodologia, muita profundidade', 'mindfulness-com-leticia' ); ?></h2>
				<p><?php esc_html_e( 'A edtech e conduzida por Leticia Vedolin, pesquisadora e docente com atuacao publica em mindfulness, comportamento e educacao.', 'mindfulness-com-leticia' ); ?></p>
			</div>

			<article class="teacher-card">
				<div class="teacher-avatar">LV</div>
				<div class="teacher-content">
					<h3><?php esc_html_e( 'Leticia Vedolin', 'mindfulness-com-leticia' ); ?></h3>
					<p class="teacher-role"><?php esc_html_e( 'Pesquisadora e professora de mindfulness', 'mindfulness-com-leticia' ); ?></p>
					<p><?php esc_html_e( 'Em fontes publicas, Leticia aparece vinculada a Copenhagen Business School como pesquisadora e lecturer, com estudos sobre mindfulness, atencao, estresse e autorregulacao. Sua abordagem combina base cientifica, didatica clara e pratica acessivel.', 'mindfulness-com-leticia' ); ?></p>
					<ul class="teacher-tags">
						<li><?php esc_html_e( 'Mindfulness', 'mindfulness-com-leticia' ); ?></li>
						<li><?php esc_html_e( 'Pesquisa aplicada', 'mindfulness-com-leticia' ); ?></li>
						<li><?php esc_html_e( 'Educacao', 'mindfulness-com-leticia' ); ?></li>
						<li><?php esc_html_e( 'Pratica guiada', 'mindfulness-com-leticia' ); ?></li>
					</ul>
					<a class="teacher-link" href="https://www.linkedin.com/in/leticia-vedolin/" target="_blank" rel="noreferrer"><?php esc_html_e( 'Ver perfil profissional', 'mindfulness-com-leticia' ); ?></a>
				</div>
			</article>
		</div>
	</section>

	<section class="section section-light section-signup" id="inscricao">
		<div class="container signup-layout">
			<div class="signup-copy">
				<p class="eyebrow"><?php esc_html_e( 'Inscreva-se', 'mindfulness-com-leticia' ); ?></p>
				<h2><?php esc_html_e( 'Comece sua transformacao', 'mindfulness-com-leticia' ); ?></h2>
				<p><?php esc_html_e( 'Preencha o formulario e manifeste interesse na proxima turma. Voce recebera retorno para confirmacao da vaga e orientacoes sobre a condicao antecipada.', 'mindfulness-com-leticia' ); ?></p>
				<ul class="check-list">
					<li><?php esc_html_e( 'Preco regular de R$1300', 'mindfulness-com-leticia' ); ?></li>
					<li><?php esc_html_e( 'Lote antecipado por R$1097', 'mindfulness-com-leticia' ); ?></li>
					<li><?php esc_html_e( 'Turmas reduzidas para acompanhamento proximo', 'mindfulness-com-leticia' ); ?></li>
					<li><?php esc_html_e( 'Praticas guiadas e material de apoio', 'mindfulness-com-leticia' ); ?></li>
				</ul>
			</div>

			<form class="signup-form" id="signup-form">
				<div class="signup-price-banner">
					<div>
						<span><?php esc_html_e( 'Valor regular', 'mindfulness-com-leticia' ); ?></span>
						<strong><?php esc_html_e( 'R$1300', 'mindfulness-com-leticia' ); ?></strong>
					</div>
					<div class="highlight">
						<span><?php esc_html_e( 'Antecipado', 'mindfulness-com-leticia' ); ?></span>
						<strong><?php esc_html_e( 'R$1097', 'mindfulness-com-leticia' ); ?></strong>
					</div>
				</div>

				<label for="name"><?php esc_html_e( 'Nome completo *', 'mindfulness-com-leticia' ); ?></label>
				<input id="name" name="name" type="text" placeholder="<?php esc_attr_e( 'Seu nome completo', 'mindfulness-com-leticia' ); ?>" required />

				<label for="email"><?php esc_html_e( 'E-mail *', 'mindfulness-com-leticia' ); ?></label>
				<input id="email" name="email" type="email" placeholder="<?php esc_attr_e( 'seu@email.com', 'mindfulness-com-leticia' ); ?>" required />

				<label for="phone"><?php esc_html_e( 'Telefone *', 'mindfulness-com-leticia' ); ?></label>
				<input id="phone" name="phone" type="tel" placeholder="<?php esc_attr_e( '(00) 00000-0000', 'mindfulness-com-leticia' ); ?>" required />

				<label for="classType"><?php esc_html_e( 'Aula desejada *', 'mindfulness-com-leticia' ); ?></label>
				<select id="classType" name="classType" required>
					<option value=""><?php esc_html_e( 'Selecione uma aula', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Mindfulness Essencial', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Respiracao Consciente', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Mindfulness no cotidiano', 'mindfulness-com-leticia' ); ?></option>
				</select>

				<label for="experience"><?php esc_html_e( 'Nivel de experiencia *', 'mindfulness-com-leticia' ); ?></label>
				<select id="experience" name="experience" required>
					<option value=""><?php esc_html_e( 'Selecione seu nivel', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Iniciante', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Intermediario', 'mindfulness-com-leticia' ); ?></option>
					<option><?php esc_html_e( 'Ja pratico e quero aprofundar', 'mindfulness-com-leticia' ); ?></option>
				</select>

				<label for="goal"><?php esc_html_e( 'Mensagem (opcional)', 'mindfulness-com-leticia' ); ?></label>
				<textarea id="goal" name="goal" rows="4" placeholder="<?php esc_attr_e( 'Conte seus objetivos com a pratica e seu momento atual.', 'mindfulness-com-leticia' ); ?>"></textarea>

				<button class="button button-submit" type="submit"><?php esc_html_e( 'Enviar inscricao', 'mindfulness-com-leticia' ); ?></button>
				<p class="form-message" id="form-message" aria-live="polite"></p>
			</form>
		</div>
	</section>
</main>

<?php
get_footer();
