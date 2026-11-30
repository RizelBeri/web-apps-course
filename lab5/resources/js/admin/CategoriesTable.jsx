import { useEffect, useState } from 'react';
import { requestJson } from './api';
import RequestMessage from './RequestMessage';

function CategoryRow({ category }) {
    return (
        <tr>
            <td className="admin-table__id">{category.id}</td>
            <td>{category.name}</td>
            <td><code>{category.slug}</code></td>
        </tr>
    );
}

export default function CategoriesTable() {
    const [attempt, setAttempt] = useState(0);
    const [status, setStatus] = useState('loading');
    const [categories, setCategories] = useState([]);
    const [errorMessage, setErrorMessage] = useState('');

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

    return (
        <section className="data-panel" aria-labelledby="categories-heading">
            <div className="data-panel__heading">
                <h2 id="categories-heading">Категорії</h2>
                {status === 'ready' && (
                    <span className="count-label">{categories.length} усього</span>
                )}
            </div>

            {status === 'loading' && (
                <RequestMessage status="loading" message="Завантаження…" />
            )}
            {status === 'error' && (
                <RequestMessage
                    status="error"
                    message={`Не вдалося завантажити категорії. ${errorMessage}`}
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
                            </tr>
                        </thead>
                        <tbody>
                            {categories.map(category => (
                                <CategoryRow key={category.id} category={category} />
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </section>
    );
}
