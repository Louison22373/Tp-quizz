document.addEventListener('DOMContentLoaded', function () {

    const questions = document.querySelectorAll('.question-card');

    let currentQuestion = 0;
    let score = 0;

    const timeLimit = 10;

    let timer;
    let timeLeft;


    function showQuestion(index) {

        questions.forEach(function (question, i) {

            if (i === index) {
                question.style.display = 'block';
            } else {
                question.style.display = 'none';
            }

        });

        startTimer();

    }


    function startTimer() {

        clearInterval(timer);

        timeLeft = timeLimit;

        const currentCard = questions[currentQuestion];

        const timerValue = currentCard.querySelector('.timer-value');

        timerValue.textContent = timeLeft;

        timer = setInterval(function () {

            timeLeft--;

            timerValue.textContent = timeLeft;


            if (timeLeft <= 0) {

                clearInterval(timer);

                timeIsOver();

            }

        }, 1000);

    }


    function timeIsOver() {

        const currentCard = questions[currentQuestion];

        const answers = currentCard.querySelectorAll('.answer');

        const nextButton = currentCard.querySelector('.next-button');

        answers.forEach(function (button) {

            button.disabled = true;

        });

        answers.forEach(function (button) {

            if (button.dataset.correct === '1') {

                button.classList.add('correct');

            }

        });

        const timerValue = currentCard.querySelector('.timer-value');

        timerValue.textContent = 'Temps écoulé !';

        nextButton.disabled = false;

    }

    questions.forEach(function (question) {

        const answers = question.querySelectorAll('.answer');


        const nextButton = document.createElement('button');

        nextButton.type = 'button';

        nextButton.classList.add('next-button');

        nextButton.textContent = 'Question suivante →';

        nextButton.disabled = true;

        question.appendChild(nextButton);


        answers.forEach(function (answer) {

            answer.addEventListener('click', function () {

                clearInterval(timer);

                answers.forEach(function (button) {

                    button.disabled = true;

                });

                const isCorrect =
                    answer.dataset.correct === '1';

                if (isCorrect) {

                    answer.classList.add('correct');

                    score++;

                }

                else {

                    answer.classList.add('incorrect');

                    answers.forEach(function (button) {

                        if (button.dataset.correct === '1') {

                            button.classList.add('correct');

                        }

                    });

                }


                
                nextButton.disabled = false;

            });

        });


        nextButton.addEventListener('click', function () {

            clearInterval(timer);

            currentQuestion++;


            if (currentQuestion < questions.length) {

                showQuestion(currentQuestion);

            } else {

                finishQuiz();

            }

        });

    });

    function finishQuiz() {

        clearInterval(timer);

        const totalQuestions = questions.length;


        const form = document.createElement('form');

        form.method = 'POST';

        form.action = 'enregistrer-score.php';


        const quizInput = document.createElement('input');

        quizInput.type = 'hidden';

        quizInput.name = 'quiz_id';

        quizInput.value = quizId;

        form.appendChild(quizInput);


        const scoreInput = document.createElement('input');

        scoreInput.type = 'hidden';

        scoreInput.name = 'score';

        scoreInput.value = score;

        form.appendChild(scoreInput);


        document.body.appendChild(form);


        form.submit();

    }


    showQuestion(currentQuestion);

});