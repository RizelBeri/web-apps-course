export default function Field({ id, label, error, as: Control = 'input', children, ...controlProps }) {
    const errorId = `${id}-error`;

    return (
        <div className="form-field">
            <label htmlFor={id} className="form-field__label">{label}</label>
            <Control
                id={id}
                className="form-field__control"
                aria-invalid={error ? 'true' : undefined}
                aria-describedby={error ? errorId : undefined}
                {...controlProps}
            >
                {children}
            </Control>
            {error && <p id={errorId} className="form-field__error">{error}</p>}
        </div>
    );
}
