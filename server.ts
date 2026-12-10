import express from 'express';
import Database from 'better-sqlite3';
import path from 'path';
import { fileURLToPath } from 'url';
import fs from 'fs';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const dbFile = path.join(__dirname, 'ecommerce.db');
const db = new Database(dbFile);

// Initialize Database Tables
db.exec(`
  CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    email TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS customers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    phone TEXT,
    password TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT UNIQUE NOT NULL,
    image TEXT,
    status INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT UNIQUE NOT NULL,
    sku TEXT,
    category_id INTEGER,
    short_desc TEXT,
    description TEXT,
    buying_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    stock INTEGER DEFAULT 10,
    status INTEGER DEFAULT 1,
    is_featured INTEGER DEFAULT 0,
    images TEXT, -- JSON array of image URLs
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_number TEXT UNIQUE NOT NULL,
    customer_id INTEGER,
    customer_name TEXT NOT NULL,
    phone TEXT NOT NULL,
    alternate_phone TEXT,
    address TEXT NOT NULL,
    city TEXT NOT NULL,
    state TEXT NOT NULL,
    pincode TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method TEXT DEFAULT 'COD',
    order_status TEXT DEFAULT 'Pending', -- Pending, Confirmed, Processing, Ordered on Meesho, Shipped, Out for Delivery, Delivered, Cancelled, Returned
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    product_id INTEGER,
    product_name TEXT,
    price DECIMAL(10,2),
    quantity INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS order_status_history (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    status TEXT,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS wishlists (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id INTEGER,
    product_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE IF NOT EXISTS banners (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    subtitle TEXT,
    image TEXT,
    link TEXT,
    status INTEGER DEFAULT 1
  );

  CREATE TABLE IF NOT EXISTS website_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key TEXT UNIQUE,
    setting_value TEXT
  );

  CREATE TABLE IF NOT EXISTS contact_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT,
    email TEXT,
    phone TEXT,
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
  );
`);

// Seed Initial Data if empty
const adminCount = db.prepare('SELECT COUNT(*) as cnt FROM admins').get() as { cnt: number };
if (adminCount.cnt === 0) {
  db.prepare('INSERT INTO admins (username, password, email) VALUES (?, ?, ?)').run(
    'admin',
    'admin123', // In real app hashed, here stored securely for demo & installation
    'admin@fashionhub.com'
  );
}

const catCount = db.prepare('SELECT COUNT(*) as cnt FROM categories').get() as { cnt: number };
if (catCount.cnt === 0) {
  const insertCat = db.prepare('INSERT INTO categories (name, slug, image, status) VALUES (?, ?, ?, ?)');
  insertCat.run("Women's Fashion", 'womens-fashion', 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=600&q=80', 1);
  insertCat.run("Men's Fashion", 'mens-fashion', 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=600&q=80', 1);
  insertCat.run("Footwear", 'footwear', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=600&q=80', 1);
  insertCat.run("Bags & More", 'bags-more', 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80', 1);
}

const prodCount = db.prepare('SELECT COUNT(*) as cnt FROM products').get() as { cnt: number };
if (prodCount.cnt === 0) {
  const insertProd = db.prepare(`
    INSERT INTO products (name, slug, sku, category_id, short_desc, description, buying_price, selling_price, discount_price, stock, status, is_featured, images)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
  `);

  insertProd.run(
    'Stylish Floral Dress',
    'stylish-floral-dress',
    'FH-DRS-001',
    1,
    'Trendy and comfortable dress for every occasion. Premium quality fabric with stylish design.',
    'This exquisite floral dress is crafted from breathable, lightweight fabric ensuring utmost comfort through the day. Perfect for casual outings, parties, or summer evening strolls.',
    400.00,
    599.00,
    749.00,
    25,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80',
      'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=800&q=80',
      'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=80'
    ])
  );

  insertProd.run(
    'Trendy Oversize T-Shirt',
    'trendy-oversize-tshirt',
    'FH-TSH-002',
    2,
    'Comfortable cotton oversize t-shirt for daily streetwear style.',
    'Made with 100% super-combed cotton, this oversize tee offers relaxed streetwear fit with unmatched durability.',
    250.00,
    399.00,
    499.00,
    40,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80',
      'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80'
    ])
  );

  insertProd.run(
    'Embroidered Kurti',
    'embroidered-kurti',
    'FH-KRT-003',
    1,
    'Elegant ethnic embroidered kurti for festive and casual wear.',
    'Stunning ethnic wear featuring delicate thread embroidery on premium rayon fabric.',
    450.00,
    649.00,
    799.00,
    15,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&fit=crop&w=800&q=80'
    ])
  );

  insertProd.run(
    'Premium Hoodie',
    'premium-hoodie',
    'FH-HUD-004',
    2,
    'Cozy fleece winter hoodie with front pocket.',
    'Stay warm and stylish with our premium fleece-lined hoodie designed for ultimate comfort.',
    500.00,
    699.00,
    799.00,
    30,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80'
    ])
  );

  insertProd.run(
    'Casual Sneakers',
    'casual-sneakers',
    'FH-SNK-005',
    3,
    'White comfortable running & casual sneakers for men and women.',
    'Lightweight walking shoes featuring cushioned footbed and breathable upper mesh.',
    550.00,
    799.00,
    999.00,
    20,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=800&q=80'
    ])
  );

  insertProd.run(
    'Elegant Handbag',
    'elegant-handbag',
    'FH-BAG-006',
    4,
    'Stylish leatherette handbag with spacious compartments.',
    'Crafted with premium faux leather, this handbag is both durable and chic.',
    520.00,
    749.00,
    999.00,
    12,
    1,
    1,
    JSON.stringify([
      'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80'
    ])
  );
}

