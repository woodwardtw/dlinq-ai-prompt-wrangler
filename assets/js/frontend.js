// Front-end JS for DLINQ AI Prompt Wrangler
(function () {
    'use strict';

    function copyAIPrompt() {
        // Find all copy buttons. Use querySelectorAll (returns NodeList with forEach)
        const copyButtons = document.querySelectorAll('.copy-button');
        //alert('copyAIPrompt function loaded');
        if (!copyButtons || copyButtons.length === 0) return;

        copyButtons.forEach(button => {
            // avoid adding multiple listeners
            if (button.dataset.dlinqBound) return;
            button.dataset.dlinqBound = '1';

            button.addEventListener('click', async () => {
                //alert('copy button clicked');
                const promptId = button.dataset.id;
                const promptElement = document.getElementById(`prompt-box-${promptId}`);
                if (!promptElement) {
                    return;
                }

                const promptText = promptElement.innerText || promptElement.textContent || '';
                try {
                    await navigator.clipboard.writeText(promptText);
                    // Insert a temporary copied indicator and remove it after 2s
                    const alertEl = document.createElement('div');
                    alertEl.className = 'copy-alert';
                    alertEl.textContent = 'copied';
                    button.insertAdjacentElement('afterend', alertEl);
                    setTimeout(() => alertEl.remove(), 4000);
                } catch (err) {
                    console.error('copyAIPrompt: failed to copy to clipboard', err);
                }
            });
        });
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', copyAIPrompt);
    } else {
        copyAIPrompt();
    }

})();
