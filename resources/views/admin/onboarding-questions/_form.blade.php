<form method="POST" action="{{ $action }}" id="qForm">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="row g-4">
        <div class="col-lg-8">

            <div class="sa-card sa-card-body mb-4">
                <h3 class="mb-3"><i class="bi bi-chat-left-text"></i> Question</h3>

                <div class="mb-3">
                    <label class="sa-label">Question Text <span class="text-danger">*</span></label>
                    <textarea name="question" class="sa-input @error('question') is-invalid @enderror"
                              rows="3" required>{{ old('question', $question?->question) }}</textarea>
                    @error('question')<div class="sa-error">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="sa-label">Category</label>
                        <select name="category" class="sa-input">
                            @foreach(['general','terminology','expression','location','lifestyle'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $question?->category) === $cat ? 'selected' : '' }}>
                                {{ ucfirst($cat) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="sa-label">Difficulty</label>
                        <select name="difficulty" class="sa-input">
                            @foreach(['easy','medium','hard'] as $diff)
                            <option value="{{ $diff }}" {{ old('difficulty', $question?->difficulty) === $diff ? 'selected' : '' }}>
                                {{ ucfirst($diff) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="sa-label">Weight</label>
                        <input type="number" name="weight" class="sa-input" value="{{ old('weight', $question?->weight ?? 1) }}" min="1" max="5">
                    </div>
                    <div class="col-md-2">
                        <label class="sa-label">Order</label>
                        <input type="number" name="sort_order" class="sa-input" value="{{ old('sort_order', $question?->sort_order ?? 0) }}" min="0">
                    </div>
                </div>

                <div class="mt-3">
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                               style="width:16px;height:16px;accent-color:var(--sa-red);"
                               {{ old('is_active', $question?->is_active ?? true) ? 'checked' : '' }}>
                        <span class="sa-label mb-0">Active (included in sessions)</span>
                    </label>
                </div>
            </div>

            {{-- Answers --}}
            <div class="sa-card sa-card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="mb-0"><i class="bi bi-list-check"></i> Answer Options</h3>
                    <button type="button" class="sa-btn sa-btn-ghost sa-btn-sm" onclick="addAnswer()">
                        <i class="bi bi-plus-circle"></i> Add Option
                    </button>
                </div>
                <p style="font-size:0.8125rem;color:var(--sa-text-muted);margin-bottom:1rem;">
                    Mark at least one answer as correct. Add 2–8 options.
                </p>

                <div id="answerList">
                    @php
                        $existingAnswers = $question ? $question->answers : collect();
                        $defaultAnswers  = $existingAnswers->count() > 0 ? $existingAnswers : collect([
                            ['text' => '', 'is_correct' => false],
                            ['text' => '', 'is_correct' => false],
                            ['text' => '', 'is_correct' => false],
                            ['text' => '', 'is_correct' => false],
                        ]);
                    @endphp

                    @foreach($defaultAnswers as $ai => $ans)
                    @php
                        $aText    = is_array($ans) ? ($ans['text'] ?? '') : $ans->text;
                        $aCorrect = is_array($ans) ? ($ans['is_correct'] ?? false) : $ans->is_correct;
                    @endphp
                    <div class="sa-answer-row" data-idx="{{ $ai }}">
                        <div class="sa-answer-row-inner">
                            <label class="sa-answer-correct-label" title="Mark as correct answer">
                                <input type="checkbox" name="answers[{{ $ai }}][correct]" value="1"
                                       class="sa-answer-correct-cb"
                                       style="accent-color:var(--sa-success);"
                                       {{ $aCorrect ? 'checked' : '' }}>
                            </label>
                            <input type="text" name="answers[{{ $ai }}][text]"
                                   class="sa-input sa-answer-text"
                                   value="{{ old("answers.{$ai}.text", $aText) }}"
                                   placeholder="Answer option {{ $ai + 1 }}">
                            <button type="button" class="sa-answer-remove" onclick="removeAnswer(this)" title="Remove">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div style="margin-top:0.75rem;font-size:0.75rem;color:var(--sa-text-muted);">
                    <i class="bi bi-check-circle" style="color:var(--sa-success);"></i> Check the box on the left to mark a correct answer
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            <div class="sa-card sa-card-body" style="position:sticky;top:80px;">
                <h3 class="mb-3"><i class="bi bi-eye"></i> Preview</h3>
                <div style="background:var(--sa-bg);border-radius:var(--sa-radius);padding:1rem;">
                    <div style="font-size:0.6875rem;color:var(--sa-text-muted);font-weight:600;margin-bottom:0.5rem;">Question</div>
                    <div id="previewQ" style="font-size:0.9375rem;font-weight:600;color:var(--sa-text);min-height:1.2em;">—</div>
                    <div style="font-size:0.6875rem;color:var(--sa-text-muted);font-weight:600;margin-top:0.875rem;margin-bottom:0.5rem;">Options</div>
                    <div id="previewAnswers" style="font-size:0.8125rem;color:var(--sa-text-secondary);line-height:1.8;"></div>
                </div>
                <div class="d-grid gap-2 mt-3">
                    <button type="submit" class="sa-btn sa-btn-red">
                        <i class="bi bi-check-circle"></i> Save Question
                    </button>
                    <a href="{{ route('admin.onboarding-questions.index') }}" class="sa-btn sa-btn-muted">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
let answerIdx = {{ $question ? $question->answers->count() : 4 }};

function addAnswer() {
    const list = document.getElementById('answerList');
    const div  = document.createElement('div');
    div.className = 'sa-answer-row';
    div.dataset.idx = answerIdx;
    div.innerHTML = `
        <div class="sa-answer-row-inner">
            <label class="sa-answer-correct-label" title="Mark as correct answer">
                <input type="checkbox" name="answers[${answerIdx}][correct]" value="1" class="sa-answer-correct-cb" style="accent-color:var(--sa-success);">
            </label>
            <input type="text" name="answers[${answerIdx}][text]" class="sa-input sa-answer-text" placeholder="Answer option ${answerIdx + 1}">
            <button type="button" class="sa-answer-remove" onclick="removeAnswer(this)" title="Remove">
                <i class="bi bi-x"></i>
            </button>
        </div>`;
    list.appendChild(div);
    answerIdx++;
    updatePreview();
}

function removeAnswer(btn) {
    const row = btn.closest('.sa-answer-row');
    const list = document.getElementById('answerList');
    if (list.querySelectorAll('.sa-answer-row').length <= 2) {
        alert('At least 2 answer options required.');
        return;
    }
    row.remove();
    updatePreview();
}

function updatePreview() {
    const qEl    = document.querySelector('[name="question"]');
    const pq     = document.getElementById('previewQ');
    const pa     = document.getElementById('previewAnswers');

    if (pq) pq.textContent = qEl?.value || '—';

    const rows = document.querySelectorAll('.sa-answer-row');
    let html = '';
    rows.forEach(function (row) {
        const t  = row.querySelector('.sa-answer-text')?.value || '';
        const ok = row.querySelector('.sa-answer-correct-cb')?.checked;
        if (t) html += `<div>${ok ? '✓' : '○'} ${t}</div>`;
    });
    if (pa) pa.innerHTML = html || '<span style="color:var(--sa-text-muted);">No answers yet</span>';
}

document.querySelector('[name="question"]')?.addEventListener('input', updatePreview);
document.getElementById('answerList')?.addEventListener('input', updatePreview);
document.getElementById('answerList')?.addEventListener('change', updatePreview);

updatePreview();
</script>
@endpush
