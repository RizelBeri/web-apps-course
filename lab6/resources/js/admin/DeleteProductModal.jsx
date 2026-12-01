import Modal from './Modal';

export default function DeleteProductModal({ product, busy, error, onConfirm, onClose }) {
    return (
        <Modal
            title="Видалення позиції"
            busy={busy}
            onClose={onClose}
            footer={
                <>
                    <button
                        type="button"
                        className="admin-button"
                        data-autofocus
                        disabled={busy}
                        onClick={onClose}
                    >
                        Скасувати
                    </button>
                    <button
                        type="button"
                        className="admin-button admin-button--danger"
                        disabled={busy}
                        onClick={onConfirm}
                    >
                        {busy ? 'Видалення…' : 'Видалити'}
                    </button>
                </>
            }
        >
            <p>
                Видалити позицію <strong>«{product.title}»</strong>? Цю дію не можна скасувати.
            </p>
            {error && (
                <p className="form-message form-message--error" role="alert">{error}</p>
            )}
        </Modal>
    );
}
