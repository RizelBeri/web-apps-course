import { createRoot } from 'react-dom/client';
import Dashboard from './admin/Dashboard';
import ProductsTable from './admin/ProductsTable';
import CategoriesTable from './admin/CategoriesTable';

const screens = {
    overview: Dashboard,
    products: ProductsTable,
    categories: CategoriesTable,
};

const container = document.getElementById('admin-content');
const Screen = screens[container.dataset.screen];

createRoot(container).render(<Screen />);
