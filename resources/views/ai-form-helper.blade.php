<!-- AI Form Autofill Helper Modal -->
<div class="ai-helper-trigger-wrapper">
    <button type="button" class="ai-trigger-spark-btn" onclick="openAIFillModal()">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Use AI Autofill
    </button>
</div>

<!-- Modal Container -->
<div id="ai-fill-modal" class="ai-modal-overlay ai-hidden" onclick="closeAIFillModalOnOuterClick(event)">
    <div class="ai-modal-card">
        <!-- Header -->
        <div class="ai-modal-header">
            <h3 class="ai-modal-title">
                <i class="fa-solid fa-wand-magic-sparkles animated-sparkle"></i> SynergyFlow AI Assistant
            </h3>
            <button type="button" class="ai-modal-close-btn" onclick="closeAIFillModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="ai-modal-body">
            <p class="ai-modal-desc">
                Write a quick description of your details below, and the AI will extract the dates, amounts, categories, and reason fields to autofill the form.
            </p>

            <!-- Examples Panel -->
            <div class="ai-examples-panel">
                <span class="examples-lbl"><i class="fa-solid fa-lightbulb"></i> Try telling me:</span>
                <div class="example-pills">
                    @if($formType === 'leave')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">I need to take 3 days off starting tomorrow due to dental surgery recovery</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Requesting casual leave for a family function next Monday for 2 days</button>
                    @elseif($formType === 'invoice')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Project billing amount 125000 PKR online paying client to check due in 15 days for backend optimization api work</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Creating cash invoice of 45000 for project client testing logo mockup</button>
                    @elseif($formType === 'expense')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Office Expense: Bought tea bags and cleaning supplies for 3500 PKR yesterday on cash approved by manager</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Project expense of 15000 online for AWS hosting renewal, approved by Director</button>
                    @elseif($formType === 'target')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Set target of 500000 PKR under OT division from today to end of month</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Assign target 10000 USD for Sales Department for the next 45 days</button>
                    @elseif($formType === 'skill')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Employee is Senior Developer under OT division with a proficiency of 95%</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Assign Marketing Specialist designation with skill score 80% under OES unit</button>
                    @elseif($formType === 'evaluation')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Excellent performance today under OT, designation Lead Developer, rating of 9</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Satisfies all expectations, job designation Manager in OES division, score is 8</button>
                    @elseif($formType === 'purchase_order')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Create OES purchase order for client Microsoft on project Azure, amount 450000 PKR, user email manager@work.com</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Register PO under OT department, project Synergy portal, client IBM, amount 300000 PKR</button>
                    @elseif($formType === 'task')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Assign high priority daily task: API integration for client login, due by end of week under OTT division</button>
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Create low priority weekly task named Database optimization, start date today to next Friday</button>
                    @elseif($formType === 'attendance')
                        <button type="button" class="example-pill" onclick="insertExampleText(this)">Total 22 working days in month, 20 on time days, 1 late less 15, 0 late more 15, 1 absent days</button>
                    @endif
                </div>
            </div>

            <!-- Input area -->
            <div class="ai-input-wrap">
                <textarea id="ai-prompt-input" rows="4" placeholder="Type or paste your prompt here..."></textarea>
            </div>
            
            <!-- Loading Indicator -->
            <div id="ai-loading-indicator" class="ai-loading-indicator ai-hidden">
                <div class="ai-spinner"></div>
                <span>Analyzing details with NLU and preparing form inputs...</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="ai-modal-footer">
            <button type="button" class="ai-modal-btn btn-cancel" onclick="closeAIFillModal()">Cancel</button>
            <button type="button" class="ai-modal-btn btn-generate" onclick="triggerAIOperation()">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Magic Autofill
            </button>
        </div>
    </div>
</div>

