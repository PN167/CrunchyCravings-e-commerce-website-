<?php
$this->setLayout('default');
?>

<section class="py-4 text-center">
    <div class="container text-center">
        <h1 class="display-4 fw-bolder mb-5" style="font-size: xx-large">FAQs</h1>
        <p class="lead fs-3 mx-auto">
            Welcome to our FAQs page! Here are some of the questions we hear most often at CrunchyCravings.
            If you don’t see your question below,
            feel free to call us or drop by the store to chat with our friendly customer‑service team.
        </p>
    </div>
</section>

<section class="faq-accordion pb-5">
    <div class="container">
        <div class="accordion accordion-flush" id="faqAccordion">
            <?php
            $items = [
                'Does Crunchy Cravings do Catering for Special Events?' =>
                    'Yes! We provide gift hampers & baskets fully themed to your event,
                    plus in‑person catering for weddings, birthdays, corporate functions, and more.',
                'How are the crackers made?' =>
                    'Our chefs start at 4am mixing flour, dough, and seasonings, let it rest for an hour,
                    then bake—fresh batches by 8:45am (9:45am weekends), and every two hours thereafter.',
                'Is there an Online Payment System?' =>
                    'Absolutely—our secure checkout lets you browse, select, and pay online.
                    After payment, just pick up your order at any of our stores.',
                'Who makes the Crackers at CrunchyCravings?' =>
                    'We have ten certified chefs with 20+ years of cracker‑making experience,
                    all dedicated to fine‑tuned quality.',
                'Are there any sides which CrunchyCravings supplies?' =>
                    'We offer wine pairings alongside crackers.
                    For larger events, additional sides can be arranged based on notice and availability.',
                'Do your crackers contain any allergens?' =>
                    'Allergen info (gluten, dairy, nuts, etc.) appears on each product page for full transparency.',
                'Do you offer gift packaging or custom orders?' =>
                    'Yes—add gift packaging at checkout. For bulk or custom orders,
                     please use our wholesale enquiry form.',
                'Where can I find nutritional information?' =>
                    'Nutrition facts are displayed on individual product pages. Contact us if you need more details.',
                'I submitted an enquiry. When will I hear back?' =>
                    'Our team responds within 1–4 business days. We appreciate your patience during holiday peaks.',
                'How do I know if an item is in stock?' =>
                    'Real‑time stock levels display on our site.
                    If availability changes post‑purchase, we notify you promptly.',
                'What are your opening hours?' =>
                    'We’re open Monday to Friday from 9AM to 5PM,
                    Saturday from 10AM to 4PM,
                    and closed on Sundays.
                    Holiday hours may vary—any changes will be posted on our website
                    and announced on our social channels.',
            ];

            $i = 0;
            foreach ($items as $question => $answer) :
                $i++;
                ?>
                <div class="accordion-item">
                    <h1 class="accordion-header" id="heading<?= $i ?>">
                        <button
                            class="accordion-button collapsed"
                            style="font-size: 1.25rem"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse<?= $i ?>"
                            aria-expanded="false"
                            aria-controls="collapse<?= $i ?>"
                        >
                            <?= h($question) ?>
                        </button>
                    </h1>
                    <div
                        id="collapse<?= $i ?>"
                        class="accordion-collapse collapse"
                        aria-labelledby="heading<?= $i ?>"
                        data-bs-parent="#faqAccordion"
                    >
                        <div class="accordion-body" style="font-size: 1.5rem; line-height: 1.6;">
                            <?= $answer ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
