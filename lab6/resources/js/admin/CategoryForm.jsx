import Field from './Field';

export default function CategoryForm({ id, values, errors, formError, busy, onChange, onSubmit }) {
    return (
        <form id={id} onSubmit={onSubmit}>
            {formError && (
                <p className="form-message form-message--error" role="alert">{formError}</p>
            )}
            <fieldset className="form-fieldset" disabled={busy}>
                <Field
                    id={`${id}-name`}
                    label="Назва"
                    value={values.name}
                    onChange={event => onChange('name', event.target.value)}
                    error={errors.name?.[0]}
                    required
                    maxLength={80}
                />
                <Field
                    id={`${id}-slug`}
                    label="Slug"
                    value={values.slug}
                    onChange={event => onChange('slug', event.target.value)}
                    error={errors.slug?.[0]}
                    required
                    maxLength={255}
                    pattern="[a-z0-9]+(?:-[a-z0-9]+)*"
                    title="Латинські літери нижнього регістру, цифри й дефіси, наприклад: fantasy-books"
                />
            </fieldset>
        </form>
    );
}
