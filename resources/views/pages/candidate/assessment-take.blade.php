{{-- resources/views/pages/candidate/assessment-take.blade.php --}}
<x-layouts.candidate_dashboard title="{{ $testAttempt->test->title }} - HireWire">
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Timer functionality
            let totalTime = {{ $testAttempt->test->duration_minutes }} * 60;
            let timer = totalTime;
            const timerElement = document.getElementById('timer');
            
            function updateTimer() {
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;
                timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                
                if (timer <= 0) {
                    // Auto-submit when time runs out
                    document.getElementById('auto-submit-form').submit();
                }
                timer--;
            }
            
            setInterval(updateTimer, 1000);
            
            // Handle answer selection
            document.querySelectorAll('.option-btn').forEach(button => {
                button.addEventListener('click', function() {
                    // Remove selected class from all buttons
                    document.querySelectorAll('.option-btn').forEach(btn => {
                        btn.classList.remove('bg-gradient-primary', 'text-white');
                        btn.classList.add('bg-card', 'border-border', 'hover:bg-accent');
                    });
                    
                    // Add selected class to clicked button
                    this.classList.remove('bg-card', 'border-border', 'hover:bg-accent');
                    this.classList.add('bg-gradient-primary', 'text-white');
                    
                    // Store selected answer
                    document.getElementById('selected_option').value = this.dataset.option;
                });
            });
            
            // Handle next button
            document.getElementById('next-btn').addEventListener('click', function() {
                const selectedOption = document.getElementById('selected_option').value;
                if (!selectedOption) {
                    alert('Please select an answer before proceeding.');
                    return;
                }
                
                const form = document.getElementById('answer-form');
                const formData = new FormData(form);
                
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.completed) {
                        window.location.href = data.result_url;
                    } else {
                        window.location.href = "{{ route('candidate.assessment.take', $testAttempt) }}";
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            });
        });
    </script>
    @endpush

    <div class="min-h-screen bg-neutral">
        <main class="container mx-auto px-4 py-8">
            {{-- Test Header --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-foreground mb-2">{{ $testAttempt->test->title }}</h1>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 text-sm text-muted-foreground">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Time Remaining: <span id="timer" class="font-semibold text-foreground">{{ $testAttempt->test->duration_minutes }}:00</span>
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            Question {{ $testAttempt->answers->count() + 1 }} of {{ $questions->count() }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Marks: {{ $currentQuestion->marks }}
                        </span>
                    </div>
                    
                    {{-- Auto-submit form for when time runs out --}}
                    <form id="auto-submit-form" action="{{ route('candidate.assessment.submit', $testAttempt) }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>

            {{-- Progress bar --}}
            <div class="mb-8">
                <div class="w-full bg-muted rounded-full h-2 mb-2">
                    <div id="progress-bar" class="bg-gradient-primary h-2 rounded-full transition-all duration-300" 
                         style="width: {{ ($testAttempt->answers->count() / $questions->count()) * 100 }}%"></div>
                </div>
                <div class="flex justify-between text-sm text-muted-foreground">
                    <span id="progress-text">{{ $testAttempt->answers->count() }}/{{ $questions->count() }} questions</span>
                    <span>{{ round(($testAttempt->answers->count() / $questions->count()) * 100) }}% complete</span>
                </div>
            </div>

            {{-- Question Card --}}
            <div class="rounded-lg border bg-card text-card-foreground shadow-card border-border mb-8">
                <div class="p-8">
                    {{-- Question Header --}}
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-foreground mb-2">Question {{ $testAttempt->answers->count() + 1 }}</h2>
                        <div class="w-12 h-1 bg-gradient-primary rounded-full"></div>
                    </div>
                    
                    {{-- Question Text --}}
                    <div class="mb-8">
                        <p class="text-lg text-foreground">{{ $currentQuestion->question_text }}</p>
                    </div>

                    {{-- Options --}}
                    <div class="space-y-4 mb-8">
                        @php
                            $options = [
                                'a' => $currentQuestion->option_A,
                                'b' => $currentQuestion->option_B,
                                'c' => $currentQuestion->option_C,
                                'd' => $currentQuestion->option_D,
                            ];
                            
                            // Check if this question was already answered
                            $existingAnswer = $testAttempt->answers->where('question_id', $currentQuestion->id)->first();
                            $selectedOption = $existingAnswer ? $existingAnswer->selected_option : null;
                        @endphp

                        @foreach($options as $key => $option)
                            @if($option)
                                <button type="button" 
                                        class="option-btn w-full p-4 rounded-lg border border-border bg-card text-left hover:bg-accent transition-all duration-200 flex items-start gap-4 {{ $selectedOption === $key ? 'bg-gradient-primary text-white' : '' }}"
                                        data-option="{{ $key }}">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-border bg-background text-foreground font-medium flex-shrink-0">
                                        {{ strtoupper($key) }}
                                    </span>
                                    <span class="text-foreground">{{ $option }}</span>
                                </button>
                            @endif
                        @endforeach
                    </div>

                    {{-- Navigation --}}
                    <div class="flex items-center justify-between pt-6 border-t border-border">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-muted-foreground">Navigate:</span>
                            <div class="flex items-center gap-1">
                                {{-- Previous button --}}
                                @if($testAttempt->answers->count() > 0)
                                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-border bg-card hover:bg-accent text-foreground transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </a>
                                @endif
                                
                                {{-- Question numbers --}}
                                @for($i = 1; $i <= min(5, $questions->count()); $i++)
                                    @php
                                        $isCurrent = $i === ($testAttempt->answers->count() + 1);
                                        $isAnswered = $i <= $testAttempt->answers->count();
                                    @endphp
                                    <a href="#"
                                       class="inline-flex items-center justify-center w-10 h-10 rounded-lg border {{ $isCurrent ? 'border-primary bg-gradient-primary text-white' : ($isAnswered ? 'border-green-500 bg-green-50 text-green-700' : 'border-border bg-card text-foreground') }} hover:bg-accent transition-colors font-medium">
                                        {{ $i }}
                                    </a>
                                @endfor
                                
                                @if($questions->count() > 5)
                                    <span class="text-muted-foreground px-2">...</span>
                                    <a href="#"
                                       class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-border bg-card text-foreground hover:bg-accent transition-colors font-medium">
                                        {{ $questions->count() }}
                                    </a>
                                @endif
                            </div>
                        </div>
                        
                        {{-- Next/Submit button --}}
                        <form id="answer-form" action="{{ route('candidate.assessment.answer', $testAttempt) }}" method="POST">
                            @csrf
                            <input type="hidden" name="question_id" value="{{ $currentQuestion->id }}">
                            <input type="hidden" name="selected_option" id="selected_option" value="{{ $selectedOption }}">
                            
                            @if($testAttempt->answers->count() + 1 < $questions->count())
                                <button type="button" id="next-btn" 
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-11 px-6 btn-glow">
                                    <span>Next Question</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            @else
                                <button type="button" id="next-btn"
                                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-base font-medium ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 bg-gradient-primary text-white shadow-md hover:shadow-elevated hover:scale-[1.02] h-11 px-6 btn-glow">
                                    <span>Submit Test</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

            {{-- Note --}}
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-sm text-blue-700 font-medium">Make sure to answer all questions before time runs out.</p>
                        <p class="text-sm text-blue-600 mt-1">You can navigate between questions using the numbered buttons above.</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-layouts.candidate_dashboard>