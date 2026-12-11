<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="mx-auto flex max-w-5xl flex-col text-center">
        <h1 class="mt-6 text-5xl font-medium tracking-tight [text-wrap:balance] sm:text-6xl"><?php the_title(); ?></h1>

        <?php
        /*
            Agrega la fecha de publicación solo cuando la publicación es un post normal de blog.
            Lo implemento así por si decido implementar un blog a futuro en el portafolio.
            Como soy el único autor no vale la pena dejar el campo de `the_author();`
        */
        ?>
        <?php if(is_singular('post')): ?>
            <time
                datetime="<?php echo get_the_date( 'c' ); ?>"
                itemprop="datePublished"
                class="order-first text-sm"
            >
                <?php echo get_the_date(); ?>
            </time>
        <?php endif; ?>
    </header>

    <?php if ( get_post_type() === 'problem' ) : ?>
        <?php $competences = get_the_terms( get_the_ID(), 'competence' ); ?>
        <?php if ( $competences && ! is_wp_error( $competences ) ) : ?>
            <ul class="mt-10 mx-auto max-w-3xl flex flex-wrap justify-center-safe gap-2">
                <?php foreach ( $competences as $competence ) : ?>
                    <?php
                        $hue = get_term_meta($competence->term_id, '_competence_hue', true);
                        $hue = ($hue !== '') ? intval($hue) : 210;
                    ?>
                    <li
                        style="--hue: <?php echo $hue; ?>;"
                        class="bg-[hsl(var(--hue)_100%_50%)]/70 border border-[hsl(var(--hue)_50%_70%)] rounded px-2 py-1 text-sm"
                    >
                        <a href="<?php echo esc_url( get_term_link( $competence ) ); ?>">
                            <?php echo esc_html( $competence->name ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>

    <?php if(has_post_thumbnail()): ?>
        <div class="mt-10 sm:mt-20 mx-auto max-w-4xl rounded-4xl overflow-hidden">
            <?php the_post_thumbnail('large', ['class' => 'aspect-16/10 w-full object-cover']); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content mx-auto max-w-3xl mt-10 sm:mt-10">
        <?php the_content(); ?>
    </div>
</article>
