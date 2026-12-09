// EcoMercado - API REST (prototipo)
// Persistencia en un archivo JSON para que no haya nada que instalar aparte de npm.
// Para producción real, cambiar la capa "db" por PostgreSQL.

const express = require('express');
const cors = require('cors');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const fs = require('fs');
const path = require('path');

const PORT = process.env.PORT || 3000;
const SECRET = process.env.JWT_SECRET || 'ecomercado-dev-secret-cambiar';
const DB_FILE = path.join(process.env.DATA_DIR || __dirname, 'db.json');

// ---------- "Base de datos" ----------
function img(seed) {
  return `https://picsum.photos/seed/${seed}/600/400`;
}

function seedData() {
  const categories = [
    { id: 1, name: 'Alimentos' },
    { id: 2, name: 'Artesanías' },
    { id: 3, name: 'Textiles' },
    { id: 4, name: 'Cuidado personal' },
  ];
  const p = (id, categoryId, name, description, price, stock, seed) => ({
    id, categoryId, name, description, price, stock,
    images: [img(seed + 'a'), img(seed + 'b')],
  });
  const products = [
    p(1, 1, 'Café de altura Chiapas 250 g', 'Café tostado medio, cultivado en la sierra de Chiapas por cooperativas locales.', 120, 40, 'cafe'),
    p(2, 1, 'Miel de abeja melipona 300 ml', 'Miel pura de abeja nativa sin aguijón, cosecha artesanal.', 180, 25, 'miel'),
    p(3, 1, 'Chocolate de mesa 400 g', 'Chocolate artesanal con cacao de Soconusco y canela.', 95, 60, 'choco'),
    p(4, 1, 'Mermelada de mango 250 g', 'Mermelada casera sin conservadores.', 65, 0, 'mermelada'),
    p(5, 2, 'Jaguar de barro tallado', 'Figura de barro pintada a mano por artesanos de Amatenango del Valle.', 250, 12, 'jaguar'),
    p(6, 2, 'Cesta de palma tejida', 'Cesta resistente tejida a mano, ideal para el hogar.', 140, 18, 'cesta'),
    p(7, 2, 'Ámbar de Simojovel (dije)', 'Dije de ámbar natural engastado en plata.', 520, 7, 'ambar'),
    p(8, 3, 'Rebozo de algodón', 'Rebozo tejido en telar de cintura con tintes naturales.', 680, 9, 'rebozo'),
    p(9, 3, 'Bolsa bordada de Zinacantán', 'Bolsa de tela con bordado floral tradicional.', 310, 15, 'bolsa'),
    p(10, 3, 'Camino de mesa bordado', 'Camino de mesa de 1.5 m con bordado a mano.', 275, 20, 'camino'),
    p(11, 4, 'Jabón de avena y miel', 'Jabón artesanal en barra de 100 g.', 45, 80, 'jabon'),
    p(12, 4, 'Bálsamo de caléndula 30 g', 'Bálsamo hidratante de elaboración local.', 85, 35, 'balsamo'),
  ];
  const users = [
    {
      id: 1, name: 'Administrador', email: 'admin@ecomercado.mx',
      passwordHash: bcrypt.hashSync('admin1234', 10), role: 'admin',
      phone: '', createdAt: new Date().toISOString(),
    },
  ];
  return { categories, products, users, addresses: [], orders: [], seq: { user: 1, address: 0, order: 0 } };
}

let db;
function loadDb() {
  if (fs.existsSync(DB_FILE)) {
    db = JSON.parse(fs.readFileSync(DB_FILE, 'utf8'));
  } else {
    db = seedData();
    saveDb();
  }
}
function saveDb() {
  fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2));
}
loadDb();

// ---------- Utilidades ----------
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const STATUS_FLOW = ['en_preparacion', 'enviado', 'entregado'];
const PAYMENT_METHODS = ['efectivo_contra_entrega', 'transferencia', 'tarjeta'];

const publicUser = (u) => ({ id: u.id, name: u.name, email: u.email, phone: u.phone || '', role: u.role });
const publicProduct = (p) => ({
  id: p.id, categoryId: p.categoryId, name: p.name, description: p.description,
  price: p.price, stock: p.stock, images: p.images,
});
const sign = (u) => jwt.sign({ id: u.id, role: u.role }, SECRET, { expiresIn: '7d' });
const fail = (res, code, message) => res.status(code).json({ message });

function auth(req, res, next) {
  const header = req.headers.authorization || '';
  const token = header.startsWith('Bearer ') ? header.slice(7) : null;
  if (!token) return fail(res, 401, 'No autenticado');
  try {
    const data = jwt.verify(token, SECRET);
    const user = db.users.find((u) => u.id === data.id);
    if (!user) return fail(res, 401, 'Usuario no existe');
    req.user = user;
    next();
  } catch (e) {
    return fail(res, 401, 'Sesión inválida o expirada');
  }
}
function adminOnly(req, res, next) {
  if (req.user.role !== 'admin') return fail(res, 403, 'Acceso solo para administradores');
  next();
}
const norm = (s) => String(s).normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();

