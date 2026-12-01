export default function RequestMessage({ status, message, onRetry }) {
    const isError = status === 'error';
    const className = isError
        ? 'request-message request-message--error'
        : 'request-message';

    return (
        <div className={className} role={isError ? 'alert' : 'status'}>
            <p>{message}</p>
            {isError && onRetry && (
                <button type="button" className="admin-button" onClick={onRetry}>
                    Спробувати ще раз
                </button>
            )}
        </div>
    );
}
