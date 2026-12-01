import Field from './Field';

export default function ProductForm({
    id,
    values,
    errors,
    formError,
    busy,
    categories,
    onChange,
    onSubmit,
}) {
    return (
        <form id={id} onSubmit={onSubmit}>
            {formError && (
                <p className="form-message form-message--error" role="alert">{formError}</p>
            )}
            <fieldset className="form-fieldset" disabled={busy}>
                <Field
                    id={`${id}-title`}
                    label="Назва"
                    value={values.title}
                    onChange={event => onChange('title', event.target.value)}
                    error={errors.title?.[0]}
                    required
                    maxLength={120}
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
                    title="Латинські літери нижнього регістру, цифри й дефіси, наприклад: dragon-tales"
                />
                <Field
                    id={`${id}-category`}
                    as="select"
                    label="Категорія"
                    value={values.category_id}
                    onChange={event => onChange('category_id', event.target.value)}
                    error={errors.category_id?.[0]}
                    required
                >
                    <option value="">Оберіть категорію</option>
                    {categories.map(category => (
                        <option key={category.id} value={String(category.id)}>
                            {category.name}
                        </option>
                    ))}
                </Field>
                <Field
                    id={`${id}-price`}
                    label="Ціна, ₴"
                    type="number"
                    inputMode="decimal"
                    min="0"
                    max="9999999999.99"
                    step="0.01"
                    value={values.price}
                    onChange={event => onChange('price', event.target.value)}
                    error={errors.price?.[0]}
                    required
                />
            </fieldset>
        </form>
    );
}
