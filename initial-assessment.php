<?php
require_once __DIR__ . '/includes/layout.php';
global $pricing, $programs;
$page = [
    'path' => '/initial-assessment',
    'title' => 'Initial Piano Assessment | Fortepiano Academy',
    'description' => 'Book an Initial Piano Assessment at home in Wentworth Point or nearby suburbs to receive a recommended piano program pathway.',
    'schema' => [business_schema(), service_schema('Initial Piano Assessment', '/initial-assessment'), breadcrumb_schema([['label' => 'Home', 'href' => '/'], ['label' => 'Initial Assessment', 'href' => '/initial-assessment']])],
];
$faqs = [
    ['q' => 'Is this a trial lesson?', 'a' => 'It includes real teaching, but its main purpose is assessment and placement.'],
    ['q' => 'Do we need prior experience?', 'a' => 'No. Beginners are welcome.'],
    ['q' => 'Will we get a recommendation afterwards?', 'a' => 'Yes. You receive a recommended program, lesson length and next step within 24 hours.'],
    ['q' => 'Do we need to enrol on the day?', 'a' => 'No. The assessment comes first so you can decide with clarity.'],
    ['q' => 'Can the Initial Assessment take place at our home?', 'a' => 'Yes, subject to availability. Any travel fee for an at-home assessment is quoted and confirmed before booking.'],
];
render_head($page);
render_header('/initial-assessment');
?>
<main>
    <section class="section blog-hero assessment-hero">
        <div class="section__content container">
            <?php render_breadcrumb([['label' => 'Home', 'href' => '/'], ['label' => 'Initial Assessment', 'href' => '/initial-assessment']]); ?>
            <div class="assessment-hero__copy stack gap-m">
                <p class="article-meta">First step</p>
                <h1>Initial Piano Assessment</h1>
                <p class="lead"><?= e(money($pricing['assessment'])) ?> for a 30-minute first lesson at home. We’ll check your suburb and available times before booking.</p>
                <p>During the first lesson, we’ll play together and find a starting point that feels achievable. Afterwards we’ll recommend a lesson length and what to practise first.</p>
                <p>Tell us your suburb, who is learning and what you’d like to achieve. We’ll confirm availability and can give you a tuition estimate before you decide whether to book.</p>
                <p class="assessment-placement-note">Placement is into Foundation (<?= e($programs['foundation']['frequency_short']) ?>) or Development (<?= e($programs['development']['frequency_short']) ?>).</p>
                <a class="btn btn--primary" href="#book"<?= tracking_attrs('book_assessment_click', ['page_type' => 'assessment', 'cta_position' => 'hero', 'cta_label' => 'Book Initial Assessment']) ?>>Book Initial Assessment</a>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="section__content container grid grid--3 grid--gap-l">
            <article class="card card--glass"><h2>What happens</h2><p>Students work through real lesson material, observation, level checks and simple musical tasks that reveal coordination, rhythm, listening and focus.</p></article>
            <article class="card card--glass"><h2>What is assessed</h2><p>Reading, rhythm, posture, hand use, coordination, response to correction, confidence, goals and overall fit.</p></article>
            <article class="card card--glass"><h2>What happens after</h2><p>You receive a recommended program, suggested lesson length and next-step outline within 24 hours.</p></article>
        </div>
    </section>
    <section class="section">
        <div class="section__content container">
            <div class="assessment-enrolment__grid">
                <div class="assessment-enrolment__copy stack gap-s">
                    <p class="article-meta">If continuing</p>
                    <h2>Program Setup and enrolment</h2>
                    <p>Program Setup applies only if you continue. It covers enrolment setup, terms, and preparation of an individual term plan.</p>
                    <p>A clear beginning makes everything easier: enquiry, Initial Assessment, recommendation, Program Setup, individual term plan, then lessons begin.</p>
                    <p>Share your suburb so we can check the route. We will confirm any travel fee before booking.</p>
                    <div class="program-frequency-summary" aria-label="Program lesson frequency comparison">
                        <div><strong>Foundation</strong><span><?= e($programs['foundation']['frequency']) ?></span><p><?= e($programs['foundation']['benefit']) ?></p></div>
                        <div><strong>Development</strong><span><?= e($programs['development']['frequency']) ?></span><p><?= e($programs['development']['benefit']) ?></p></div>
                    </div>
                </div>
                <?php render_contact_form('assessment', 'Ask about lesson times'); ?>
            </div>
        </div>
    </section>
    <section class="section"><div class="section__content container"><header class="section__header center"><h2>Assessment FAQs</h2></header><?php render_faqs($faqs); ?></div></section>
</main>
<?php render_footer(); ?>
