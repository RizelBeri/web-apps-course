import { useEffect, useId, useRef } from 'react';
import { createPortal } from 'react-dom';

export default function Modal({ title, onClose, busy = false, children, footer }) {
    const dialogRef = useRef(null);
    const titleId = useId();
    const container = document.getElementById('modal-root');

    if (!container) {
        throw new Error('Не знайдено контейнер #modal-root.');
    }

    useEffect(() => {
        const dialog = dialogRef.current;
        const opener = document.activeElement;
        const previousOverflow = document.body.style.overflow;

        document.body.style.overflow = 'hidden';
        if (!dialog.open) {
            dialog.showModal();
        }

        const target =
            dialog.querySelector('[data-autofocus]') ??
            dialog.querySelector('.modal__body input, .modal__body select, .modal__body textarea');
        target?.focus();

        return () => {
            document.body.style.overflow = previousOverflow;
            if (dialog.open) {
                dialog.close();
            }
            if (opener instanceof HTMLElement && opener.isConnected) {
                opener.focus();
            }
        };
    }, []);

    function requestClose() {
        if (!busy) {
            onClose();
        }
    }

    function handleCancel(event) {
        // Escape: закриття узгоджуємо зі станом React, а не з браузером.
        event.preventDefault();
        requestClose();
    }

    function handleKeyDown(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            requestClose();
        }
    }

    return createPortal(
        <dialog
            ref={dialogRef}
            className="modal"
            aria-labelledby={titleId}
            aria-busy={busy}
            onCancel={handleCancel}
            onKeyDown={handleKeyDown}
        >
            <header className="modal__header">
                <h2 id={titleId} className="modal__title">{title}</h2>
                <button
                    type="button"
                    className="modal__close"
                    aria-label="Закрити вікно"
                    disabled={busy}
                    onClick={requestClose}
                >
                    ×
                </button>
            </header>
            <div className="modal__body">{children}</div>
            {footer && <footer className="modal__footer">{footer}</footer>}
        </dialog>,
        container,
    );
}
