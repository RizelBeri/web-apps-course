import { useEffect, useRef, useState } from 'react';
import { ApiError, requestJson, sendJson } from './api';
import CategoryForm from './CategoryForm';
import Modal from './Modal';
import RequestMessage from './RequestMessage';

const EMPTY_VALUES = { name: '', slug: '' };

function CategoryRow({ category, onEdit }) {
    return (
        <tr>
            <td className="admin-table__id">{category.id}</td>
            <td>{category.name}</td>
            <td><code>{category.slug}</code></td>
            <td className="admin-table__number">
                <button
                    type="button"
                    className="admin-button"
                    aria-label={`Редагувати категорію ${category.name}`}
                    onClick={event => onEdit(category, event)}
                >
                    Редагувати
                </button>
            </td>
        </tr>
    );
}

export default function CategoryIndex() {
    const [attempt, setAttempt] = useState(0);
    const [status, setStatus] = useState('loading');
    const [categories, setCategories] = useState([]);
    const [errorMessage, setErrorMessage] = useState('');
    const [notice, setNotice] = useState('');

    const [modal, setModal] = useState(null);
    const [values, setValues] = useState(EMPTY_VALUES);
    const [errors, setErrors] = useState({});
    const [formError, setFormError] = useState('');
    const [submitting, setSubmitting] = useState(false);
    const submittingRef = useRef(false);

    useEffect(() => {
        const controller = new AbortController();
        setStatus('loading');

        requestJson('/api/categories', controller.signal)
            .then(body => {
                if (controller.signal.aborted) return;
                setCategories(body.data);
                setStatus('ready');
            })
            .catch(error => {
                if (controller.signal.aborted) return;
                setErrorMessage(error.message);
                setStatus('error');
            });

        return () => controller.abort();
    }, [attempt]);

    function openCreate() {
        setNotice('');
        setValues(EMPTY_VALUES);
        setErrors({});
        setFormError('');
        setModal({ mode: 'create' });
    }

    function openEdit(category) {
        setNotice('');
        setValues({ name: category.name, slug: category.slug });
        setErrors({});
        setFormError('');
        setModal({ mode: 'edit', category });
    }

    function closeModal() {
        if (submittingRef.current) return;
        setModal(null);
    }

    function handleChange(field, value) {
        setValues(previous => ({ ...previous, [field]: value }));
    }

    async function handleSubmit(event) {
        event.preventDefault();
        if (submittingRef.current) return;

        submittingRef.current = true;
        setSubmitting(true);
        setErrors({});
        setFormError('');

        const isEdit = modal.mode === 'edit';
        const url = isEdit ? `/api/categories/${modal.category.id}` : '/api/categories';
        const payload = { name: values.name.trim(), slug: values.slug.trim() };

        try {
            await sendJson(isEdit ? 'PATCH' : 'POST', url, payload);
            setModal(null);
            setNotice(isEdit ? 'Зміни збережено.' : 'Категорію створено.');
            setAttempt(previous => previous + 1);
        } catch (error) {
            if (error instanceof ApiError && error.status === 422) {
                setErrors(error.errors ?? {});
                setFormError('Перевірте виділені поля.');
            } else if (error instanceof ApiError) {
                setFormError(error.message);
            } else {
                setFormError(
                    'Не вдалося зв’язатися із сервером. Результат невідомий: перед повторною спробою перевірте, чи запис уже з’явився в списку.',
                );
            }
        } finally {
            submittingRef.current = false;
            setSubmitting(false);
        }
    }

    const title = modal?.mode === 'edit' ? 'Редагування категорії' : 'Нова категорія';

    return (
        <section className="data-panel" aria-labelledby="categories-heading">
            <div className="data-panel__heading">
                <h2 id="categories-heading">Категорії</h2>
                <div className="data-panel__tools">
                    {status === 'ready' && (
                        <span className="count-label">{categories.length} усього</span>
                    )}
                    <button
                        type="button"
                        className="admin-button admin-button--primary"
                        onClick={openCreate}
                    >
                        Додати категорію
                    </button>
                </div>
            </div>

            {notice && status !== 'error' && <RequestMessage status="info" message={notice} />}

            {status === 'loading' && (
                <RequestMessage status="loading" message="Завантаження…" />
            )}
            {status === 'error' && (
                <RequestMessage
                    status="error"
                    message={
                        notice
                            ? `${notice} Але список не вдалося оновити. ${errorMessage}`
                            : `Не вдалося завантажити категорії. ${errorMessage}`
                    }
                    onRetry={() => setAttempt(previous => previous + 1)}
                />
            )}
            {status === 'ready' && categories.length === 0 && (
                <RequestMessage status="empty" message="Категорій поки немає." />
            )}
            {status === 'ready' && categories.length > 0 && (
                <div
                    className="data-panel__scroll"
                    role="region"
                    aria-label="Таблиця категорій"
                    tabIndex={0}
                >
                    <table className="admin-table admin-table--categories">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Назва</th>
                                <th scope="col">Slug</th>
                                <th scope="col" className="admin-table__number">Дії</th>
                            </tr>
                        </thead>
                        <tbody>
                            {categories.map(category => (
                                <CategoryRow key={category.id} category={category} onEdit={openEdit} />
                            ))}
                        </tbody>
                    </table>
                </div>
            )}

            {modal && (
                <Modal
                    title={title}
                    busy={submitting}
                    onClose={closeModal}
                    footer={
                        <>
                            <button
                                type="button"
                                className="admin-button"
                                disabled={submitting}
                                onClick={closeModal}
                            >
                                Скасувати
                            </button>
                            <button
                                type="submit"
                                form="category-form"
                                className="admin-button admin-button--primary"
                                disabled={submitting}
                            >
                                {submitting ? 'Збереження…' : 'Зберегти'}
                            </button>
                        </>
                    }
                >
                    <CategoryForm
                        id="category-form"
                        values={values}
                        errors={errors}
                        formError={formError}
                        busy={submitting}
                        onChange={handleChange}
                        onSubmit={handleSubmit}
                    />
                </Modal>
            )}
        </section>
    );
}