// ---------- App ----------
const app = express();
app.use(cors());
app.use(express.json());
app.use((req, res, next) => {
  console.log(`${new Date().toISOString()} ${req.method} ${req.url}`);
  next();
});

app.get('/', (req, res) => res.json({ app: 'EcoMercado API', status: 'ok' }));
app.get('/api/health', (req, res) => res.json({ status: 'ok' }));

// --- Autenticación (HU-01, HU-02, HU-13) ---
app.post('/api/auth/register', (req, res) => {
  const { name, email, password } = req.body || {};
  if (!name || !String(name).trim()) return fail(res, 400, 'El nombre es obligatorio');
  if (!email || !EMAIL_RE.test(email)) return fail(res, 400, 'Correo inválido');
  if (!password || String(password).length < 8) return fail(res, 400, 'La contraseña debe tener al menos 8 caracteres');
  if (db.users.some((u) => u.email.toLowerCase() === String(email).toLowerCase())) {
    return fail(res, 409, 'El correo ya existe');
  }
  const user = {
    id: ++db.seq.user, name: String(name).trim(), email: String(email).trim(),
    passwordHash: bcrypt.hashSync(String(password), 10), role: 'buyer',
    phone: '', createdAt: new Date().toISOString(),
  };
  db.users.push(user);
  saveDb();
  res.status(201).json({ token: sign(user), user: publicUser(user) });
});

app.post('/api/auth/login', (req, res) => {
  const { email, password } = req.body || {};
  const user = db.users.find((u) => u.email.toLowerCase() === String(email || '').toLowerCase());
  if (!user || !bcrypt.compareSync(String(password || ''), user.passwordHash)) {
    return fail(res, 401, 'Correo o contraseña incorrectos');
  }
  res.json({ token: sign(user), user: publicUser(user) });
});

// --- Perfil y direcciones (HU-12) ---
app.get('/api/profile', auth, (req, res) => res.json(publicUser(req.user)));

app.put('/api/profile', auth, (req, res) => {
  const { name, phone } = req.body || {};
  if (!name || !String(name).trim()) return fail(res, 400, 'El nombre es obligatorio');
  req.user.name = String(name).trim();
  req.user.phone = String(phone || '').trim();
  saveDb();
  res.json(publicUser(req.user));
});

app.get('/api/addresses', auth, (req, res) => {
  res.json(db.addresses.filter((a) => a.userId === req.user.id));
});

app.post('/api/addresses', auth, (req, res) => {
  const { street, number, neighborhood, city, state, zip } = req.body || {};
  if (![street, number, neighborhood, city, state, zip].every((v) => v && String(v).trim())) {
    return fail(res, 400, 'Completa todos los campos de la dirección');
  }
  const a = {
    id: ++db.seq.address, userId: req.user.id,
    street: String(street).trim(), number: String(number).trim(),
    neighborhood: String(neighborhood).trim(), city: String(city).trim(),
    state: String(state).trim(), zip: String(zip).trim(),
  };
  db.addresses.push(a);
  saveDb();
  res.status(201).json(a);
});

app.delete('/api/addresses/:id', auth, (req, res) => {
  const id = Number(req.params.id);
  const idx = db.addresses.findIndex((a) => a.id === id && a.userId === req.user.id);
  if (idx < 0) return fail(res, 404, 'Dirección no encontrada');
  db.addresses.splice(idx, 1);
  saveDb();
  res.json({ ok: true });
});

// --- Catálogo (HU-03, HU-04, HU-05) ---
app.get('/api/categories', (req, res) => res.json(db.categories));

app.get('/api/products', (req, res) => {
  const { category, q } = req.query;
  let list = db.products;
  if (category) list = list.filter((p) => p.categoryId === Number(category));
  if (q && String(q).trim().length > 0) {
    const needle = norm(q);
    list = list.filter((p) => norm(p.name).includes(needle));
  }
  res.json(list.map(publicProduct));
});

app.get('/api/products/:id', (req, res) => {
  const p = db.products.find((x) => x.id === Number(req.params.id));
  if (!p) return fail(res, 404, 'Producto no encontrado');
  res.json(publicProduct(p));
});

// --- Pedidos (HU-09, HU-10, HU-11) ---
const orderView = (o) => o;

