document.querySelectorAll('[data-quiz-open]').forEach((trigger) => {
    const dialog = document.getElementById(trigger.dataset.quizOpen);
    const closeButton = dialog.querySelector('[data-quiz-close]');

    trigger.disabled = false;

    trigger.addEventListener('click', () => {
        if (!dialog.open) dialog.showModal();
    });

    closeButton.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => trigger.focus());
});

document.querySelectorAll('[data-quiz]').forEach((form) => {
    const questions = Array.from(form.querySelectorAll('.quiz-question'));
    const submitButton = form.querySelector('[type="submit"]');
    const retryButton = form.querySelector('[type="reset"]');
    const result = form.querySelector('.quiz-result');

    submitButton.disabled = false;

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!form.reportValidity()) return;

        let score = 0;

        questions.forEach((question) => {
            const selected = question.querySelector('input:checked');
            const correct = selected.value === question.dataset.answer;

            if (correct === true) score += 1;

            question.dataset.correct = String(correct);
            question.querySelector('[data-quiz-verdict]').textContent = correct ? 'Correct!' : 'Not quite.';
            question.querySelector('.quiz-feedback').hidden = false;
            question.disabled = true;
        });

        const message = score === questions.length ? 'All correct! You’re ready for the next topic.' : 'Review the explanations, then give it another try.';
        result.textContent = `You scored ${score} out of ${questions.length}. ${message}`;
        submitButton.disabled = true;
        retryButton.hidden = false;
    });

    form.addEventListener('reset', () => {
        questions.forEach((question) => {
            question.disabled = false;
            delete question.dataset.correct;
            question.querySelector('.quiz-feedback').hidden = true;
            question.querySelector('[data-quiz-verdict]').textContent = '';
        });

        result.textContent = '';
        submitButton.disabled = false;
        retryButton.hidden = true;
        questions[0].querySelector('input').focus();
    });
});