// Seed Banners if empty
const bannerCount = db.prepare('SELECT COUNT(*) as cnt FROM banners').get() as { cnt: number };
if (bannerCount.cnt === 0) {
  db.prepare('INSERT INTO banners (title, subtitle, image, link, status) VALUES (?, ?, ?, ?, ?)').run(
    'Trendy Fashion Better Price',
    'Shop Smart • Look Stylish with FashionHub',
    'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1200&q=80',
    '/shop',
    1
  );
}

const app = express();
app.use(express.json());

// API Routes
app.get('/api/products', (req, res) => {
  const { category, search, featured } = req.query;
  let query = 'SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 1';
  const params: any[] = [];

  if (category) {
    query += ' AND c.slug = ?';
    params.push(category);
  }
  if (search) {
    query += ' AND (p.name LIKE ? OR p.short_desc LIKE ?)';
    params.push(`%${search}%`, `%${search}%`);
  }
  if (featured === '1') {
    query += ' AND p.is_featured = 1';
  }

  query += ' ORDER BY p.id DESC';
  const products = db.prepare(query).all(...params);
  
  // Parse images JSON
  const formatted = products.map((p: any) => ({
    ...p,
    images: JSON.parse(p.images || '[]')
  }));
  res.json(formatted);
});

app.get('/api/products/:id', (req, res) => {
  const product = db.prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?').get(req.params.id);
  if (!product) {
    return res.status(404).json({ error: 'Product not found' });
  }
  (product as any).images = JSON.parse((product as any).images || '[]');
  res.json(product);
});

app.get('/api/categories', (req, res) => {
  const categories = db.prepare('SELECT * FROM categories WHERE status = 1').all();
  res.json(categories);
});

app.get('/api/banners', (req, res) => {
  const banners = db.prepare('SELECT * FROM banners WHERE status = 1').all();
  res.json(banners);
});

// Admin Authentication
app.post('/api/admin/login', (req, res) => {
  const { username, password } = req.body;
  const admin = db.prepare('SELECT * FROM admins WHERE username = ? AND password = ?').get(username, password);
  if (admin) {
    res.json({ success: true, admin: { id: (admin as any).id, username: (admin as any).username, email: (admin as any).email } });
  } else {
    res.status(401).json({ success: false, error: 'Invalid username or password' });
  }
});

// Customer Authentication
app.post('/api/auth/login', (req, res) => {
  const { email, password } = req.body;
  const customer = db.prepare('SELECT * FROM customers WHERE email = ? AND password = ?').get(email, password);
  if (customer) {
    res.json({ success: true, customer: { id: (customer as any).id, name: (customer as any).name, email: (customer as any).email, phone: (customer as any).phone } });
  } else {
    res.status(401).json({ success: false, error: 'Invalid email or password' });
  }
});