<style>
    /* Styling variables scoped for AI Helper */
    .ai-helper-trigger-wrapper {
        margin: 15px 0;
        display: flex;
        justify-content: flex-end;
    }

    .ai-trigger-spark-btn {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 50px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.35);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ai-trigger-spark-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.5);
    }

    .ai-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 105vh; /* Cover taskbars */
        background-color: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: opacity 0.3s ease;
    }

    .ai-modal-card {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        border-radius: 20px;
        width: 550px;
        max-width: 90%;
        overflow: hidden;
        animation: aiModalZoomIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes aiModalZoomIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .ai-modal-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #311042 100%);
        color: white;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ai-modal-title {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .animated-sparkle {
        animation: aiSparkleRotate 3s infinite linear;
        color: #c084fc;
    }

    @keyframes aiSparkleRotate {
        0% { transform: rotate(0deg) scale(1); }
        50% { transform: rotate(180deg) scale(1.2); }
        100% { transform: rotate(360deg) scale(1); }
    }

    .ai-modal-close-btn {
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.7);
        font-size: 20px;
        cursor: pointer;
        transition: color 0.2s;
    }

    .ai-modal-close-btn:hover {
        color: white;
    }

    .ai-modal-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .ai-modal-desc {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.5;
        margin: 0;
    }

    .ai-examples-panel {
        background-color: #f8fafc;
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px dashed #cbd5e1;
    }

    .examples-lbl {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        display: block;
        margin-bottom: 8px;
    }

    .example-pills {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .example-pill {
        background: white;
        border: 1px solid #e2e8f0;
        text-align: left;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        color: #4f46e5;
        transition: all 0.2s;
    }

    .example-pill:hover {
        background-color: #f5f3ff;
        border-color: #c084fc;
    }

    .ai-input-wrap textarea {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px;
        font-size: 13.5px;
        outline: none;
        transition: border 0.2s;
        box-sizing: border-box;
    }

    .ai-input-wrap textarea:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15);
    }

    .ai-loading-indicator {
        display: flex;
        align-items: center;
        gap: 10px;
        justify-content: center;
        background-color: #faf5ff;
        border: 1px solid #f3e8ff;
        color: #7c3aed;
        padding: 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 500;
    }

    .ai-spinner {
        width: 18px;
        height: 18px;
        border: 3px solid rgba(124, 58, 237, 0.2);
        border-top-color: #7c3aed;
        border-radius: 50%;
        animation: aiSpinnerSpin 0.8s infinite linear;
    }

    @keyframes aiSpinnerSpin {
        to { transform: rotate(360deg); }
    }

    .ai-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .ai-modal-btn {
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 600;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-cancel {
        background-color: #f1f5f9;
        color: #475569;
    }

    .btn-cancel:hover {
        background-color: #e2e8f0;
    }

    .btn-generate {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(124, 58, 237, 0.2);
    }

    .btn-generate:hover {
        box-shadow: 0 6px 14px rgba(124, 58, 237, 0.35);
        opacity: 0.95;
    }

    .ai-hidden {
        display: none !important;
    }

    /* Input autofilled highlighting */
    .ai-input-highlight {
        animation: aiHighlightPulse 1.5s ease-out;
    }

    @keyframes aiHighlightPulse {
        0% { background-color: rgba(168, 85, 247, 0.35); box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.5); }
        100% { background-color: transparent; box-shadow: none; }
    }
</style>

