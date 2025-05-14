<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Contactus $contactus
 */
$this->layout = 'default';
?>


<div class="contactus form content fs-3"
     style="max-width: 800px; margin: 30px auto;">
    <?= $this->Form->create($contactus) ?>
    <fieldset>
        <legend class="fst-italic fs-2 mb-4">
            <?= __('Please leave your enquiry/message and we will get in touch with you soon.') ?>
        </legend>
        <?php
        echo $this->Form->control('name');
        echo $this->Form->control('email');
        echo $this->Form->control('contact_reason', [
            'type' => 'select',
            'options' => [
                'General Enquiry' => 'General Enquiry',
                'Product Information' => 'Product Information',
                'Wholesale Enquiry' => 'Wholesale Enquiry',
                'Feedback' => 'Feedback',
                'Order Issues' => 'Order Issues',
                'Other' => 'Other',
            ],
            'empty' => '-- Select Reason --',
            'class' => 'form-control fs-3 mb-3',
        ]);
        echo $this->Form->control('message', [
            'type' => 'textarea',
            'style' => 'width: 100%; min-height: 150px;',
            'label' => 'Your message (max 500 words)',
        ]);
        ?>
    </fieldset>

    <div class="mt-3 mb-3">
        <?= $this->Recaptcha->display() ?>
    </div>

    <div>
        <?= $this->Form->button(__('Submit'), ['class' => 'button fs-3']) ?>
        <?= $this->Html->link(
            'Go to Homepage',
            ['controller' => 'Pages', 'action' => 'index'],
            ['class' => 'button button-clear fs-4'],
        ) ?>
    </div>

    <?= $this->Form->end() ?>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the textarea element
        const messageTextarea = document.querySelector('textarea[name="message"]');

        if (messageTextarea) {
            // Create a word count display element with larger font
            const wordCountDisplay = document.createElement('div');
            wordCountDisplay.className = 'word-count-display';
            wordCountDisplay.style.fontSize = '1.2rem';  // Increased font size
            wordCountDisplay.style.fontWeight = 'bold';  // Made bold
            wordCountDisplay.style.padding = '8px 0';    // Added padding
            wordCountDisplay.style.color = '#666';
            messageTextarea.parentNode.insertBefore(wordCountDisplay, messageTextarea.nextSibling);

            // Last valid input storage
            let lastValidInput = '';

            // Function to count words
            function countWords(text) {
                text = text.trim();
                return text === '' ? 0 : text.split(/\s+/).length;
            }

            // Function to update word count display and enforce limit
            function updateWordCount() {
                const text = messageTextarea.value;
                const wordCount = countWords(text);
                const remaining = 500 - wordCount;

                // Update display
                wordCountDisplay.textContent = `${wordCount} words (${remaining} remaining)`;

                if (remaining >= 0) {
                    // Store last valid input that doesn't exceed word limit
                    lastValidInput = text;

                    // Change color when approaching limit
                    if (remaining <= 50) {
                        wordCountDisplay.style.color = '#e67e22';
                    } else {
                        wordCountDisplay.style.color = '#666';
                    }
                } else {
                    // Exceeding limit - restore to last valid input
                    messageTextarea.value = lastValidInput;

                    // Show warning message
                    wordCountDisplay.style.color = '#e74c3c';
                    wordCountDisplay.textContent = `Word limit reached: 500 words maximum!`;

                    // Flash the background to indicate limit reached
                    messageTextarea.style.backgroundColor = '#ffecec';
                    setTimeout(() => {
                        messageTextarea.style.backgroundColor = '';
                    }, 200);
                }
            }

            // Add event listeners
            messageTextarea.addEventListener('input', updateWordCount);
            messageTextarea.addEventListener('paste', function(e) {
                // Short delay to allow paste to complete
                setTimeout(updateWordCount, 10);
            });

            // Add a keydown event to prevent typing when at limit
            messageTextarea.addEventListener('keydown', function(e) {
                const text = messageTextarea.value;
                const wordCount = countWords(text);

                // If we're at 500 words and it's not a control key (like backspace, delete, etc.)
                if (wordCount >= 501 &&
                    !e.ctrlKey && !e.metaKey &&
                    e.key !== 'Backspace' && e.key !== 'Delete' &&
                    e.key !== 'ArrowLeft' && e.key !== 'ArrowRight' &&
                    e.key !== 'ArrowUp' && e.key !== 'ArrowDown' &&
                    e.key !== 'Home' && e.key !== 'End') {

                    // If the selection is empty (not replacing text)
                    if (messageTextarea.selectionStart === messageTextarea.selectionEnd) {
                        e.preventDefault();
                        // Flash the background to indicate limit reached
                        messageTextarea.style.backgroundColor = '#ffecec';
                        setTimeout(() => {
                            messageTextarea.style.backgroundColor = '';
                        }, 200);
                    }
                }
            });

            // Initialize word count display
            updateWordCount();
        }
    });
</script>
