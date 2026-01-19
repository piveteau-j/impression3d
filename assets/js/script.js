document.addEventListener('DOMContentLoaded', function () {
    console.log('Script chargé');

    /* -------------------------------------------------------------------------- */
    /*                               Quiz Interactif                              */
    /* -------------------------------------------------------------------------- */
    initQuiz();

    /* -------------------------------------------------------------------------- */
    /*                                FAQ Accordion                               */
    /* -------------------------------------------------------------------------- */
    initFAQ();

    /* -------------------------------------------------------------------------- */
    /*                             Contact Form / Misc                            */
    /* -------------------------------------------------------------------------- */
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            alert('Merci pour votre demande ! Nous vous contacterons très prochainement.');
            contactForm.reset();
        });
    }
});

/* -------------------------------------------------------------------------- */
/*                               Quiz Function                                */
/* -------------------------------------------------------------------------- */
function initQuiz() {
    const quizContainers = document.querySelectorAll('.quiz-container');

    quizContainers.forEach(quizContainer => {
        console.log('Quiz trouvé');

        let scores = {
            cils: 0,
            ongles: 0,
            naturel: 0,
            glamour: 0,
            rapide: 0,
            complet: 0
        };

        const options = quizContainer.querySelectorAll('.quiz-option');
        const restartBtn = quizContainer.querySelector('.quiz-restart');

        // Reset function
        function resetQuiz() {
            scores = { cils: 0, ongles: 0, naturel: 0, glamour: 0, rapide: 0, complet: 0 };
            quizContainer.querySelectorAll('.quiz-question').forEach(q => q.classList.remove('active'));
            const firstQ = quizContainer.querySelector('[data-question="1"]');
            if (firstQ) firstQ.classList.add('active');
            const resultDiv = quizContainer.querySelector('.quiz-result');
            if (resultDiv) resultDiv.style.display = 'none';
        }

        // Show result function
        function showQuizResult() {
            let resultHtml = '';
            const resultDiv = quizContainer.querySelector('.quiz-result');
            const resultContent = quizContainer.querySelector('.result-content');

            console.log('Scores:', scores);

            if (scores.glamour > scores.naturel) {
                resultHtml = `
                    <div class="result-card">
                        <h4 class="text-xl font-serif text-gold-500 mb-2">🌟 Volume Russe</h4>
                        <p class="text-stone-600 mb-2">Parfait pour vous ! Le volume russe offre un regard intense et glamour.</p>
                        <p class="text-sm"><strong>Prix :</strong> Dès 85€ | <strong>Durée :</strong> 2h - 2h30</p>
                    </div>`;
            } else if (scores.rapide > scores.complet) {
                resultHtml = `
                    <div class="result-card">
                        <h4 class="text-xl font-serif text-gold-500 mb-2">✨ Rehaussement de Cils</h4>
                        <p class="text-stone-600 mb-2">Idéal pour vous ! Effet naturel et rapide, sans extensions.</p>
                        <p class="text-sm"><strong>Prix :</strong> Dès 45€ | <strong>Durée :</strong> 45min - 1h</p>
                    </div>`;
            } else {
                resultHtml = `
                    <div class="result-card">
                        <h4 class="text-xl font-serif text-gold-500 mb-2">💫 Extension Classique</h4>
                        <p class="text-stone-600 mb-2">Parfait pour vous ! Un effet naturel et élégant.</p>
                        <p class="text-sm"><strong>Prix :</strong> Dès 65€ | <strong>Durée :</strong> 1h30 - 2h</p>
                    </div>`;
            }

            if (resultContent) resultContent.innerHTML = resultHtml;
            if (resultDiv) resultDiv.style.display = 'block';
        }

        // Option click handlers
        options.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                console.log('Option cliquée:', this.textContent.trim());

                // Accumulate scores from data attributes
                if (this.dataset.scoreCils) scores.cils++;
                if (this.dataset.scoreOngles) scores.ongles++;
                if (this.dataset.scoreNaturel) scores.naturel++;
                if (this.dataset.scoreGlamour) scores.glamour++;
                if (this.dataset.scoreRapide) scores.rapide++;
                if (this.dataset.scoreComplet) scores.complet++;

                // Get navigation target
                const currentQuestion = this.closest('.quiz-question');
                const nextStep = this.dataset.next;

                console.log('Next step:', nextStep);

                // Hide current question
                if (currentQuestion) {
                    currentQuestion.classList.remove('active');
                }

                // Show next or result
                if (nextStep === 'result') {
                    showQuizResult();
                } else {
                    const nextQuestion = quizContainer.querySelector('.quiz-question[data-question="' + nextStep + '"]');
                    if (nextQuestion) {
                        nextQuestion.classList.add('active');
                    }
                }
            });
        });

        // Restart handler
        if (restartBtn) {
            restartBtn.addEventListener('click', function (e) {
                e.preventDefault();
                resetQuiz();
            });
        }
    });
}

/* -------------------------------------------------------------------------- */
/*                               FAQ Function                                 */
/* -------------------------------------------------------------------------- */
function initFAQ() {
    const faqItems = document.querySelectorAll('.faq-item');

    console.log('FAQ items trouvés:', faqItems.length);

    faqItems.forEach(item => {
        const questionHeader = item.querySelector('.faq-question');

        if (questionHeader) {
            questionHeader.style.cursor = 'pointer'; // Ensure cursor is pointer

            questionHeader.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                console.log('FAQ cliquée:', this.textContent.trim().substring(0, 30));

                const isActive = item.classList.contains('active');

                // Close all other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });

                // Toggle current item
                if (isActive) {
                    item.classList.remove('active');
                } else {
                    item.classList.add('active');
                }
            });
        }
    });
}
