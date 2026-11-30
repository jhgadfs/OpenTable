async function adminRequest(resource, method = 'GET', data = null) {
    const options = { method, headers: {} };
    if (data !== null) {
        options.headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(data);
    }

    const response = await fetch(
        `index.php?controller=admin&action=api&function=${encodeURIComponent(resource)}`,
        options
    );
    const result = await response.json();
    if (!response.ok) {
        throw new Error(result.error || 'The request failed.');
    }
    return result;
}

function addCell(row, value) {
    const cell = document.createElement('td');
    cell.textContent = value ?? '';
    row.append(cell);
    return cell;
}

function addActionButton(cell, label, callback, secondary = false) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = secondary ? 'admin-row-button secondary' : 'admin-row-button';
    button.textContent = label;
    button.addEventListener('click', callback);
    cell.append(button);
}

class Products {
    constructor() {
        this.body = document.getElementById('products-table-body');
        this.message = document.getElementById('products-message');
    }

    async load() {
        this.message.textContent = 'Loading products...';
        try {
            const products = await adminRequest('products');
            this.body.replaceChildren();
            products.forEach(product => {
                const row = document.createElement('tr');
                addCell(row, product.id);
                addCell(row, product.nombre);
                addCell(row, product.categoria);
                addCell(row, `${product.precio} €`);
                addCell(row, Number(product.activo) === 1 ? 'Active' : 'Inactive');
                const actions = addCell(row, '');
                addActionButton(actions, 'Edit', () => this.edit(product), true);
                if (Number(product.activo) === 1) {
                    addActionButton(actions, 'Deactivate', () => this.deactivate(product.id));
                }
                this.body.append(row);
            });
            this.message.textContent = products.length ? `${products.length} products` : 'No products found.';
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async add() {
        const product = this.askForProduct();
        if (product === null) return;
        try {
            await adminRequest('products', 'POST', product);
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async edit(existingProduct) {
        const product = this.askForProduct(existingProduct);
        if (product === null) return;
        product.id = existingProduct.id;
        try {
            await adminRequest('products', 'PUT', product);
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    askForProduct(existing = null) {
        const name = prompt('Product name:', existing?.nombre ?? '');
        if (name === null) return null;
        const categoryId = prompt('Category ID:', existing?.categoria_id ?? '');
        if (categoryId === null) return null;
        const price = prompt('Price:', existing?.precio ?? '');
        if (price === null) return null;
        const description = prompt('Description (optional):', existing?.descripcion ?? '');
        if (description === null) return null;
        const image = prompt('Image path (optional):', existing?.imagen ?? '');
        if (image === null) return null;

        return {
            nombre: name,
            categoria_id: Number(categoryId),
            precio: Number(price),
            descripcion: description,
            imagen: image
        };
    }

    async deactivate(id) {
        if (!confirm('Deactivate this product? It will no longer appear on the menu.')) return;
        try {
            await adminRequest('products', 'DELETE', { id });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }
}

class Categories {
    constructor() {
        this.body = document.getElementById('categories-table-body');
        this.message = document.getElementById('categories-message');
    }

    async load() {
        this.message.textContent = 'Loading categories...';
        try {
            const categories = await adminRequest('categories');
            this.body.replaceChildren();
            categories.forEach(category => {
                const row = document.createElement('tr');
                addCell(row, category.id);
                addCell(row, category.nombre);
                addCell(row, category.descripcion);
                addCell(row, Number(category.activa) === 1 ? 'Active' : 'Inactive');
                const actions = addCell(row, '');
                addActionButton(actions, 'Edit', () => this.edit(category), true);
                if (Number(category.activa) === 1) {
                    addActionButton(actions, 'Deactivate', () => this.deactivate(category.id));
                }
                this.body.append(row);
            });
            this.message.textContent = categories.length ? `${categories.length} categories` : 'No categories found.';
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async add() {
        const category = this.askForCategory();
        if (category === null) return;
        try {
            await adminRequest('categories', 'POST', category);
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async edit(existing) {
        const category = this.askForCategory(existing);
        if (category === null) return;
        category.id = existing.id;
        try {
            await adminRequest('categories', 'PUT', category);
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    askForCategory(existing = null) {
        const nombre = prompt('Category name:', existing?.nombre ?? '');
        if (nombre === null) return null;
        const descripcion = prompt('Description (optional):', existing?.descripcion ?? '');
        if (descripcion === null) return null;
        return { nombre, descripcion };
    }

    async deactivate(id) {
        if (!confirm('Deactivate this category?')) return;
        try {
            await adminRequest('categories', 'DELETE', { id });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        } 
    }
}

class Orders {
    constructor() {
        this.body = document.getElementById('orders-table-body');
        this.message = document.getElementById('orders-message');
    }

    async load() {
        this.message.textContent = 'Loading orders...';
        try {
            const orders = await adminRequest('orders');
            this.body.replaceChildren();
            orders.forEach(order => {
                const row = document.createElement('tr');
                addCell(row, order.id);
                addCell(row, order.usuario);
                addCell(row, order.fecha_pedido);
                addCell(row, `${order.total} €`);
                addCell(row, order.estado);
                addCell(row, order.estado_pago);
                const actions = addCell(row, '');
                addActionButton(actions, 'Change status', () => this.changeStatus(order), true);
                this.body.append(row);
            });
            this.message.textContent = orders.length ? `${orders.length} orders` : 'No orders found.';
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async changeStatus(order) {
        const states = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];
        const status = prompt(`New status (${states.join(', ')}):`, order.estado);
        if (status === null) return;
        try {
            await adminRequest('orders', 'PUT', { id: order.id, estado: status });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }
}

class Users {
    constructor() {
        this.body = document.getElementById('users-table-body');
        this.message = document.getElementById('users-message');
    }

    async load() {
        this.message.textContent = 'Loading users...';
        try {
            const users = await adminRequest('users');
            this.body.replaceChildren();
            users.forEach(user => {
                const row = document.createElement('tr');
                addCell(row, user.id);
                addCell(row, user.nombre);
                addCell(row, user.email);
                addCell(row, user.telefono);
                addCell(row, user.rol);
                const actions = addCell(row, '');
                addActionButton(actions, 'Edit', () => this.edit(user), true);
                addActionButton(actions, 'Delete', () => this.delete(user.id));
                this.body.append(row);
            });
            this.message.textContent = users.length ? `${users.length} users` : 'No users found.';
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async add() {
        const nombre = prompt('User name:');
        if (nombre === null) return;
        const email = prompt('Email address:');
        if (email === null) return;
        const password = prompt('Temporary password (at least 8 characters):');
        if (password === null) return;
        try {
            await adminRequest('users', 'POST', { nombre, email, password });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async edit(user) {
        const nombre = prompt('Name:', user.nombre);
        if (nombre === null) return;
        const email = prompt('Email:', user.email);
        if (email === null) return;
        const telefono = prompt('Phone (optional):', user.telefono ?? '');
        if (telefono === null) return;
        const direccion = prompt('Address (optional):', user.direccion ?? '');
        if (direccion === null) return;
        const rol = prompt('Role (usuario or admin):', user.rol);
        if (rol === null) return;
        try {
            await adminRequest('users', 'PUT', { id: user.id, nombre, email, telefono, direccion, rol });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }

    async delete(id) {
        if (!confirm('Delete this user? Users with existing orders cannot be deleted.')) return;
        try {
            await adminRequest('users', 'DELETE', { id });
            await this.load();
        } catch (error) {
            this.message.textContent = error.message;
        }
    }
}

class AdminView {
    constructor() {
        this.overview = document.getElementById('admin-overview');
        this.sections = document.querySelectorAll('.admin-detail');
        this.managers = {
            products: new Products(),
            categories: new Categories(),
            orders: new Orders(),
            users: new Users()
        };
    }

    initialize() {
        document.querySelectorAll('[data-admin-section]').forEach(button => {
            button.addEventListener('click', () => this.openSection(button.dataset.adminSection));
        });
        document.querySelectorAll('[data-admin-back]').forEach(button => {
            button.addEventListener('click', () => this.showDashboard());
        });
        document.querySelectorAll('[data-add]').forEach(button => {
            button.addEventListener('click', () => this.managers[button.dataset.add].add());
        });
        this.loadCounters();
    }

    openSection(sectionName) {
        this.overview.hidden = true;
        this.sections.forEach(section => {
            section.hidden = section.id !== `admin-section-${sectionName}`;
        });
        this.managers[sectionName].load();
    }

    showDashboard() {
        this.overview.hidden = false;
        this.sections.forEach(section => section.hidden = true);
    }

    loadCounters() {
        adminRequest('todos')
            .then(counts => {
                document.getElementById('productsCounter').textContent = counts.products;
                document.getElementById('usersCounter').textContent = counts.users;
                document.getElementById('categoriesCounter').textContent = counts.categories;
                document.getElementById('ordersCounter').textContent = counts.orders;
            })
            .catch(error => console.error(error));
    }
}

const admin = new AdminView();
admin.initialize();
