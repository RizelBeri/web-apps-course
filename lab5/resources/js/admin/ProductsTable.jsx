import { useEffect, useState } from 'react';
import { requestJson } from './api';
import RequestMessage from './RequestMessage';

function formatPrice(price, currency) {
    const amount = Number(price).toLocaleString('uk-UA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return `${amount} ${currency}`;
}

function ProductRow({ product }) {
    return (
        <tr>
            <td className="admin-table__id">{product.id}</td>
            <td>{product.title}</td>
            <td>{product.category}</td>
            <td>{product.operation}</td>
            <td className="admin-table__number">
                {formatPrice(product.price, product.currency)}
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

export default function ProductsTable() {
    const [page, setPage] = useState(1);
    const [attempt, setAttempt] = useState(0);
    const [status, setStatus] = useState('loading');
    const [products, setProducts] = useState([]);
    const [meta, setMeta] = useState(null);
    const [errorMessage, setErrorMessage] = useState('');

    useEffect(() => {
        const controller = new AbortController();
        setStatus('loading');

        requestJson(`/api/products?page=${page}`, controller.signal)
            .then(body => {
                if (controller.signal.aborted) return;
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

    return (
        <section className="data-panel" aria-labelledby="products-heading">
            <div className="data-panel__heading">
                <h2 id="products-heading">Позиції</h2>
                {meta && <span className="count-label">{meta.total} усього</span>}
            </div>

            {status === 'loading' && (
                <RequestMessage status="loading" message="Завантаження…" />
            )}
            {status === 'error' && (
                <RequestMessage
                    status="error"
                    message={`Не вдалося завантажити позиції. ${errorMessage}`}
                    onRetry={() => setAttempt(previous => previous + 1)}
                />
            )}
            {status === 'ready' && products.length === 0 && (
                <RequestMessage status="empty" message="Позицій поки немає." />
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
                                </tr>
                            </thead>
                            <tbody>
                                {products.map(product => (
                                    <ProductRow key={product.id} product={product} />
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <Pagination meta={meta} onPageChange={setPage} />
                </>
            )}
        </section>
    );
}
