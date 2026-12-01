import { createRoot } from 'react-dom/client';
import Dashboard from './admin/Dashboard';
import CategoryIndex from './admin/CategoryIndex';
import ProductIndex from './admin/ProductsIndex';

const screens = {
    overview: Dashboard,
    products: ProductIndex,
    categories: CategoryIndex,
};

const container = document.getElementById('admin-content');
const Screen = screens[container.dataset.screen];

createRoot(container).render(<Screen />);
