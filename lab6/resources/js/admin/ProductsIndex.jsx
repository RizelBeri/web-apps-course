import { useEffect, useRef, useState } from 'react';
import { ApiError, requestJson, sendJson } from './api';
import DeleteProductModal from './DeleteProductModal';
import Modal from './Modal';
import ProductForm from './ProductForm';
import RequestMessage from './RequestMessage';

const EMPTY_VALUES = { title: '', slug: '', category_id: '', price: '' };

function formatPrice(price, currency) {
    const amount = Number(price).toLocaleString('uk-UA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return `${amount} ${currency}`;
}

function ProductRow({ product, onEdit, onDelete }) {
    return (
        <tr>
            <td className="admin-table__id">{product.id}</td>
            <td>{product.title}</td>
            <td>{product.category}</td>
            <td>{product.operation}</td>
            <td className="admin-table__number">
                {formatPrice(product.price, product.currency)}
            </td>
            <td>
                <div className="admin-table__actions">
                    <button
                        type="button"
                        className="admin-button"
                        data-edit-id={product.id}
                        aria-label={`Редагувати позицію ${product.title}`}
                        onClick={() => onEdit(product)}
                    >
                        Редагувати
                    </button>
                    <button
                        type="button"
                        className="admin-button admin-button--danger"
                        aria-label={`Видалити позицію ${product.title}`}
                        onClick={() => onDelete(product)}
                    >
                        Видалити
                    </button>
                </div>
            </td>
        </tr>
    );
}

function Pagination({ meta, onPageChange }) {
    return (
        <nav className="pagination" aria-label="Сторінки таблиці">
            <span>
                Показано {meta.from}–{meta.to} з {meta.total}
            </span>
            <div className="pagination__controls">
                <button
                    type="button"
                    className="admin-button"
                    disabled={meta.current_page <= 1}
                    onClick={() => onPageChange(meta.current_page - 1)}
                >
                    Назад
                </button>
                <button
                    type="button"
                    className="admin-button admin-button--primary"
                    disabled={meta.current_page >= meta.last_page}
                    onClick={() => onPageChange(meta.current_page + 1)}
                >
                    Далі
                </button>
            </div>
        </nav>
    );
}

export default function ProductIndex() {
    const [page, setPage] = useState(1);
    const [attempt, setAttempt] = useState(0);
    const [status, setStatus] = useState('loading');
    const [products, setProducts] = useState([]);
    const [meta, setMeta] = useState(null);
    const [errorMessage, setErrorMessage] = useState('');
    const [notice, setNotice] = useState('');
    const [categories, setCategories] = useState([]);

    const [modal, setModal] = useState(null);
    const [values, setValues] = useState(EMPTY_VALUES);
    const [errors, setErrors] = useState({});
    const [formError, setFormError] = useState('');
    const [deleting, setDeleting] = useState(null);
    const [deleteError, setDeleteError] = useState('');
    const [submitting, setSubmitting] = useState(false);

    const submittingRef = useRef(false);
    const headingRef = useRef(null);
    const focusTargetRef = useRef(null);

    useEffect(() => {
        const controller = new AbortController();

        requestJson('/api/categories', controller.signal)
            .then(body => {
                if (controller.signal.aborted) return;
                setCategories(body.data);
            })
            .catch(() => {
                // Без категорій список працює, але в формі не буде варіантів вибору.
            });

        return () => controller.abort();
    }, []);

    useEffect(() => {
        const controller = new AbortController();
        setStatus('loading');

        requestJson(`/api/products?page=${page}`, controller.signal)
            .then(body => {
                if (controller.signal.aborted) return;

                const lastPage = body.meta.last_page;

                // Сторінки більше немає (наприклад, після видалення останнього рядка).
                if (page > lastPage) {
                    setPage(Math.max(lastPage, 1));
                    return;
                }
                if (body.data.length === 0 && page > 1) {
                    setPage(page - 1);
                    return;
                }

                setProducts(body.data);
                setMeta(body.meta);
                setStatus('ready');
            })
            .catch(error => {
                if (controller.signal.aborted) return;
                setErrorMessage(error.message);
                setStatus('error');
            });

        return () => controller.abort();
    }, [page, attempt]);

    // Після повторного читання списку повертаємо фокус: на кнопку зміненого рядка
    // або на заголовок списку, якщо кнопка видаленого рядка зникла.
    useEffect(() => {
        if (status !== 'ready' || focusTargetRef.current === null) return;

        const target = focusTargetRef.current;
        focusTargetRef.current = null;

        const element =
            target.kind === 'edit'
                ? document.querySelector(`[data-edit-id="${target.id}"]`)
                : null;

        (element ?? headingRef.current)?.focus();
    }, [status]);

    function openCreate() {
        setNotice('');
        setValues(EMPTY_VALUES);
        setErrors({});
        setFormError('');
        setModal({ mode: 'create' });
    }

    function openEdit(product) {
        setNotice('');
        setValues({
            title: product.title,
            slug: product.slug,
            category_id: String(product.category_id),
            price: product.price,
        });
        setErrors({});
        setFormError('');
        setModal({ mode: 'edit', product });
    }

    function openDelete(product) {
        setNotice('');
        setDeleteError('');
        setDeleting(product);
    }

    function closeModal() {
        if (submittingRef.current) return;
        setModal(null);
    }

    function closeDelete() {
        if (submittingRef.current) return;
        setDeleting(null);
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
        const url = isEdit ? `/api/products/${modal.product.id}` : '/api/products';
        const payload = {
            title: values.title.trim(),
            slug: values.slug.trim(),
            category_id: Number(values.category_id),
            price: Number(values.price),
        };

        try {
            await sendJson(isEdit ? 'PATCH' : 'POST', url, payload);
            focusTargetRef.current = isEdit ? { kind: 'edit', id: modal.product.id } : null;
            setModal(null);
            setNotice(isEdit ? 'Зміни збережено.' : 'Позицію створено.');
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

    async function handleDelete() {
        if (submittingRef.current) return;

        submittingRef.current = true;
        setSubmitting(true);
        setDeleteError('');

        try {
            await sendJson('DELETE', `/api/products/${deleting.id}`);
            focusTargetRef.current = { kind: 'heading' };
            setNotice(`Позицію «${deleting.title}» видалено.`);
            setDeleting(null);
            setAttempt(previous => previous + 1);
        } catch (error) {
            if (error instanceof ApiError) {
                setDeleteError(error.message);
            } else {
                setDeleteError(
                    'Не вдалося зв’язатися із сервером. Результат невідомий: перевірте список перед повторною спробою.',
                );
            }
        } finally {
            submittingRef.current = false;
            setSubmitting(false);
        }
    }

    const title = modal?.mode === 'edit' ? 'Редагування позиції' : 'Нова позиція';

    return (
        <section className="data-panel" aria-labelledby="products-heading">
            <div className="data-panel__heading">
                <h2 id="products-heading" ref={headingRef} tabIndex={-1}>Позиції</h2>
                <div className="data-panel__tools">
                    {meta && <span className="count-label">{meta.total} усього</span>}
                    <button
                        type="button"
                        className="admin-button admin-button--primary"
                        onClick={openCreate}
                    >
                        Додати позицію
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
                            : `Не вдалося завантажити позиції. ${errorMessage}`
                    }
                    onRetry={() => setAttempt(previous => previous + 1)}
                />
            )}
            {status === 'ready' && products.length === 0 && (
                <RequestMessage
                    status="empty"
                    message="Позицій поки немає. Створіть першу кнопкою «Додати позицію»."
                />
            )}
            {status === 'ready' && products.length > 0 && (
                <>
                    <div
                        className="data-panel__scroll"
                        role="region"
                        aria-label="Таблиця позицій"
                        tabIndex={0}
                    >
                        <table className="admin-table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Назва</th>
                                    <th scope="col">Категорія</th>
                                    <th scope="col">Операція</th>
                                    <th scope="col" className="admin-table__number">Ціна</th>
                                    <th scope="col" className="admin-table__number">Дії</th>
                                </tr>
                            </thead>
                            <tbody>
                                {products.map(product => (
                                    <ProductRow
                                        key={product.id}
                                        product={product}
                                        onEdit={openEdit}
                                        onDelete={openDelete}
                                    />
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <Pagination meta={meta} onPageChange={setPage} />
                </>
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
                                form="product-form"
                                className="admin-button admin-button--primary"
                                disabled={submitting}
                            >
                                {submitting ? 'Збереження…' : 'Зберегти'}
                            </button>
                        </>
                    }
                >
                    <ProductForm
                        id="product-form"
                        values={values}
                        errors={errors}
                        formError={formError}
                        busy={submitting}
                        categories={categories}
                        onChange={handleChange}
                        onSubmit={handleSubmit}
                    />
                </Modal>
            )}

            {deleting && (
                <DeleteProductModal
                    product={deleting}
                    busy={submitting}
                    error={deleteError}
                    onConfirm={handleDelete}
                    onClose={closeDelete}
                />
            )}
        </section>
    );
}