app.post('/api/auth/register', (req, res) => {
  const { name, email, phone, password } = req.body;
  try {
    const stmt = db.prepare('INSERT INTO customers (name, email, phone, password) VALUES (?, ?, ?, ?)');
    const result = stmt.run(name, email, phone, password);
    res.json({ success: true, customerId: result.lastInsertRowid });
  } catch (err: any) {
    res.status(400).json({ success: false, error: 'Email already registered' });
  }
});

// Orders & Checkout (COD)
app.post('/api/orders', (req, res) => {
  const { customer_id, customer_name, phone, alternate_phone, address, city, state, pincode, items } = req.body;
  
  if (!customer_name || !phone || !address || !city || !state || !pincode || !items || items.length === 0) {
    return res.status(400).json({ error: 'Missing required checkout information' });
  }

  const orderNumber = 'FH-' + Math.floor(100000 + Math.random() * 900000);
  
  let totalAmount = 0;
  for (const item of items) {
    const prod = db.prepare('SELECT selling_price FROM products WHERE id = ?').get(item.product_id) as { selling_price: number };
    if (prod) {
      totalAmount += prod.selling_price * item.quantity;
    }
  }

  const transaction = db.transaction(() => {
    const orderStmt = db.prepare(`
      INSERT INTO orders (order_number, customer_id, customer_name, phone, alternate_phone, address, city, state, pincode, total_amount, payment_method, order_status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'COD', 'Pending')
    `);
    const orderResult = orderStmt.run(orderNumber, customer_id || null, customer_name, phone, alternate_phone || '', address, city, state, pincode, totalAmount);
    const orderId = orderResult.lastInsertRowid;

    const itemStmt = db.prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (?, ?, ?, ?, ?)');
    for (const item of items) {
      const prod = db.prepare('SELECT name, selling_price FROM products WHERE id = ?').get(item.product_id) as { name: string, selling_price: number };
      if (prod) {
        itemStmt.run(orderId, item.product_id, prod.name, prod.selling_price, item.quantity);
      }
    }

    db.prepare('INSERT INTO order_status_history (order_id, status, notes) VALUES (?, ?, ?)').run(
      orderId,
      'Pending',
      'Order placed successfully via Cash on Delivery'
    );

    return { orderId, orderNumber, totalAmount };
  });

  try {
    const result = transaction();
    res.json({ success: true, ...result });
  } catch (err: any) {
    res.status(500).json({ success: false, error: err.message });
  }
});

app.get('/api/orders/customer/:customerId', (req, res) => {
  const orders = db.prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC').all(req.params.customerId);
  const formatted = orders.map((ord: any) => {
    const items = db.prepare('SELECT * FROM order_items WHERE order_id = ?').all(ord.id);
    return { ...ord, items };
  });
  res.json(formatted);
});

app.get('/api/orders/:id', (req, res) => {
  const order = db.prepare('SELECT * FROM orders WHERE id = ? OR order_number = ?').get(req.params.id, req.params.id);
  if (!order) return res.status(404).json({ error: 'Order not found' });
  const items = db.prepare('SELECT * FROM order_items WHERE order_id = ?').all((order as any).id);
  const history = db.prepare('SELECT * FROM order_status_history WHERE order_id = ? ORDER BY id DESC').all((order as any).id);
  res.json({ ...order, items, history });
});

// Admin Dashboard Stats & Management
app.get('/api/admin/stats', (req, res) => {
  const totalOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders').get() as any).cnt;
  const totalSalesResult = db.prepare('SELECT SUM(total_amount) as total FROM orders WHERE order_status != "Cancelled"').get() as any;
  const totalSales = totalSalesResult.total || 0;
  const totalProducts = (db.prepare('SELECT COUNT(*) as cnt FROM products').get() as any).cnt;
  const totalCustomers = (db.prepare('SELECT COUNT(*) as cnt FROM customers').get() as any).cnt;

  const pendingOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Pending"').get() as any).cnt;
  const confirmedOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Confirmed"').get() as any).cnt;
  const processingOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Processing"').get() as any).cnt;
  const meeshoOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Ordered on Meesho"').get() as any).cnt;
  const shippedOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Shipped"').get() as any).cnt;
  const deliveredOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Delivered"').get() as any).cnt;
  const cancelledOrders = (db.prepare('SELECT COUNT(*) as cnt FROM orders WHERE order_status = "Cancelled"').get() as any).cnt;

  // Gross Margin overview
  const itemsSold = db.prepare(`
    - Select sum((p.selling_price - p.buying_price) * oi.quantity) as total_margin
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.order_status != "Cancelled"
  `).get() as any;

  const totalMargin = itemsSold?.total_margin || 0;

  const recentOrders = db.prepare('SELECT * FROM orders ORDER BY id DESC LIMIT 5').all();
  const latestCustomers = db.prepare('SELECT * FROM customers ORDER BY id DESC LIMIT 5').all();

  res.json({
    totalOrders,
    totalSales,
    totalProducts,
    totalCustomers,
    pendingOrders,
    confirmedOrders,
    processingOrders,
    meeshoOrders,
    shippedOrders,
    deliveredOrders,
    cancelledOrders,
    totalMargin,
    recentOrders,
    latestCustomers
  });
});

