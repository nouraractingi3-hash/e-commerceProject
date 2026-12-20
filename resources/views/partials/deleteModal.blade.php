{{-- resources/views/partials/delete-modal.blade.php --}}
<style>
    .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(4, 4, 12, 0.7);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s, visibility 0.25s;
        }

    .modal-overlay.open {
            opacity: 1;
            visibility: visible;
        }

    .modal-box {
            position: relative;
            width: 100%;
            max-width: 420px;
            padding: 32px 28px 28px;
            text-align: center;
            color: var(--nav-text);
            background: rgba(18, 18, 38, 0.88);
            border-radius: 22px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, 0.12),
            inset 0 0 0 1px #E2E8F0;
            transform: translateY(16px) scale(0.96);
            transition: transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            overflow: hidden;
        }

    /* خط تحذيري بأعلى الصندوق */
    .modal-box::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #2563EB;
            background-size: 200% 100%;
        }

    .modal-overlay.open .modal-box {
            transform: none;
        }

    .modal-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            background: rgba(244, 63, 94, 0.15);
            border-radius: 50%;
            box-shadow: inset 0 0 0 1.5px rgba(244, 63, 94, 0.45),
            0 0 30px rgba(244, 63, 94, 0.3);
        }

    .modal-box h3 {
            margin-bottom: 8px;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: #1E293B;
        }

    .modal-box p {
            font-size: 14px;
            line-height: 1.6;
            color: var(--nav-muted);
        }

    .modal-box p strong {
            color: #1E293B;
        }

    .modal-warning {
            display: none;
            margin-top: 14px;
            padding: 10px 12px;
            font-size: 13px;
            color: #B45309;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 12px;
        }

    .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 26px;
        }

    .modal-actions button {
            flex: 1;
            padding: 13px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: background 0.25s, box-shadow 0.25s, transform 0.2s;
        }

    .modal-actions button:hover {
            transform: translateY(-2px);
        }

    .modal-actions button:active {
            transform: scale(0.97);
        }

    .modal-actions button:focus-visible {
            outline: 2px solid var(--nav-secondary);
            outline-offset: 3px;
        }

    .modal-actions button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

    .modal-cancel {
            color: var(--nav-text);
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px #E2E8F0;
        }

    .modal-cancel:hover {
            background: #F8FAFC;
            box-shadow: inset 0 0 0 1.5px var(--nav-secondary), 0 0 22px rgba(37, 99, 235, 0.22);
        }

    .modal-confirm {
            color: #1E293B;
            background: linear-gradient(135deg, #F43F5E, #e11d48);
            box-shadow: 0 8px 24px rgba(244, 63, 94, 0.22);
        }

    .modal-confirm:hover {
            box-shadow: 0 12px 32px rgba(244, 63, 94, 0.22);
        }

    @media (max-width: 480px) {
        .modal-box {
            padding: 28px 20px 22px;
        }

        .modal-actions {
            flex-direction: column-reverse;
        }
    }
</style>

<div class="modal-overlay" id="deleteModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
        <div class="modal-icon">🗑️</div>

        <h3 id="deleteTitle">Delete confirmation</h3>
        <p>Are you sure you want to delete <strong id="deleteName"></strong>?<br>This action cannot be undone.</p>
        <div class="modal-warning" id="deleteMessage"></div>

        <form method="post" id="deleteForm">
            @csrf
            @method('DELETE')

            <div class="modal-actions">
                <button type="button" class="modal-cancel" id="deleteCancel">Cancel</button>
                <button type="submit" class="modal-confirm" id="deleteConfirm">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        const overlay = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const nameEl = document.getElementById('deleteName');
        const msgEl = document.getElementById('deleteMessage');
        const cancelBtn = document.getElementById('deleteCancel');
        const confirmBtn = document.getElementById('deleteConfirm');

        function openModal(url, name, message) {
            form.action = url;
            nameEl.textContent = name;
            msgEl.textContent = message || '';
            msgEl.style.display = message ? 'block' : 'none';
            confirmBtn.disabled = false;

            overlay.classList.add('open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            cancelBtn.focus();
        }

        function closeModal() {
            overlay.classList.remove('open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        // أي زر عنده data-delete-url بيفتح المودال
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('[data-delete-url]');

            if (btn) {
                openModal(btn.dataset.deleteUrl, btn.dataset.deleteName, btn.dataset.deleteMessage);
                return;
            }

            if (e.target === overlay) closeModal(); // الضغط على الخلفية
        });

        cancelBtn.addEventListener('click', closeModal);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        // منع الضغط مرتين على Delete
        form.addEventListener('submit', function() {
            confirmBtn.disabled = true;
        });
    })();
</script>
