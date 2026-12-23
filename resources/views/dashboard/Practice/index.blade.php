@extends('dashboard.layouts.index')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+TC:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --study-ink:#211f1b; --study-muted:#756f65; --study-line:#ded9d0; --study-gold:#e0aa35; --study-green:#496f3b; }
        .practice { width:min(920px,calc(100% - 32px)); margin:18px auto 48px; color:var(--study-ink); font-family:Arial,"Noto Sans",sans-serif; }
        .practice-heading-row { display:flex; align-items:center; justify-content:space-between; gap:12px; }
        .practice-title { margin:0 0 6px; color:var(--study-ink); font-size:24px; font-weight:600; }
        .practice-reset { padding:8px 12px; border:1px solid #d8b6ad; border-radius:6px; background:#fff; color:#984336; cursor:pointer; font-size:12px; font-weight:600; white-space:nowrap; }
        .practice-reset:hover { background:#fcf2ef; }
        .practice-description { margin:0 0 20px; color:var(--study-muted); font-size:14px; }
        .practice-tabs { display:flex; gap:8px; margin-bottom:18px; border-bottom:1px solid var(--study-line); }
        .practice-tab { padding:11px 16px; border:0; border-bottom:3px solid transparent; background:transparent; color:#5d6673; cursor:pointer; font-size:14px; }
        .practice-tab.active { border-bottom-color:var(--study-gold); color:#24221e; font-weight:700; }
        .lesson-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:12px; }
        .lesson-card { display:flex; min-height:100px; flex-direction:column; justify-content:space-between; padding:15px 16px; border:1px solid var(--study-line); border-radius:10px; background:#fff; color:var(--study-ink); text-align:left; transition:border-color .15s,box-shadow .15s; }
        .lesson-card:not(:disabled) { cursor:pointer; }
        .lesson-card:not(:disabled):hover { border-color:#d1a43d; box-shadow:0 5px 16px rgba(39,33,20,.08); }
        .lesson-card:disabled { background:#f3f2f0; color:#83817c; }
        .lesson-card strong { font-size:16px; }
        .lesson-card span { color:var(--study-muted); font-size:13px; line-height:1.5; }
        .practice-empty { padding:36px 20px; border:1px solid var(--study-line); border-radius:12px; background:#fff; color:var(--study-muted); text-align:center; }
        .quiz-panel { margin:4px auto 0; }
        .quiz-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
        .quiz-back { display:flex; align-items:center; gap:10px; padding:8px 0; border:0; background:transparent; color:var(--study-ink); cursor:pointer; font-size:15px; }
        .quiz-back span { font-size:24px; line-height:1; }
        .quiz-status { display:flex; align-items:center; justify-content:space-between; margin:0 0 13px; font-size:15px; }
        .quiz-progress { height:12px; margin-bottom:25px; border-radius:99px; background:#efeeeb; }
        .quiz-progress-fill { height:100%; width:0; border-radius:inherit; background:var(--study-green); transition:width .2s ease; }
        .exam-list { display:grid; gap:12px; }
        .exam-question { padding:15px; border:1px solid var(--study-line); border-radius:11px; background:#fff; }
        .exam-question.is-correct { border-color:#9abd8c; }
        .exam-question.is-wrong { border-color:#d7948c; }
        .exam-question-heading { display:flex; align-items:center; gap:13px; margin-bottom:12px; }
        .exam-question-number { color:var(--study-muted); font-size:13px; }
        .exam-character { color:#171614; font:400 38px/1 "Noto Serif TC","Noto Serif CJK TC",serif; }
        .exam-options { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:8px; }
        .exam-option { min-height:43px; padding:7px; border:1px solid #d4cec3; border-radius:6px; background:transparent; color:#171614; cursor:pointer; font:500 15px Arial,sans-serif; }
        .exam-option:hover { background:#f7efd9; }
        .exam-option.is-selected { border-color:#d1a43d; background:#fbf1d8; }
        .exam-option.is-correct { border-color:#7ba36d; background:#e7f0e2; color:#35552c; }
        .exam-option.is-wrong { border-color:#cf796e; background:#f8e7e4; color:#8a3027; }
        .practice-actions { display:flex; align-items:center; gap:12px; margin-top:18px; }
        .exam-submit { min-width:135px; padding:11px 18px; border:0; border-radius:6px; background:var(--study-gold); color:#201f1b; cursor:pointer; font-size:14px; font-weight:700; }
        .exam-submit:disabled { cursor:wait; opacity:.65; }
        .exam-answered { color:var(--study-muted); font-size:13px; }
        .exam-result { margin-top:18px; padding:17px; border:1px solid var(--study-line); border-radius:10px; background:#fff; }
        .exam-result h3 { margin:0 0 7px; font-size:19px; }
        .exam-result p { margin:4px 0; color:var(--study-muted); }
        .exam-result.passed { border-color:#9abd8c; background:#f4f8f1; }
        .exam-result.failed { border-color:#d7948c; background:#fcf5f3; }
        .exam-wrong-list { margin:12px 0 0; padding-left:22px; }
        .exam-wrong-list li { margin:5px 0; }
        .exam-retry { margin-top:14px; padding:9px 15px; border:1px solid #c9a041; border-radius:6px; background:#fff; color:#4b3d1c; cursor:pointer; font-size:14px; font-weight:600; }
        .exam-retry:hover { background:#fbf1d8; }
        @media(max-width:600px) {
            .practice { margin-top:12px; }
            .practice-title { font-size:20px; }
            .practice-tab { padding:10px 8px; font-size:12px; }
            .lesson-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }
            .lesson-card { min-height:88px; padding:11px; }
            .exam-question { padding:11px; }
            .exam-options { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }
    </style>
@endsection

@section('body')
    <section class="practice">
        <div class="practice-heading-row">
            <h1 class="practice-title">Luyện tập chữ Hán</h1>
            <button type="button" class="practice-reset" id="resetAllExams">Reset tất cả bài thi</button>
        </div>
        <p class="practice-description">Mỗi bài có tối đa 20 chữ, xếp theo lượt xuất hiện từ nhiều đến ít. Cần đạt toàn bộ câu đúng để mở bài tiếp theo.</p>
        <div class="practice-tabs" role="tablist" aria-label="Chọn dạng bài thi">
            <button type="button" class="practice-tab active" data-mode="han_viet" role="tab" aria-selected="true">Thi nhận biết Hán Việt</button>
            <button type="button" class="practice-tab" data-mode="quan_hoa" role="tab" aria-selected="false">Thi nhận biết âm Quan Hỏa</button>
        </div>
        <input type="hidden" id="practiceCsrf" value="{{ csrf_token() }}">
        <div id="lessonPicker">
            @if($lessons->isEmpty())
                <div class="practice-empty">Chưa có đủ dữ liệu chữ Hán, Hán Việt và Quan Hỏa để tạo bài học.</div>
            @else
                <div class="lesson-grid" id="lessonGrid"></div>
            @endif
        </div>
        <section class="quiz-panel" id="quizPanel" hidden>
            <div class="quiz-top">
                <button class="quiz-back" type="button" id="quizBack"><span aria-hidden="true">←</span> Danh sách bài</button>
            </div>
            <div class="quiz-status"><strong id="quizHeading"></strong><span id="quizAnswered"></span></div>
            <div class="quiz-progress"><div class="quiz-progress-fill" id="quizProgress"></div></div>
            <div class="exam-list" id="examList"></div>
            <div class="practice-actions" id="examActions">
                <button type="button" class="exam-submit" id="examSubmit">Nộp bài</button>
                <span class="exam-answered" id="examAnswered"></span>
            </div>
            <div id="examResult" hidden></div>
        </section>
    </section>

    <script>
        const lessons = @json($lessons);
        const submitUrl = @json(route('practice.submit'));
        let mode = 'han_viet';
        let selectedLesson = null;
        let selectedAnswers = {};
        let choicesByQuestion = [];
        let submittedResult = null;

        function readingFor(word) {
            return mode === 'han_viet' ? word.han_viet : word.quan_hoa;
        }

        function shuffled(items) {
            const result = [...items];
            for (let i = result.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [result[i], result[j]] = [result[j], result[i]];
            }
            return result;
        }

        function progressFor(lesson) {
            return lesson.progress[mode];
        }

        function renderLessons() {
            const grid = document.getElementById('lessonGrid');
            if (!grid) return;
            grid.replaceChildren();
            lessons.forEach(lesson => {
                const wordCount = lesson.words[mode].length;
                if (!wordCount) return;
                const progress = progressFor(lesson);
                const card = document.createElement('button');
                card.type = 'button';
                card.className = 'lesson-card';
                card.disabled = !progress.unlocked;
                const title = document.createElement('strong');
                title.textContent = lesson.title;
                const detail = document.createElement('span');
                if (!progress.unlocked) detail.textContent = `🔒 Hoàn thành ${lessons[lesson.number - 2].title} để mở khóa`;
                else if (progress.passed) detail.textContent = `Đã đạt ${wordCount}/${wordCount} · Thi ${progress.attempt_count} lần`;
                else if (progress.attempt_count) detail.textContent = `Điểm cao nhất ${progress.best_score}/${wordCount} · Có thể thi lại`;
                else detail.textContent = `${wordCount} chữ · Chưa thi`;
                card.append(title, detail);
                if (progress.unlocked) card.addEventListener('click', () => startLesson(lesson));
                grid.appendChild(card);
            });
        }

        function setMode(nextMode) {
            mode = nextMode;
            document.querySelectorAll('.practice-tab').forEach(tab => {
                const active = tab.dataset.mode === mode;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            document.getElementById('lessonPicker').hidden = false;
            document.getElementById('quizPanel').hidden = true;
            renderLessons();
        }

        function startLesson(lesson) {
            selectedLesson = lesson;
            selectedAnswers = {};
            submittedResult = null;
            const allReadings = [...new Set(lessons.flatMap(item => item.words[mode].map(readingFor)).filter(Boolean))];
            choicesByQuestion = lesson.words[mode].map(word => {
                const correct = readingFor(word);
                return shuffled([correct, ...shuffled(allReadings.filter(reading => reading !== correct)).slice(0, 3)]);
            });
            document.getElementById('lessonPicker').hidden = true;
            document.getElementById('quizPanel').hidden = false;
            document.getElementById('examResult').hidden = true;
            document.getElementById('examActions').hidden = false;
            document.getElementById('examSubmit').disabled = false;
            document.getElementById('examSubmit').textContent = 'Nộp bài';
            renderExam();
        }

        function renderExam() {
            const words = selectedLesson.words[mode];
            document.getElementById('quizHeading').textContent = `${selectedLesson.title} · ${words.length} câu`;
            const answered = Object.keys(selectedAnswers).length;
            document.getElementById('quizAnswered').textContent = `Đã chọn ${answered}/${words.length}`;
            document.getElementById('quizProgress').style.width = `${(answered / words.length) * 100}%`;
            const list = document.getElementById('examList');
            list.replaceChildren();

            words.forEach((word, index) => {
                const question = document.createElement('article');
                question.className = 'exam-question';
                const heading = document.createElement('div');
                heading.className = 'exam-question-heading';
                const number = document.createElement('span');
                number.className = 'exam-question-number';
                number.textContent = `${index + 1}.`;
                const hanzi = document.createElement('span');
                hanzi.className = 'exam-character';
                hanzi.lang = 'zh-Hant';
                hanzi.textContent = word.hanzi;
                heading.append(number, hanzi);
                const options = document.createElement('div');
                options.className = 'exam-options';
                choicesByQuestion[index].forEach(reading => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'exam-option';
                    option.textContent = reading;
                    if (selectedAnswers[word.id] === reading) option.classList.add('is-selected');
                    if (submittedResult) {
                        const correct = readingFor(word);
                        if (reading === correct) option.classList.add('is-correct');
                        else if (selectedAnswers[word.id] === reading) option.classList.add('is-wrong');
                        option.disabled = true;
                    }
                    option.addEventListener('click', () => {
                        selectedAnswers[word.id] = reading;
                        renderExam();
                    });
                    options.appendChild(option);
                });
                if (submittedResult) question.classList.add(selectedAnswers[word.id] === readingFor(word) ? 'is-correct' : 'is-wrong');
                question.append(heading, options);
                list.appendChild(question);
            });
        }

        function showResult(result) {
            submittedResult = result;
            renderExam();
            document.getElementById('examActions').hidden = true;
            const resultPanel = document.getElementById('examResult');
            resultPanel.hidden = false;
            resultPanel.className = `exam-result ${result.passed ? 'passed' : 'failed'}`;
            const heading = document.createElement('h3');
            heading.textContent = result.passed ? 'Đạt bài học!' : 'Chưa đạt bài học';
            const score = document.createElement('p');
            score.textContent = `Kết quả: ${result.score}/${result.total} câu đúng.`;
            const gate = document.createElement('p');
            gate.textContent = result.passed ? 'Bài tiếp theo đã được mở khóa.' : `Cần đúng ${result.total}/${result.total} câu để mở bài tiếp theo.`;
            resultPanel.replaceChildren(heading, score, gate);
            if (result.wrong_answers.length) {
                const wrongHeading = document.createElement('p');
                wrongHeading.textContent = 'Các chữ cần ôn lại:';
                const wrongList = document.createElement('ul');
                wrongList.className = 'exam-wrong-list';
                result.wrong_answers.forEach(item => {
                    const row = document.createElement('li');
                    row.textContent = `${item.hanzi}: bạn chọn “${item.selected}”, đáp án đúng “${item.correct}”`;
                    wrongList.appendChild(row);
                });
                resultPanel.append(wrongHeading, wrongList);
            }
            const retryButton = document.createElement('button');
            retryButton.type = 'button';
            retryButton.className = 'exam-retry';
            retryButton.textContent = 'Thi lại bài này';
            retryButton.addEventListener('click', () => startLesson(selectedLesson));
            resultPanel.appendChild(retryButton);
            const progress = selectedLesson.progress[mode];
            progress.attempt_count++;
            progress.best_score = Math.max(progress.best_score || 0, result.score);
            progress.passed = progress.passed || result.passed;
            if (result.passed) {
                const nextLesson = lessons.find(lesson => lesson.number === selectedLesson.number + 1);
                if (nextLesson && nextLesson.words[mode].length) nextLesson.progress[mode].unlocked = true;
            }
        }

        document.querySelectorAll('.practice-tab').forEach(tab => tab.addEventListener('click', () => setMode(tab.dataset.mode)));
        document.getElementById('resetAllExams').addEventListener('click', async () => {
            const confirmation = await Swal.fire({
                title: 'Reset tất cả bài thi?',
                text: 'Lịch sử và đáp án đã nộp của tài khoản hiện tại sẽ bị xóa. Các bài của bạn sẽ trở về trạng thái chưa thi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Reset tất cả',
                cancelButtonText: 'Hủy',
                confirmButtonColor: '#b8493b',
            });
            if (!confirmation.isConfirmed) return;
            try {
                const response = await fetch(@json(route('practice.reset')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('practiceCsrf').value,
                    },
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Không reset được bài thi.');
                await Swal.fire('Đã reset', `Đã xóa ${result.deleted_attempts} lượt thi.`, 'success');
                window.location.reload();
            } catch (error) {
                Swal.fire('Lỗi', error.message, 'error');
            }
        });
        document.getElementById('quizBack').addEventListener('click', () => {
            document.getElementById('quizPanel').hidden = true;
            document.getElementById('lessonPicker').hidden = false;
            renderLessons();
        });
        document.getElementById('examSubmit').addEventListener('click', async () => {
            const words = selectedLesson.words[mode];
            const total = words.length;
            if (Object.keys(selectedAnswers).length !== total) {
                document.getElementById('examAnswered').textContent = `Hãy trả lời đủ ${total} câu trước khi nộp bài.`;
                return;
            }
            const button = document.getElementById('examSubmit');
            button.disabled = true;
            button.textContent = 'Đang nộp...';
            document.getElementById('examAnswered').textContent = '';
            try {
                const response = await fetch(submitUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('practiceCsrf').value,
                    },
                    body: JSON.stringify({
                        study_lesson_id: selectedLesson.id,
                        mode,
                        answers: words.map(word => ({ word_id: word.id, reading: selectedAnswers[word.id] })),
                    }),
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Không nộp được bài thi.');
                showResult(result);
            } catch (error) {
                button.disabled = false;
                button.textContent = 'Nộp bài';
                document.getElementById('examAnswered').textContent = error.message;
            }
        });
        renderLessons();
    </script>
@endsection