<script>
    function openAIFillModal() {
        const modal = document.getElementById('ai-fill-modal');
        if (modal) {
            modal.classList.remove('ai-hidden');
            setTimeout(() => {
                const text = document.getElementById('ai-prompt-input');
                if (text) text.focus();
            }, 100);
        }
    }

    function closeAIFillModal() {
        const modal = document.getElementById('ai-fill-modal');
        if (modal) {
            modal.classList.add('ai-hidden');
        }
    }

    function closeAIFillModalOnOuterClick(e) {
        if (e.target.id === 'ai-fill-modal') {
            closeAIFillModal();
        }
    }

    function insertExampleText(btn) {
        const input = document.getElementById('ai-prompt-input');
        if (input) {
            input.value = btn.innerText;
            input.focus();
        }
    }

    function triggerAIOperation() {
        const inputText = document.getElementById('ai-prompt-input').value.trim();
        if (inputText === '') {
            alert('Please type a description of your form details.');
            return;
        }

        const loader = document.getElementById('ai-loading-indicator');
        if (loader) loader.classList.remove('ai-hidden');

        fetch('/api/ai/parse-form', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                prompt: inputText,
                form_type: '{{ $formType }}'
            })
        })
        .then(res => res.json())
        .then(response => {
            if (loader) loader.classList.add('ai-hidden');
            if (response.success && response.data) {
                applyParsedData(response.data);
                closeAIFillModal();
            } else {
                alert('AI could not extract structured details. Please try typing in a clearer manner.');
            }
        })
        .catch(err => {
            if (loader) loader.classList.add('ai-hidden');
            console.error('AI Form Filler error:', err);
            alert('Error parsing details with AI endpoints.');
        });
    }

    function applyParsedData(data) {
        const formType = '{{ $formType }}';
        
        if (formType === 'leave') {
            // Mapping fields
            const leaveTypeSel = document.getElementById('leave_type');
            if (leaveTypeSel && data.leave_type) {
                leaveTypeSel.value = data.leave_type;
                triggerEvents(leaveTypeSel);
            }

            const startDateInput = document.getElementById('start_date');
            if (startDateInput && data.start_date) {
                startDateInput.value = data.start_date;
                triggerEvents(startDateInput);
            }

            const endDateInput = document.getElementById('end_date');
            if (endDateInput && data.end_date) {
                endDateInput.value = data.end_date;
                triggerEvents(endDateInput);
            }

            const totalDaysSel = document.getElementById('total_days');
            if (totalDaysSel && data.total_days) {
                totalDaysSel.value = data.total_days;
                triggerEvents(totalDaysSel);
            }

            const customDaysInput = document.getElementById('custom_days');
            if (customDaysInput && data.custom_days) {
                customDaysInput.value = data.custom_days;
                triggerEvents(customDaysInput);
            }

            const reasonTextarea = document.getElementById('reason');
            if (reasonTextarea && data.reason) {
                reasonTextarea.value = data.reason;
                triggerEvents(reasonTextarea);
            }
        }
        
        else if (formType === 'invoice') {
            const amountInput = document.querySelector('input[name="amount"]');
            if (amountInput && data.amount) {
                amountInput.value = data.amount;
                triggerEvents(amountInput);
            }

            const payModeSel = document.querySelector('select[name="payment_mode"]');
            if (payModeSel && data.payment_mode) {
                payModeSel.value = data.payment_mode;
                triggerEvents(payModeSel);
            }

            const dueDateInput = document.querySelector('input[name="due_date"]');
            if (dueDateInput && data.due_date) {
                dueDateInput.value = data.due_date;
                triggerEvents(dueDateInput);
            }

            const descTextarea = document.querySelector('textarea[name="description"]');
            if (descTextarea && data.description) {
                descTextarea.value = data.description;
                triggerEvents(descTextarea);
            }
        }
        
        else if (formType === 'expense') {
            const amountInput = document.querySelector('input[name="amount"]');
            if (amountInput && data.amount) {
                amountInput.value = data.amount;
                triggerEvents(amountInput);
            }

            const payModeSel = document.querySelector('select[name="mode_of_payment"]');
            if (payModeSel && data.mode_of_payment) {
                payModeSel.value = data.mode_of_payment;
                triggerEvents(payModeSel);
            }

            const billStatusSel = document.querySelector('select[name="bill_status"]');
            if (billStatusSel && data.bill_status) {
                billStatusSel.value = data.bill_status;
                triggerEvents(billStatusSel);
            }

            const categorySel = document.getElementById('expense_category');
            if (categorySel && data.expense_category) {
                categorySel.value = data.expense_category;
                triggerEvents(categorySel);
            }

            const dateInput = document.querySelector('input[name="date"]');
            if (dateInput && data.date) {
                dateInput.value = data.date;
                triggerEvents(dateInput);
            }

            const commentTextarea = document.querySelector('textarea[name="comment"]');
            if (commentTextarea && data.comment) {
                commentTextarea.value = data.comment;
                triggerEvents(commentTextarea);
            }
        }
        
        else {
            // Generic dynamic key mapper
            for (const [key, val] of Object.entries(data)) {
                let el = document.getElementById(key) || 
                         document.getElementsByName(key)[0] || 
                         document.querySelector(`[name^="${key}"]`) ||
                         document.querySelector(`[id^="${key}"]`);
                if (el) {
                    if (el.tagName === 'SELECT') {
                        let matched = false;
                        for (let option of el.options) {
                            if (option.value.toLowerCase() === String(val).toLowerCase() || 
                                option.text.toLowerCase() === String(val).toLowerCase()) {
                                el.value = option.value;
                                matched = true;
                                break;
                            }
                        }
                    } else {
                        el.value = val;
                    }
                    triggerEvents(el);
                }
            }
        }
    }

    function triggerEvents(element) {
        // Highlight element
        element.classList.add('ai-input-highlight');
        setTimeout(() => {
            element.classList.remove('ai-input-highlight');
        }, 1500);

        // Dispatch input / change event
        const eventChange = new Event('change', { bubbles: true });
        const eventInput = new Event('input', { bubbles: true });
        element.dispatchEvent(eventChange);
        element.dispatchEvent(eventInput);
    }
</script>
