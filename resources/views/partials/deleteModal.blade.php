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
        background: rgba(17, 24, 39, 0.55);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s, visibility 0.2s;
    }

    .modal-overlay.open {
        opacity: 1;
        visibility: visible;
    }

    .modal-box {
        width: 100%;
        max-width: 420px;
        padding: 28px;
        text-align: center;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
        transform: translateY(12px) scale(0.97);
        transition: transform 0.2s;
        font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
    }

    .modal-overlay.open .modal-box {
        transform: none;
    }

    .modal-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        background: #fee2e2;
        border-radius: 50%;
    }

    .modal-box h3 {
        margin-bottom: 8px;
        font-size: 20px;
        color: #1f2937;
    }

    .modal-box p {
        font-size: 14px;
        line-height: 1.6;
        color: #6b7280;
    }

    .modal-box p strong {
        color: #1f2937;
    }

    .modal-warning {
        display: none;
        margin-top: 12px;
        padding: 10px 12px;
        font-size: 13px;
        color: #b45309;
        background: #fef3c7;
        border-radius: 10px;
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }

    .modal-actions button {
        flex: 1;
        padding: 12px;
        font-size: 15px;
        font-weight: 600;
        font-family: inherit;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.1s;
    }

    .modal-actions button:hover {
        opacity: 0.9;
    }

    .modal-actions button:active {
        transform: scale(0.97);
    }

    .modal-actions button:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .modal-cancel {
        color: #374151;
        background: #e5e7eb;
    }

    .modal-confirm {
        color: #fff;
        background: #dc2626;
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
