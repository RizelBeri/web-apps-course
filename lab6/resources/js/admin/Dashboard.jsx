import { useEffect, useState } from 'react';
import { requestJson } from './api';
import RequestMessage from './RequestMessage';

function MetricCard({ label, value, note, iconPath, primary = false }) {
    const className = primary ? 'metric metric--primary' : 'metric';

    return (
        <div className={className}>
            <svg className="metric__icon" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                <path
                    d={iconPath}
                    stroke="currentColor"
                    strokeWidth="1.5"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                />
            </svg>
            <dl>
                <dt>{label}</dt>
                <dd>{value}</dd>
                <dd className="metric__note">{note}</dd>
            </dl>
        </div>
    );
}

export default function Dashboard() {
    const [status, setStatus] = useState('loading');
    const [totals, setTotals] = useState(null);
    const [errorMessage, setErrorMessage] = useState('');
    const [attempt, setAttempt] = useState(0);

    useEffect(() => {
        const controller = new AbortController();
        setStatus('loading');

        Promise.all([
            requestJson('/api/products', controller.signal),
            requestJson('/api/categories', controller.signal),
        ])
            .then(([products, categories]) => {
                if (controller.signal.aborted) return;
                setTotals({
                    products: products.meta.total,
                    categories: categories.data.length,
                });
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
        <div className="dashboard">
            <div className="dashboard__metrics">
                <MetricCard
                    primary
                    label="Усього позицій"
                    value={totals ? totals.products : '—'}
                    note="За даними GET /api/products"
                    iconPath="M4 7l8-4 8 4v10l-8 4-8-4zm0 0 8 4 8-4m-8 4v10"
                />
                <MetricCard
                    label="Категорій"
                    value={totals ? totals.categories : '—'}
                    note="За даними GET /api/categories"
                    iconPath="M4 7h6l2 2h8v9H4zm0 0V5h6l2 2h8v2"
                />
            </div>
            {status === 'loading' && (
                <RequestMessage status="loading" message="Завантаження…" />
            )}
            {status === 'error' && (
                <RequestMessage
                    status="error"
                    message={`Не вдалося завантажити дані. ${errorMessage}`}
                    onRetry={() => setAttempt(previous => previous + 1)}
                />
            )}
        </div>
    );
}