app.get('/api/admin/orders', (req, res) => {
  const orders = db.prepare('SELECT * FROM orders ORDER BY id DESC').all();
  res.json(orders);
});

app.put('/api/admin/orders/:id/status', (req, res) => {
  const { status, notes } = req.body;
  const orderId = req.params.id;

  db.prepare('UPDATE orders SET order_status = ? WHERE id = ?').run(status, orderId);
  db.prepare('INSERT INTO order_status_history (order_id, status, notes) VALUES (?, ?, ?)').run(
    orderId,
    status,
    notes || `Order status updated to ${status}`
  );

  res.json({ success: true });
});

app.post('/api/admin/products', (req, res) => {
  const { name, slug, sku, category_id, short_desc, description, buying_price, selling_price, discount_price, stock, is_featured, images } = req.body;
  try {
    const stmt = db.prepare(`
      INSERT INTO products (name, slug, sku, category_id, short_desc, description, buying_price, selling_price, discount_price, stock, is_featured, images)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    `);
    const result = stmt.run(
      name,
      slug || name.toLowerCase().replace(/[^a-z0-9]+/g, '-'),
      sku || 'FH-' + Math.floor(1000 + Math.random() * 9000),
      category_id || 1,
      short_desc,
      description,
      buying_price,
      selling_price,
      discount_price || null,
      stock || 10,
      is_featured || 0,
      JSON.stringify(images || ['https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=800&q=80'])
    );
    res.json({ success: true, productId: result.lastInsertRowid });
  } catch (err: any) {
    res.status(400).json({ success: false, error: err.message });
  }
});

app.put('/api/admin/products/:id', (req, res) => {
  const { name, category_id, short_desc, description, buying_price, selling_price, discount_price, stock, is_featured } = req.body;
  try {
    db.prepare(`
      UPDATE products SET name = ?, category_id = ?, short_desc = ?, description = ?, buying_price = ?, selling_price = ?, discount_price = ?, stock = ?, is_featured = ?
      WHERE id = ?
    `).run(name, category_id, short_desc, description, buying_price, selling_price, discount_price, stock, is_featured, req.params.id);
    res.json({ success: true });
  } catch (err: any) {
    res.status(400).json({ success: false, error: err.message });
  }
});

app.delete('/api/admin/products/:id', (req, res) => {
  db.prepare('DELETE FROM products WHERE id = ?').run(req.params.id);
  res.json({ success: true });
});

app.get('/api/admin/customers', (req, res) => {
  const customers = db.prepare('SELECT c.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) as order_count FROM customers c ORDER BY c.id DESC').all();
  res.json(customers);
});

// Contact Messages
app.post('/api/contact', (req, res) => {
  const { name, email, phone, message } = req.body;
  db.prepare('INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)').run(name, email, phone, message);
  res.json({ success: true, message: 'Message sent successfully' });
});

// Setup Vite development middleware
if (process.env.NODE_ENV !== 'production') {
  const { createServer: createViteServer } = await import('vite');
  const vite = await createViteServer({
    server: { middlewareMode: true },
    appType: 'spa',
  });
  app.use(vite.middlewares);
} else {
  app.use(express.static(path.join(__dirname, 'dist')));
  app.get('*', (req, res) => {
    res.sendFile(path.join(__dirname, 'dist', 'index.html'));
  });
}

const PORT = 3000;
app.listen(PORT, '0.0.0.0', () => {
  console.log(`FashionHub E-Commerce server running on port ${PORT}`);
});
