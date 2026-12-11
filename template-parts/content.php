<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="">
        <div class="">
            <div class="pt-10 lg:w-2/3 lg:flex-none lg:px-4 lg:pt-0">
            <h2 class="text-3xl font-semibold"><a href="<?php the_permalink(); ?>" class="!no-underline"><?php the_title(); ?></a></h2>
            <div class="mt-6 max-w-2xl text-base">
                <?php the_excerpt(); ?>
            </div>
            <a class="bg-primary hover:bg-transparent text-white hover:text-primary border border-primary justify-center items-center gap-2 !no-underline mt-8 inline-flex rounded px-4 py-1.5 text-sm font-semibold transition" aria-label="<?php echo esc_attr(sprintf(__('Read more: %s', 'tailpress'), get_the_title())); ?>" href="<?php the_permalink(); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-book-fill" viewBox="0 0 16 16">
                    <path d="M8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                </svg>    
                <?php esc_html_e('Details', 'pftheme'); ?>
            </a>
        </div>
    </div>
</article>
