<x-layouts.app title="Test - HireWire">
    <div class="min-h-screen bg-neutral">
        {{-- Header with Timer --}}
        <header class="bg-card border-b border-border sticky top-0 z-50 animate-fade-in-down">
            <div class="container mx-auto flex items-center justify-between h-16 px-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-primary flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <span class="text-xl font-semibold text-foreground">{{ $test->job->title }} Assessment</span>
                </div>
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 bg-accent px-4 py-2 rounded-lg animate-pulse-glow" id="timer-container">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-lg font-semibold text-primary" id="timer">{{ $formattedTime }}</span>
                    </div>
                    <div class="text-sm text-muted-foreground">
                        Question <span id="current-question">1</span> of {{ $totalQuestions }}
                    </div>
                </div>
            </div>
            {{-- Progress bar --}}
            <div class="h-1 bg-muted">
                <div id="progress-bar" class="h-full bg-gradient-primary transition-all duration-500 ease-out" style="width: {{ (1 / $totalQuestions) * 100 }}%"></div>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="container mx-auto px-4 py-8 max-w-3xl">
            <form id="test-form" method="POST" action="">
                @csrf
                
                <div class="rounded-lg border bg-card text-card-foreground shadow-elevated border-border opacity-0 animate-scale-in" style="animation-delay: 0.1s">
                    <div class="p-8">
                        {{-- Question Container --}}
                        <div id="question-container">
                            @foreach($questions as $index => $question)
                                <div class="question-slide {{ $index === 0 ? '' : 'hidden' }}" data-question-index="{{ $index }}">
                                    {{-- Question --}}
                                    <div class="mb-8">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-accent text-primary mb-4 transition-all duration-300">
                                            Question {{ $index + 1 }}
                                        </span>
                                        <h2 class="text-xl font-semibold text-foreground">{{ $question->question_text }}</h2>
                                    </div>

                                    {{-- Options --}}
                                    <div class="space-y-3">
                                        @foreach(['a', 'b', 'c', 'd'] as $optionKey => $optionLetter)
                                            @php $optionField = "option_" . $optionLetter; @endphp
                                            @if($question->$optionField)
                                                <div class="option-wrapper flex items-center space-x-3 p-4 rounded-lg border transition-all duration-200 cursor-pointer transform hover:scale-[1.01] border-border hover:border-primary/50 hover:bg-muted hover:shadow-sm"
                                                     data-question-id="{{ $question->id }}" 
                                                     data-option="{{ $optionLetter }}">
                                                    <input 
                                                        type="radio" 
                                                        name="answers[{{ $question->id }}]" 
                                                        value="{{ $optionLetter }}" 
                                                        id="q{{ $question->id }}_{{ $optionLetter }}"
                                                        class="w-4 h-4 text-primary border-gray-300 focus:ring-primary transition-transform duration-200"
                                                    >
                                                    <label for="q{{ $question->id }}_{{ $optionLetter }}" class="flex-1 cursor-pointer text-foreground">
                                                        <span class="font-medium mr-2">{{ strtoupper($optionLetter) }}.</span>
                                                        {{ $question->$optionField }}
                                                    </label>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Navigation --}}
                        <div class="flex items-center justify-between mt-8 pt-6 border-t border-border">
                            <button 
                                type="button" 
                                id="prev-btn"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 hover:scale-105 disabled:hover:scale-100"
                                disabled
                            >
                                Previous
                            </button>
                            
                            <div class="flex items-center gap-2" id="question-dots">
                                @foreach($questions as $index => $question)
                                    <button
                                        type="button"
                                        data-goto="{{ $index }}"
                                        class="question-dot w-8 h-8 rounded-lg text-sm font-medium transition-all duration-200 hover:scale-110 {{ $index === 0 ? 'bg-primary text-primary-foreground shadow-md' : 'bg-muted text-muted-foreground hover:bg-accent' }}"
                                    >
                                        {{ $index + 1 }}
                                    </button>
                                @endforeach
                            </div>
                            
                            <button 
                                type="button" 
                                id="next-btn"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-10 px-10 btn-glow"
                            >
                                Next
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Warning --}}
            <div class="mt-6 flex items-center gap-3 p-4 rounded-lg bg-accent/50 border border-primary/20 opacity-0 animate-fade-in-up" style="animation-delay: 0.3s">
                <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-sm text-muted-foreground">
                    Make sure to answer all questions before time runs out. You can navigate between questions using the numbered buttons above.
                </p>
            </div>
        </main>
    </div>

    @push('scripts')
    <script>
        // Test attempt JavaScript
        let currentQuestion = 0;
        const totalQuestions = {{ $totalQuestions }};
        const timeRemaining = {{ $timeRemaining }};
        let timer = timeRemaining;
        
        // Timer
        const timerInterval = setInterval(() => {
            timer--;
            const minutes = Math.floor(timer / 60);
            const seconds = timer % 60;
            document.getElementById('timer').textContent = 
                `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            
            if (timer <= 0) {
                clearInterval(timerInterval);
                document.getElementById('test-form').submit();
            }
        }, 1000);

        // Question navigation
        function showQuestion(index) {
            document.querySelectorAll('.question-slide').forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== index);
            });
            
            currentQuestion = index;
            document.getElementById('current-question').textContent = index + 1;
            
            // Update progress bar
            const progress = ((index + 1) / totalQuestions) * 100;
            document.getElementById('progress-bar').style.width = progress + '%';
            
            // Update buttons
            document.getElementById('prev-btn').disabled = index === 0;
            document.getElementById('next-btn').textContent = 
                index === totalQuestions - 1 ? 'Submit Test' : 'Next';
            
            // Update question dots
            updateQuestionDots();
        }

        function updateQuestionDots() {
            const dots = document.querySelectorAll('.question-dot');
            dots.forEach((dot, i) => {
                const questionId = {{ json_encode($questions->pluck('id')->toArray()) }}[i];
                const answered = document.querySelector(`input[name="answers[${questionId}]"]:checked`);
                
                dot.classList.remove('bg-primary', 'text-primary-foreground', 'shadow-md', 'bg-accent', 'text-primary', 'bg-muted', 'text-muted-foreground');
                
                if (i === currentQuestion) {
                    dot.classList.add('bg-primary', 'text-primary-foreground', 'shadow-md');
                } else if (answered) {
                    dot.classList.add('bg-accent', 'text-primary');
                } else {
                    dot.classList.add('bg-muted', 'text-muted-foreground');
                }
            });
        }

        // Event listeners
        document.getElementById('prev-btn').addEventListener('click', () => {
            if (currentQuestion > 0) showQuestion(currentQuestion - 1);
        });

        document.getElementById('next-btn').addEventListener('click', () => {
            if (currentQuestion < totalQuestions - 1) {
                showQuestion(currentQuestion + 1);
            } else {
                if (confirm('Are you sure you want to submit the test?')) {
                    document.getElementById('test-form').submit();
                }
            }
        });

        document.querySelectorAll('.question-dot').forEach((dot, index) => {
            dot.addEventListener('click', () => showQuestion(index));
        });

        // Option selection styling
        document.querySelectorAll('.option-wrapper').forEach(wrapper => {
            wrapper.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;
                
                // Update styling for all options in this question
                const questionId = this.dataset.questionId;
                document.querySelectorAll(`.option-wrapper[data-question-id="${questionId}"]`).forEach(opt => {
                    opt.classList.remove('border-primary', 'bg-accent', 'shadow-md');
                    opt.classList.add('border-border');
                });
                
                this.classList.remove('border-border');
                this.classList.add('border-primary', 'bg-accent', 'shadow-md');
                
                updateQuestionDots();
            });
        });

        // Initialize answered questions styling
        document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
            const wrapper = radio.closest('.option-wrapper');
            wrapper.classList.remove('border-border');
            wrapper.classList.add('border-primary', 'bg-accent', 'shadow-md');
        });

        updateQuestionDots();
    </script>
    @endpush
</x-layouts.app>