app.post('/api/orders', auth, (req, res) => {
  const { items, address, paymentMethod } = req.body || {};
  if (!Array.isArray(items) || items.length === 0) return fail(res, 400, 'El carrito está vacío');
  if (!address || !address.street) return fail(res, 400, 'Falta la dirección de entrega');
  if (!PAYMENT_METHODS.includes(paymentMethod)) return fail(res, 400, 'Selecciona un método de pago');

  const lines = [];
  for (const it of items) {
    const p = db.products.find((x) => x.id === Number(it.productId));
    const qty = Number(it.quantity);
    if (!p || !Number.isInteger(qty) || qty < 1) return fail(res, 400, 'Producto o cantidad inválidos');
    if (p.stock < qty) return fail(res, 409, `Sin stock suficiente de "${p.name}" (disponible: ${p.stock})`);
    lines.push({ product: p, qty });
  }
  let total = 0;
  const orderItems = lines.map(({ product, qty }) => {
    product.stock -= qty;
    total += product.price * qty;
    return { productId: product.id, name: product.name, price: product.price, quantity: qty };
  });
  const id = ++db.seq.order;
  const order = {
    id,
    folio: 'EM-' + String(id).padStart(4, '0'),
    userId: req.user.id,
    customerName: req.user.name,
    items: orderItems,
    address: {
      street: address.street, number: address.number, neighborhood: address.neighborhood,
      city: address.city, state: address.state, zip: address.zip,
    },
    paymentMethod,
    total,
    status: 'en_preparacion',
    createdAt: new Date().toISOString(),
  };
  db.orders.push(order);
  saveDb();
  res.status(201).json(orderView(order));
});

app.get('/api/orders', auth, (req, res) => {
  const mine = db.orders.filter((o) => o.userId === req.user.id).sort((a, b) => b.id - a.id);
  res.json(mine.map(orderView));
});

app.get('/api/orders/:id', auth, (req, res) => {
  const o = db.orders.find((x) => x.id === Number(req.params.id) && x.userId === req.user.id);
  if (!o) return fail(res, 404, 'Pedido no encontrado');
  res.json(orderView(o));
});

// --- Administración (HU-14, HU-15, HU-16) ---
const admin = express.Router();
admin.use(auth, adminOnly);

admin.post('/products', (req, res) => {
  const { name, description, price, stock, categoryId, images } = req.body || {};
  if (!name || Number(price) < 0 || !Number.isInteger(Number(stock)) || Number(stock) < 0) {
    return fail(res, 400, 'Datos de producto inválidos');
  }
  const id = db.products.reduce((m, p) => Math.max(m, p.id), 0) + 1;
  const prod = {
    id, name, description: description || '', price: Number(price), stock: Number(stock),
    categoryId: Number(categoryId) || 1, images: Array.isArray(images) && images.length ? images : [img('p' + id)],
  };
  db.products.push(prod);
  saveDb();
  res.status(201).json(publicProduct(prod));
});

admin.put('/products/:id', (req, res) => {
  const p = db.products.find((x) => x.id === Number(req.params.id));
  if (!p) return fail(res, 404, 'Producto no encontrado');
  const { name, description, price, stock, categoryId, images } = req.body || {};
  if (name !== undefined) p.name = name;
  if (description !== undefined) p.description = description;
  if (price !== undefined) p.price = Number(price);
  if (stock !== undefined) p.stock = Number(stock);
  if (categoryId !== undefined) p.categoryId = Number(categoryId);
  if (Array.isArray(images) && images.length) p.images = images;
  saveDb();
  res.json(publicProduct(p));
});

admin.delete('/products/:id', (req, res) => {
  const idx = db.products.findIndex((x) => x.id === Number(req.params.id));
  if (idx < 0) return fail(res, 404, 'Producto no encontrado');
  db.products.splice(idx, 1);
  saveDb();
  res.json({ ok: true });
});

admin.get('/orders', (req, res) => res.json([...db.orders].sort((a, b) => b.id - a.id)));

admin.patch('/orders/:id/status', (req, res) => {
  const o = db.orders.find((x) => x.id === Number(req.params.id));
  if (!o) return fail(res, 404, 'Pedido no encontrado');
  const next = (req.body || {}).status;
  if (!STATUS_FLOW.includes(next)) return fail(res, 400, 'Estado inválido');
  if (STATUS_FLOW.indexOf(next) < STATUS_FLOW.indexOf(o.status)) {
    return fail(res, 409, 'No se puede regresar a un estado anterior');
  }
  o.status = next;
  saveDb();
  res.json(o);
});

admin.get('/users', (req, res) => {
  res.json(db.users.map((u) => ({ ...publicUser(u), createdAt: u.createdAt })));
});

admin.get('/reports/sales', (req, res) => {
  const { from, to } = req.query;
  const f = from ? new Date(from).getTime() : 0;
  const t = to ? new Date(to).getTime() + 24 * 3600 * 1000 : Infinity;
  const sel = db.orders.filter((o) => {
    const ts = new Date(o.createdAt).getTime();
    return ts >= f && ts < t;
  });
  res.json({ orders: sel.length, total: sel.reduce((s, o) => s + o.total, 0) });
});

app.use('/api/admin', admin);

app.use((req, res) => fail(res, 404, 'Ruta no encontrada'));

app.listen(PORT, '0.0.0.0', () => {
  console.log(`EcoMercado API escuchando en el puerto ${PORT}`);
  console.log('Admin de prueba: admin@ecomercado.mx / admin1234');
});
