/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import React, { useState, useEffect } from 'react';
import { 
  ShoppingBag, Search, User, Heart, Menu, X, ArrowRight, ChevronLeft, ChevronRight, 
  Truck, ShieldCheck, Headphones, RotateCcw, Star, Plus, Minus, Trash2, CheckCircle, 
  LayoutDashboard, Package, Users, Settings, LogOut, FileText, DollarSign, Eye, Filter, 
  ArrowLeft, Check, Printer, Edit, AlertCircle
} from 'lucide-react';

export default function App() {
  const [currentView, setCurrentView] = useState<'shop' | 'admin'>('shop');
  const [activePage, setActivePage] = useState<'home' | 'shop' | 'product' | 'cart' | 'checkout' | 'confirmation' | 'account' | 'orders' | 'about' | 'contact' | 'admin_dashboard' | 'admin_products' | 'admin_add_product' | 'admin_orders' | 'admin_customers' | 'admin_settings'>('home');

  // App Data State
  const [products, setProducts] = useState<any[]>([]);
  const [categories, setCategories] = useState<any[]>([]);
  const [selectedProduct, setSelectedProduct] = useState<any>(null);
  const [cart, setCart] = useState<{ product: any; quantity: number }[]>([]);
  const [wishlist, setWishlist] = useState<number[]>([]);
  const [orders, setOrders] = useState<any[]>([]);
  const [adminStats, setAdminStats] = useState<any>(null);
  const [adminOrders, setAdminOrders] = useState<any[]>([]);
  const [adminCustomers, setAdminCustomers] = useState<any[]>([]);
  const [adminAuth, setAdminAuth] = useState<any>(null);
  const [customerAuth, setCustomerAuth] = useState<any>(null);
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('');
  const [lastPlacedOrder, setLastPlacedOrder] = useState<any>(null);

  // Fetch initial data
  useEffect(() => {
    fetchProducts();
    fetchCategories();
    fetchAdminStats();
  }, []);

  const fetchProducts = async (cat = '', search = '') => {
    try {
      let url = '/api/products';
      const params = new URLSearchParams();
      if (cat) params.append('category', cat);
      if (search) params.append('search', search);
      if (params.toString()) url += `?${params.toString()}`;
      
      const res = await fetch(url);
      const data = await res.json();
      setProducts(data);
    } catch (err) {
      console.error(err);
    }
  };

  const fetchCategories = async () => {
    try {
      const res = await fetch('/api/categories');
      const data = await res.json();
      setCategories(data);
    } catch (err) {
      console.error(err);
    }
  };

  const fetchAdminStats = async () => {
    try {
      const res = await fetch('/api/admin/stats');
      const data = await res.json();
      setAdminStats(data);
      const ordRes = await fetch('/api/admin/orders');
      setAdminOrders(await ordRes.json());
      const custRes = await fetch('/api/admin/customers');
      setAdminCustomers(await custRes.json());
    } catch (err) {
      console.error(err);
    }
  };

  // Cart operations
  const addToCart = (product: any, qty = 1) => {
    setCart(prev => {
      const existing = prev.find(item => item.product.id === product.id);
      if (existing) {
        return prev.map(item => item.product.id === product.id ? { ...item, quantity: item.quantity + qty } : item);
      }
      return [...prev, { product, quantity: qty }];
    });
  };

  const updateCartQty = (productId: number, delta: number) => {
    setCart(prev => prev.map(item => {
      if (item.product.id === productId) {
        const newQty = item.quantity + delta;
        return newQty > 0 ? { ...item, quantity: newQty } : null;
      }
      return item;
    }).filter(Boolean) as any);
  };

  const removeFromCart = (productId: number) => {
    setCart(prev => prev.filter(item => item.product.id !== productId));
  };

  const cartSubtotal = cart.reduce((sum, item) => sum + (item.product.selling_price * item.quantity), 0);

  // Wishlist toggle
  const toggleWishlist = (productId: number) => {
    setWishlist(prev => prev.includes(productId) ? prev.filter(id => id !== productId) : [...prev, productId]);
  };

  // Checkout form state
  const [checkoutForm, setCheckoutForm] = useState({
    customer_name: '',
    phone: '',
    alternate_phone: '',
    address: '',
    city: '',
    state: '',
    pincode: ''
  });

  const handlePlaceOrder = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      const res = await fetch('/api/orders', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customer_id: customerAuth?.id || null,
          ...checkoutForm,
          items: cart.map(i => ({ product_id: i.product.id, quantity: i.quantity }))
        })
      });
      const data = await res.json();
      if (data.success) {
        setLastPlacedOrder(data);
        setCart([]);
        setActivePage('confirmation');
      } else {
        alert(data.error || 'Failed to place order');
      }
    } catch (err) {
      console.error(err);
      alert('Error placing order');
    }
  };

  // Admin New Product Form state
  const [newProd, setNewProd] = useState({
    name: '',
    sku: '',
    category_id: 1,
    short_desc: '',
    description: '',
    buying_price: '',
    selling_price: '',
    discount_price: '',
    stock: 20,
    is_featured: 0,
    image_url: 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80'
  });

  const handleAddProduct = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      const res = await fetch('/api/admin/products', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          ...newProd,
          images: [newProd.image_url]
        })
      });
      const data = await res.json();
      if (data.success) {
        alert('Product added successfully!');
        fetchProducts();
        setActivePage('admin_products');
      }
    } catch (err) {
      console.error(err);
    }
  };

  const updateOrderStatus = async (orderId: number, newStatus: string) => {
    try {
      await fetch(`/api/admin/orders/${orderId}/status`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status: newStatus, notes: `Status updated to ${newStatus} by admin` })
      });
      fetchAdminStats();
    } catch (err) {
      console.error(err);
    }
  };

  return (
    <div className="min-h-screen bg-gray-50 text-gray-800 font-sans">
      {/* Top Bar Switcher between Customer & Admin */}
      <div className="bg-purple-900 text-white text-xs py-2 px-4 flex justify-between items-center">
        <span className="flex items-center gap-2">
          <Truck className="w-4 h-4 text-purple-300" /> Free Shipping Across India • Cash on Delivery Available • Manual Reselling Verified
        </span>
        <div className="flex items-center gap-4">
          {currentView === 'shop' ? (
            <button 
              onClick={() => { setCurrentView('admin'); setActivePage('admin_dashboard'); }}
              className="bg-purple-700 hover:bg-purple-600 px-3 py-1 rounded font-medium transition flex items-center gap-1.5"
            >
              <LayoutDashboard className="w-3.5 h-3.5" /> Admin Panel
            </button>
          ) : (
            <button 
              onClick={() => { setCurrentView('shop'); setActivePage('home'); }}
              className="bg-purple-700 hover:bg-purple-600 px-3 py-1 rounded font-medium transition flex items-center gap-1.5"
            >
              <ShoppingBag className="w-3.5 h-3.5" /> View Customer Website
            </button>
          )}
        </div>
      </div>

      {currentView === 'shop' ? (
        <>
          {/* Header */}
          <header className="sticky top-0 z-50 bg-white border-b border-gray-100 shadow-xs">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
              <div className="flex items-center gap-8">
                <a href="#" onClick={() => setActivePage('home')} className="flex items-center gap-2 font-bold text-2xl text-purple-700">
                  <div className="w-10 h-10 rounded-xl bg-purple-600 flex items-center justify-center text-white shadow-md">
                    <ShoppingBag className="w-6 h-6" />
                  </div>
                  FashionHub
                </a>
                <nav className="hidden md:flex items-center gap-6 font-medium text-gray-600">
                  <button onClick={() => setActivePage('home')} className={`hover:text-purple-600 transition ${activePage === 'home' ? 'text-purple-600 font-semibold' : ''}`}>Home</button>
                  <button onClick={() => setActivePage('shop')} className={`hover:text-purple-600 transition ${activePage === 'shop' || activePage === 'product' ? 'text-purple-600 font-semibold' : ''}`}>Shop</button>
                  <button onClick={() => setActivePage('about')} className={`hover:text-purple-600 transition ${activePage === 'about' ? 'text-purple-600 font-semibold' : ''}`}>About</button>
                  <button onClick={() => setActivePage('contact')} className={`hover:text-purple-600 transition ${activePage === 'contact' ? 'text-purple-600 font-semibold' : ''}`}>Contact</button>
                </nav>
              </div>

              <div className="flex items-center gap-5">
                <div className="relative hidden lg:block w-72">
                  <input 
                    type="text" 
                    placeholder="Search trendy fashion..." 
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    onKeyDown={(e) => { if (e.key === 'Enter') { setActivePage('shop'); fetchProducts(selectedCategory, searchQuery); } }}
                    className="w-full bg-gray-100 border-none rounded-full py-2 pl-4 pr-10 text-sm focus:ring-2 focus:ring-purple-500 outline-none"
                  />
                  <Search className="w-4 h-4 text-gray-400 absolute right-3.5 top-3 cursor-pointer" onClick={() => { setActivePage('shop'); fetchProducts(selectedCategory, searchQuery); }} />
                </div>

                <button onClick={() => setActivePage('account')} className="p-2 hover:bg-gray-100 rounded-full text-gray-700 transition relative" title="My Account">
                  <User className="w-6 h-6" />
                </button>
                <button onClick={() => setActivePage('shop')} className="p-2 hover:bg-gray-100 rounded-full text-gray-700 transition relative" title="Wishlist">
                  <Heart className="w-6 h-6" />
                  {wishlist.length > 0 && (
                    <span className="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white rounded-full text-[10px] flex items-center justify-center font-bold">
                      {wishlist.length}
                    </span>
                  )}
                </button>
                <button onClick={() => setActivePage('cart')} className="p-2 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-full transition relative flex items-center gap-1 px-3">
                  <ShoppingBag className="w-5 h-5" />
                  <span className="font-bold text-sm">{cart.reduce((s, i) => s + i.quantity, 0)}</span>
                </button>
              </div>
            </div>
          </header>

          {/* Main Content Router */}
          <main>
            {activePage === 'home' && (
              <div>
                {/* Hero Banner */}
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                  <div className="bg-gradient-to-r from-purple-900 via-purple-800 to-indigo-900 rounded-3xl overflow-hidden text-white relative shadow-2xl flex flex-col md:flex-row items-center">
                    <div className="p-8 md:p-16 z-10 max-w-xl">
                      <span className="bg-purple-600/60 text-purple-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">New Reselling Collection</span>
                      <h1 className="text-4xl md:text-6xl font-extrabold mt-4 tracking-tight leading-tight">Trendy Fashion <br /><span className="text-purple-300">Better Price</span></h1>
                      <p className="mt-4 text-purple-100 text-lg">Shop Smart • Look Stylish with our hand-picked trending styles from top suppliers.</p>
                      <div className="mt-8 flex gap-4">
                        <button onClick={() => setActivePage('shop')} className="bg-white text-purple-900 font-bold px-8 py-3.5 rounded-full shadow-lg hover:bg-purple-50 transition flex items-center gap-2">
                          Shop Now <ArrowRight className="w-5 h-5" />
                        </button>
                      </div>
                    </div>
                    <div className="w-full md:w-1/2 h-80 md:h-[450px] relative">
                      <img 
                        src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=80" 
                        alt="Hero Banner" 
                        className="w-full h-full object-cover object-top opacity-90"
                      />
                    </div>
                  </div>
                </div>

                {/* Features Row */}
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                  <div className="grid grid-cols-2 md:grid-cols-4 gap-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        <Truck className="w-6 h-6" />
                      </div>
                      <div>
                        <h4 className="font-semibold text-sm">Fast Delivery</h4>
                        <p className="text-xs text-gray-500">Across India</p>
                      </div>
                    </div>
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        <ShieldCheck className="w-6 h-6" />
                      </div>
                      <div>
                        <h4 className="font-semibold text-sm">Secure Shopping</h4>
                        <p className="text-xs text-gray-500">100% COD Guarantee</p>
                      </div>
                    </div>
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        <Headphones className="w-6 h-6" />
                      </div>
                      <div>
                        <h4 className="font-semibold text-sm">24/7 Support</h4>
                        <p className="text-xs text-gray-500">Always Here</p>
                      </div>
                    </div>
                    <div className="flex items-center gap-4">
                      <div className="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        <RotateCcw className="w-6 h-6" />
                      </div>
                      <div>
                        <h4 className="font-semibold text-sm">Easy Returns</h4>
                        <p className="text-xs text-gray-500">No Hassle Policy</p>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Categories Section */}
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                  <div className="flex justify-between items-center mb-6">
                    <h2 className="text-2xl font-bold text-gray-900">— Our Categories —</h2>
                  </div>
                  <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                    {categories.map((cat: any) => (
                      <div 
                        key={cat.id} 
                        onClick={() => { setSelectedCategory(cat.slug); setActivePage('shop'); fetchProducts(cat.slug); }}
                        className="group cursor-pointer bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition border border-gray-100 p-4 text-center"
                      >
                        <div className="w-full h-44 rounded-xl overflow-hidden mb-3 bg-gray-100">
                          <img src={cat.image} alt={cat.name} className="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                        </div>
                        <h3 className="font-semibold text-gray-800">{cat.name}</h3>
                      </div>
                    ))}
                  </div>
                </div>

                {/* Latest Products Section */}
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                  <div className="flex justify-between items-center mb-6">
                    <h2 className="text-2xl font-bold text-gray-900">— Latest Products —</h2>
                    <button onClick={() => setActivePage('shop')} className="text-purple-600 font-semibold hover:underline flex items-center gap-1">
                      View All <ChevronRight className="w-4 h-4" />
                    </button>
                  </div>
                  <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    {products.map((prod: any) => (
                      <div key={prod.id} className="bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col">
                        <div className="relative h-64 bg-gray-100 overflow-hidden cursor-pointer" onClick={() => { setSelectedProduct(prod); setActivePage('product'); }}>
                          {prod.discount_price && (
                            <span className="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                              -{Math.round(((prod.discount_price - prod.selling_price) / prod.discount_price) * 100)}%
                            </span>
                          )}
                          <button 
                            onClick={(e) => { e.stopPropagation(); toggleWishlist(prod.id); }}
                            className="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow-sm"
                          >
                            <Heart className={`w-4 h-4 ${wishlist.includes(prod.id) ? 'fill-red-500 text-red-500' : ''}`} />
                          </button>
                          <img src={prod.images[0]} alt={prod.name} className="w-full h-full object-cover group-hover:scale-105 transition" />
                        </div>
                        <div className="p-4 flex flex-col flex-grow">
                          <h3 
                            className="font-semibold text-gray-800 text-base cursor-pointer hover:text-purple-600 truncate"
                            onClick={() => { setSelectedProduct(prod); setActivePage('product'); }}
                          >
                            {prod.name}
                          </h3>
                          <div className="mt-2 flex items-center gap-2">
                            <span className="text-lg font-bold text-purple-700">₹{prod.selling_price}</span>
                            {prod.discount_price && (
                              <span className="text-sm text-gray-400 line-through">₹{prod.discount_price}</span>
                            )}
                          </div>
                          <button 
                            onClick={() => addToCart(prod)}
                            className="mt-4 w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 rounded-xl transition flex items-center justify-center gap-2 shadow-sm"
                          >
                            <ShoppingBag className="w-4 h-4" /> Add to Cart
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            )}

            {activePage === 'shop' && (
              <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div className="mb-8">
                  <h1 className="text-3xl font-extrabold text-gray-900">All Products</h1>
                  <p className="text-gray-500 text-sm mt-1">Home &gt; Shop</p>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
                  {/* Left Filters */}
                  <div className="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 h-fit space-y-6">
                    <div>
                      <h3 className="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <Filter className="w-4 h-4 text-purple-600" /> Categories
                      </h3>
                      <div className="space-y-2">
                        <button 
                          onClick={() => { setSelectedCategory(''); fetchProducts('', searchQuery); }}
                          className={`w-full text-left px-3 py-2 rounded-xl font-medium text-sm transition ${selectedCategory === '' ? 'bg-purple-600 text-white' : 'hover:bg-gray-100 text-gray-700'}`}
                        >
                          All Categories ({products.length})
                        </button>
                        {categories.map((cat: any) => (
                          <button 
                            key={cat.id}
                            onClick={() => { setSelectedCategory(cat.slug); fetchProducts(cat.slug, searchQuery); }}
                            className={`w-full text-left px-3 py-2 rounded-xl font-medium text-sm transition ${selectedCategory === cat.slug ? 'bg-purple-600 text-white' : 'hover:bg-gray-100 text-gray-700'}`}
                          >
                            {cat.name}
                          </button>
                        ))}
                      </div>
                    </div>

                    <hr className="border-gray-100" />

                    <div>
                      <h3 className="font-bold text-gray-900 mb-3">Price Range</h3>
                      <div className="flex items-center justify-between text-xs text-gray-500 mb-2">
                        <span>₹199</span>
                        <span>₹1999</span>
                      </div>
                      <input type="range" min="199" max="1999" defaultValue="1999" className="w-full accent-purple-600" />
                      <button className="mt-4 w-full bg-gray-900 hover:bg-black text-white font-medium py-2 rounded-xl text-sm transition">
                        Apply Filter
                      </button>
                    </div>
                  </div>

                  {/* Product Grid */}
                  <div className="lg:col-span-3">
                    <div className="flex justify-between items-center mb-6 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                      <span className="text-sm text-gray-500 font-medium">Showing {products.length} products</span>
                      <select className="bg-gray-100 border-none rounded-xl px-3 py-2 text-sm font-medium outline-none">
                        <option>Sort By: Newest First</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                      </select>
                    </div>

                    <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                      {products.map((prod: any) => (
                        <div key={prod.id} className="bg-white rounded-2xl shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col">
                          <div className="relative h-64 bg-gray-100 overflow-hidden cursor-pointer" onClick={() => { setSelectedProduct(prod); setActivePage('product'); }}>
                            {prod.discount_price && (
                              <span className="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                Sale
                              </span>
                            )}
                            <button 
                              onClick={(e) => { e.stopPropagation(); toggleWishlist(prod.id); }}
                              className="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 shadow-sm"
                            >
                              <Heart className={`w-4 h-4 ${wishlist.includes(prod.id) ? 'fill-red-500 text-red-500' : ''}`} />
                            </button>
                            <img src={prod.images[0]} alt={prod.name} className="w-full h-full object-cover" />
                          </div>
                          <div className="p-4 flex flex-col flex-grow">
                            <h3 
                              className="font-semibold text-gray-800 text-base cursor-pointer hover:text-purple-600 truncate"
                              onClick={() => { setSelectedProduct(prod); setActivePage('product'); }}
                            >
                              {prod.name}
                            </h3>
                            <div className="mt-2 flex items-center gap-2">
                              <span className="text-lg font-bold text-purple-700">₹{prod.selling_price}</span>
                              {prod.discount_price && (
                                <span className="text-sm text-gray-400 line-through">₹{prod.discount_price}</span>
                              )}
                            </div>
                            <button 
                              onClick={() => addToCart(prod)}
                              className="mt-4 w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 rounded-xl transition flex items-center justify-center gap-2 shadow-sm"
                            >
                              <ShoppingBag className="w-4 h-4" /> Add to Cart
                            </button>
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>
              </div>
            )}

            {activePage === 'product' && selectedProduct && (
              <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <button onClick={() => setActivePage('shop')} className="mb-6 flex items-center gap-2 text-gray-600 hover:text-purple-600 font-medium text-sm">
                  <ArrowLeft className="w-4 h-4" /> Back to Shop
                </button>

                <div className="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 grid grid-cols-1 lg:grid-cols-2 gap-12">
                  {/* Image Gallery */}
                  <div className="flex gap-4">
                    <div className="flex flex-col gap-3">
                      {selectedProduct.images.map((img: string, idx: number) => (
                        <div key={idx} className="w-20 h-24 rounded-xl border-2 border-purple-200 overflow-hidden cursor-pointer hover:border-purple-600">
                          <img src={img} alt="thumb" className="w-full h-full object-cover" />
                        </div>
                      ))}
                    </div>
                    <div className="flex-grow h-[450px] bg-gray-100 rounded-2xl overflow-hidden">
                      <img src={selectedProduct.images[0]} alt={selectedProduct.name} className="w-full h-full object-cover" />
                    </div>
                  </div>

                  {/* Product Details */}
                  <div className="flex flex-col justify-between">
                    <div>
                      <h1 className="text-3xl font-extrabold text-gray-900">{selectedProduct.name}</h1>
                      <div className="flex items-center gap-2 mt-3">
                        <div className="flex text-amber-400">
                          {[...Array(5)].map((_, i) => <Star key={i} className="w-4 h-4 fill-current" />)}
                        </div>
                        <span className="text-sm font-semibold text-gray-700">4.5 (120 Reviews)</span>
                      </div>
                      <div className="mt-4 flex items-center gap-3">
                        <span className="text-3xl font-extrabold text-purple-700">₹{selectedProduct.selling_price}</span>
                        {selectedProduct.discount_price && (
                          <>
                            <span className="text-lg text-gray-400 line-through">₹{selectedProduct.discount_price}</span>
                            <span className="bg-purple-100 text-purple-700 font-bold text-xs px-2.5 py-1 rounded-full">20% OFF</span>
                          </>
                        )}
                      </div>
                      <p className="mt-4 text-gray-600 text-sm leading-relaxed">{selectedProduct.description || selectedProduct.short_desc}</p>
                    </div>

                    <div className="mt-8 space-y-6">
                      <div className="flex items-center gap-4">
                        <span className="font-semibold text-sm text-gray-700">Quantity:</span>
                        <div className="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                          <button className="px-3 py-2 bg-gray-50 hover:bg-gray-100"><Minus className="w-4 h-4" /></button>
                          <span className="px-4 font-bold text-sm">1</span>
                          <button className="px-3 py-2 bg-gray-50 hover:bg-gray-100"><Plus className="w-4 h-4" /></button>
                        </div>
                      </div>

                      <div className="flex gap-4">
                        <button 
                          onClick={() => addToCart(selectedProduct)}
                          className="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3.5 rounded-xl transition flex items-center justify-center gap-2 shadow-md"
                        >
                          <ShoppingBag className="w-5 h-5" /> Add to Cart
                        </button>
                        <button 
                          onClick={() => { addToCart(selectedProduct); setActivePage('checkout'); }}
                          className="flex-1 bg-gray-900 hover:bg-black text-white font-semibold py-3.5 rounded-xl transition shadow-md"
                        >
                          Buy Now
                        </button>
                      </div>

                      <div className="grid grid-cols-2 gap-4 pt-4 border-t border-gray-100">
                        <div className="flex items-center gap-3 text-xs text-gray-600">
                          <ShieldCheck className="w-5 h-5 text-purple-600" />
                          <span>Secure Checkout (Only COD)</span>
                        </div>
                        <div className="flex items-center gap-3 text-xs text-gray-600">
                          <RotateCcw className="w-5 h-5 text-purple-600" />
                          <span>Easy Returns Within 7 Days</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            )}

            {activePage === 'cart' && (
              <div className="max-w-4xl mx-auto px-4 py-10">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-6 flex items-center gap-2">
                  <ShoppingBag className="w-7 h-7 text-purple-600" /> Your Cart ({cart.reduce((s, i) => s + i.quantity, 0)})
                </h1>

                {cart.length === 0 ? (
                  <div className="bg-white p-12 rounded-3xl text-center shadow-sm border border-gray-100">
                    <ShoppingBag className="w-16 h-16 text-gray-300 mx-auto mb-4" />
                    <h3 className="text-xl font-bold text-gray-800">Your cart is empty</h3>
                    <p className="text-gray-500 text-sm mt-2 mb-6">Explore our latest trendy fashion items and add to cart.</p>
                    <button onClick={() => setActivePage('shop')} className="bg-purple-600 text-white px-6 py-3 rounded-xl font-semibold">Start Shopping</button>
                  </div>
                ) : (
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div className="md:col-span-2 space-y-4">
                      {cart.map((item, idx) => (
                        <div key={idx} className="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                          <img src={item.product.images[0]} alt={item.product.name} className="w-20 h-20 rounded-xl object-cover" />
                          <div className="flex-grow">
                            <h4 className="font-bold text-gray-800">{item.product.name}</h4>
                            <p className="text-purple-600 font-bold mt-1">₹{item.product.selling_price}</p>
                            <div className="flex items-center gap-3 mt-3">
                              <div className="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                <button onClick={() => updateCartQty(item.product.id, -1)} className="px-2 py-1 bg-gray-50"><Minus className="w-3 h-3" /></button>
                                <span className="px-3 text-xs font-bold">{item.quantity}</span>
                                <button onClick={() => updateCartQty(item.product.id, 1)} className="px-2 py-1 bg-gray-50"><Plus className="w-3 h-3" /></button>
                              </div>
                            </div>
                          </div>
                          <button onClick={() => removeFromCart(item.product.id)} className="p-2 text-red-500 hover:bg-red-50 rounded-xl">
                            <Trash2 className="w-5 h-5" />
                          </button>
                        </div>
                      ))}
                    </div>

                    <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit space-y-4">
                      <h3 className="font-bold text-lg text-gray-900">Order Summary</h3>
                      <div className="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span className="font-semibold">₹{cartSubtotal}</span>
                      </div>
                      <div className="flex justify-between text-sm text-gray-600">
                        <span>Shipping</span>
                        <span className="text-green-600 font-semibold">FREE</span>
                      </div>
                      <hr className="border-gray-100" />
                      <div className="flex justify-between font-bold text-lg text-gray-900">
                        <span>Total</span>
                        <span className="text-purple-700">₹{cartSubtotal}</span>
                      </div>
                      <button 
                        onClick={() => setActivePage('checkout')}
                        className="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3.5 rounded-xl transition shadow-md"
                      >
                        Proceed to Checkout
                      </button>
                    </div>
                  </div>
                )}
              </div>
            )}

            {activePage === 'checkout' && (
              <div className="max-w-3xl mx-auto px-4 py-10">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-6">Checkout Details (Cash on Delivery)</h1>
                <form onSubmit={handlePlaceOrder} className="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                      <input 
                        type="text" 
                        required 
                        value={checkoutForm.customer_name} 
                        onChange={e => setCheckoutForm({...checkoutForm, customer_name: e.target.value})}
                        placeholder="Enter full name" 
                        className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" 
                      />
                    </div>
                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1">Mobile Number *</label>
                      <input 
                        type="tel" 
                        required 
                        value={checkoutForm.phone} 
                        onChange={e => setCheckoutForm({...checkoutForm, phone: e.target.value})}
                        placeholder="Enter 10-digit mobile number" 
                        className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" 
                      />
                    </div>
                  </div>

                  <div>
                    <label className="block text-sm font-medium text-gray-700 mb-1">Complete Address *</label>
                    <textarea 
                      required 
                      rows={3}
                      value={checkoutForm.address} 
                      onChange={e => setCheckoutForm({...checkoutForm, address: e.target.value})}
                      placeholder="House No., Building, Area, Street" 
                      className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none"
                    ></textarea>
                  </div>

                  <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1">City *</label>
                      <input 
                        type="text" 
                        required 
                        value={checkoutForm.city} 
                        onChange={e => setCheckoutForm({...checkoutForm, city: e.target.value})}
                        placeholder="City" 
                        className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" 
                      />
                    </div>
                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1">State *</label>
                      <input 
                        type="text" 
                        required 
                        value={checkoutForm.state} 
                        onChange={e => setCheckoutForm({...checkoutForm, state: e.target.value})}
                        placeholder="State" 
                        className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" 
                      />
                    </div>
                    <div>
                      <label className="block text-sm font-medium text-gray-700 mb-1">PIN Code *</label>
                      <input 
                        type="text" 
                        required 
                        value={checkoutForm.pincode} 
                        onChange={e => setCheckoutForm({...checkoutForm, pincode: e.target.value})}
                        placeholder="PIN Code" 
                        className="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-purple-500 outline-none" 
                      />
                    </div>
                  </div>

                  <div className="p-4 bg-purple-50 rounded-2xl border border-purple-100 flex items-center justify-between">
                    <div>
                      <h4 className="font-bold text-purple-900">Payment Method: Cash on Delivery (COD)</h4>
                      <p className="text-xs text-purple-600 mt-0.5">Pay cash when your order is delivered to your doorstep.</p>
                    </div>
                    <span className="font-extrabold text-lg text-purple-700">₹{cartSubtotal}</span>
                  </div>

                  <button type="submit" className="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 rounded-xl shadow-lg transition">
                    Place Order (COD)
                  </button>
                </form>
              </div>
            )}

            {activePage === 'confirmation' && lastPlacedOrder && (
              <div className="max-w-2xl mx-auto px-4 py-16 text-center">
                <div className="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                  <CheckCircle className="w-10 h-10" />
                </div>
                <h1 className="text-3xl font-extrabold text-gray-900">Order Placed Successfully!</h1>
                <p className="text-gray-600 mt-2">Thank you for shopping with FashionHub. Your order has been placed via Cash on Delivery.</p>
                <div className="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mt-8 text-left space-y-3">
                  <div className="flex justify-between">
                    <span className="text-gray-500">Order Number:</span>
                    <span className="font-bold text-purple-700">{lastPlacedOrder.orderNumber}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-gray-500">Total Amount:</span>
                    <span className="font-bold text-gray-800">₹{lastPlacedOrder.totalAmount}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-gray-500">Payment:</span>
                    <span className="font-bold text-gray-800">Cash on Delivery (COD)</span>
                  </div>
                </div>
                <button onClick={() => setActivePage('home')} className="mt-8 bg-purple-600 text-white font-semibold px-8 py-3.5 rounded-xl shadow-md">
                  Continue Shopping
                </button>
              </div>
            )}

            {activePage === 'about' && (
              <div className="max-w-4xl mx-auto px-4 py-12">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-6">About FashionHub</h1>
                <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-4 text-gray-700 leading-relaxed">
                  <p>Welcome to FashionHub, your trusted destination for trendy fashion at unbeatable prices. We operate a direct-to-consumer reselling model, hand-picking the finest styles from top manufacturers and bringing them straight to your doorstep.</p>
                  <p>Our commitment is centered around quality, affordability, and seamless customer service with Cash on Delivery across India.</p>
                </div>
              </div>
            )}

            {activePage === 'contact' && (
              <div className="max-w-4xl mx-auto px-4 py-12">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-6">Contact Us</h1>
                <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-8">
                  <div>
                    <h3 className="font-bold text-lg mb-2">Get in Touch</h3>
                    <p className="text-gray-600 text-sm mb-6">Have questions about your order or our reselling catalog? Reach out to our support team.</p>
                    <div className="space-y-3 text-sm text-gray-700">
                      <p><strong>Email:</strong> support@fashionhub.com</p>
                      <p><strong>Phone:</strong> +91 98765 43210</p>
                      <p><strong>Address:</strong> FashionHub Headquarters, New Delhi, India</p>
                    </div>
                  </div>
                  <form onSubmit={(e) => { e.preventDefault(); alert('Message sent successfully!'); }} className="space-y-4">
                    <input type="text" placeholder="Your Name" required className="w-full px-4 py-3 border rounded-xl outline-none" />
                    <input type="email" placeholder="Your Email" required className="w-full px-4 py-3 border rounded-xl outline-none" />
                    <textarea placeholder="Your Message" rows={4} required className="w-full px-4 py-3 border rounded-xl outline-none"></textarea>
                    <button type="submit" className="w-full bg-purple-600 text-white font-semibold py-3 rounded-xl">Send Message</button>
                  </form>
                </div>
              </div>
            )}

            {activePage === 'account' && (
              <div className="max-w-4xl mx-auto px-4 py-12">
                <h1 className="text-3xl font-extrabold text-gray-900 mb-6">My Account & Orders</h1>
                <div className="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 space-y-6">
                  <div className="flex justify-between items-center pb-6 border-b border-gray-100">
                    <div>
                      <h3 className="font-bold text-lg">Customer Profile</h3>
                      <p className="text-gray-500 text-sm">Manage your personal information and saved addresses.</p>
                    </div>
                    <span className="bg-purple-100 text-purple-700 font-bold text-xs px-3 py-1 rounded-full">Active Customer</span>
                  </div>
                  <div>
                    <h3 className="font-bold text-md mb-4">Recent Orders History</h3>
                    <div className="space-y-3">
                      {adminOrders.slice(0, 3).map((ord: any) => (
                        <div key={ord.id} className="p-4 bg-gray-50 rounded-xl flex justify-between items-center">
                          <div>
                            <span className="font-bold text-purple-700">{ord.order_number}</span>
                            <p className="text-xs text-gray-500 mt-0.5">{ord.customer_name} • ₹{ord.total_amount}</p>
                          </div>
                          <span className="bg-amber-100 text-amber-800 text-xs font-bold px-2.5 py-1 rounded-full">{ord.order_status}</span>
                        </div>
                      ))}
                    </div>
                  </div>
                </div>
              </div>
            )}
          </main>

          {/* Footer */}
          <footer className="bg-gray-900 text-white mt-20 pt-16 pb-12">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
              <div>
                <h3 className="text-xl font-bold text-purple-400 mb-4 flex items-center gap-2">
                  <ShoppingBag className="w-6 h-6" /> FashionHub
                </h3>
                <p className="text-gray-400 text-sm leading-relaxed">Your ultimate reselling destination for trendy clothing, footwear, and accessories with Cash on Delivery across India.</p>
              </div>
              <div>
                <h4 className="font-bold mb-4">Quick Links</h4>
                <ul className="space-y-2 text-sm text-gray-400">
                  <li><button onClick={() => setActivePage('home')} className="hover:text-white">Home</button></li>
                  <li><button onClick={() => setActivePage('shop')} className="hover:text-white">Shop</button></li>
                  <li><button onClick={() => setActivePage('about')} className="hover:text-white">About Us</button></li>
                  <li><button onClick={() => setActivePage('contact')} className="hover:text-white">Contact Us</button></li>
                </ul>
              </div>
              <div>
                <h4 className="font-bold mb-4">Customer Policies</h4>
                <ul className="space-y-2 text-sm text-gray-400">
                  <li><a href="#" className="hover:text-white">Privacy Policy</a></li>
                  <li><a href="#" className="hover:text-white">Terms & Conditions</a></li>
                  <li><a href="#" className="hover:text-white">Return & Refund Policy</a></li>
                  <li><a href="#" className="hover:text-white">Shipping & Delivery</a></li>
                </ul>
              </div>
              <div>
                <h4 className="font-bold mb-4">Contact Info</h4>
                <p className="text-gray-400 text-sm mb-2">New Delhi, India</p>
                <p className="text-gray-400 text-sm mb-2">support@fashionhub.com</p>
                <p className="text-gray-400 text-sm">+91 98765 43210</p>
              </div>
            </div>
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-gray-800 text-center text-xs text-gray-500">
              © 2026 FashionHub. All rights reserved. Built for professional reselling.
            </div>
          </footer>
        </>
      ) : (
        /* Admin Panel */
        <div className="flex min-h-screen bg-gray-900 text-white">
          {/* Admin Sidebar */}
          <div className="w-64 bg-gray-950 border-r border-gray-800 p-6 flex flex-col justify-between">
            <div>
              <div className="flex items-center gap-3 mb-8">
                <div className="w-9 h-9 rounded-xl bg-purple-600 flex items-center justify-center font-bold">
                  <ShieldCheck className="w-5 h-5 text-white" />
                </div>
                <div>
                  <h3 className="font-bold text-lg">Admin Panel</h3>
                  <p className="text-xs text-purple-400">FashionHub Management</p>
                </div>
              </div>

              <nav className="space-y-1.5 text-sm font-medium">
                <button 
                  onClick={() => setActivePage('admin_dashboard')} 
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl transition ${activePage === 'admin_dashboard' ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`}
                >
                  <LayoutDashboard className="w-4 h-4" /> Dashboard
                </button>
                <button 
                  onClick={() => setActivePage('admin_products')} 
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl transition ${activePage === 'admin_products' || activePage === 'admin_add_product' ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`}
                >
                  <Package className="w-4 h-4" /> Manage Products
                </button>
                <button 
                  onClick={() => setActivePage('admin_orders')} 
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl transition ${activePage === 'admin_orders' ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`}
                >
                  <FileText className="w-4 h-4" /> Orders
                </button>
                <button 
                  onClick={() => setActivePage('admin_customers')} 
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl transition ${activePage === 'admin_customers' ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`}
                >
                  <Users className="w-4 h-4" /> Customers
                </button>
                <button 
                  onClick={() => setActivePage('admin_settings')} 
                  className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl transition ${activePage === 'admin_settings' ? 'bg-purple-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white'}`}
                >
                  <Settings className="w-4 h-4" /> Settings
                </button>
              </nav>
            </div>

            <button 
              onClick={() => setCurrentView('shop')}
              className="flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition text-sm font-medium"
            >
              <LogOut className="w-4 h-4" /> Logout Admin
            </button>
          </div>

          {/* Admin Content Area */}
          <div className="flex-grow p-8 overflow-y-auto">
            {activePage === 'admin_dashboard' && adminStats && (
              <div className="space-y-8">
                <div className="flex justify-between items-center">
                  <h1 className="text-3xl font-bold">Admin Dashboard</h1>
                  <button 
                    onClick={() => setActivePage('admin_add_product')}
                    className="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-md transition"
                  >
                    <Plus className="w-4 h-4" /> Add New Product
                  </button>
                </div>

                {/* Top Metrics */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                  <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                    <div className="flex items-center justify-between">
                      <span className="text-gray-400 text-sm font-medium">Total Orders</span>
                      <Package className="w-5 h-5 text-purple-400" />
                    </div>
                    <h3 className="text-3xl font-extrabold mt-2">{adminStats.totalOrders}</h3>
                  </div>
                  <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                    <div className="flex items-center justify-between">
                      <span className="text-gray-400 text-sm font-medium">Total Sales</span>
                      <DollarSign className="w-5 h-5 text-green-400" />
                    </div>
                    <h3 className="text-3xl font-extrabold mt-2 text-green-400">₹{adminStats.totalSales}</h3>
                  </div>
                  <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                    <div className="flex items-center justify-between">
                      <span className="text-gray-400 text-sm font-medium">Total Products</span>
                      <Package className="w-5 h-5 text-blue-400" />
                    </div>
                    <h3 className="text-3xl font-extrabold mt-2">{adminStats.totalProducts}</h3>
                  </div>
                  <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                    <div className="flex items-center justify-between">
                      <span className="text-gray-400 text-sm font-medium">Gross Margin</span>
                      <DollarSign className="w-5 h-5 text-purple-400" />
                    </div>
                    <h3 className="text-3xl font-extrabold mt-2 text-purple-400">₹{adminStats.totalMargin}</h3>
                  </div>
                </div>

                {/* Recent Orders Table */}
                <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                  <h3 className="font-bold text-lg mb-4">Recent Orders (Manual Meesho Reselling Workflow)</h3>
                  <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                      <thead>
                        <tr className="border-b border-gray-800 text-gray-400">
                          <th className="pb-3">Order #</th>
                          <th className="pb-3">Customer</th>
                          <th className="pb-3">Phone</th>
                          <th className="pb-3">Amount</th>
                          <th className="pb-3">Status</th>
                          <th className="pb-3">Action</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-gray-800">
                        {adminOrders.map((ord: any) => (
                          <tr key={ord.id}>
                            <td className="py-3 font-bold text-purple-400">{ord.order_number}</td>
                            <td className="py-3">{ord.customer_name}</td>
                            <td className="py-3">{ord.phone}</td>
                            <td className="py-3 font-semibold">₹{ord.total_amount}</td>
                            <td className="py-3">
                              <span className="bg-purple-950 text-purple-300 border border-purple-800 text-xs font-bold px-2.5 py-1 rounded-full">
                                {ord.order_status}
                              </span>
                            </td>
                            <td className="py-3">
                              <select 
                                value={ord.order_status} 
                                onChange={(e) => updateOrderStatus(ord.id, e.target.value)}
                                className="bg-gray-900 border border-gray-700 text-xs rounded-lg px-2 py-1 text-white outline-none"
                              >
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Processing">Processing</option>
                                <option value="Ordered on Meesho">Ordered on Meesho</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Out for Delivery">Out for Delivery</option>
                                <option value="Delivered">Delivered</option>
                                <option value="Cancelled">Cancelled</option>
                              </select>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            )}

            {activePage === 'admin_products' && (
              <div className="space-y-6">
                <div className="flex justify-between items-center">
                  <h1 className="text-3xl font-bold">Manage Products (Reselling Catalog)</h1>
                  <button 
                    onClick={() => setActivePage('admin_add_product')}
                    className="bg-purple-600 hover:bg-purple-500 text-white px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-md transition"
                  >
                    <Plus className="w-4 h-4" /> Add New Product
                  </button>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                  {products.map((prod: any) => (
                    <div key={prod.id} className="bg-gray-950 p-4 rounded-2xl border border-gray-800 flex flex-col justify-between">
                      <div>
                        <img src={prod.images[0]} alt={prod.name} className="w-full h-48 object-cover rounded-xl mb-3" />
                        <h3 className="font-bold text-white">{prod.name}</h3>
                        <div className="mt-2 flex justify-between items-center text-sm">
                          <span className="text-purple-400 font-bold">Selling: ₹{prod.selling_price}</span>
                          <span className="text-gray-400">Buying: ₹{prod.buying_price}</span>
                        </div>
                        <div className="mt-1 text-xs text-green-400 font-semibold">
                          Gross Margin: ₹{prod.selling_price - prod.buying_price} ({Math.round(((prod.selling_price - prod.buying_price) / prod.selling_price) * 100)}%)
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            )}

            {activePage === 'admin_add_product' && (
              <div className="max-w-2xl bg-gray-950 p-8 rounded-3xl border border-gray-800 space-y-6">
                <h1 className="text-2xl font-bold">Add New Reselling Product</h1>
                <form onSubmit={handleAddProduct} className="space-y-4">
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Product Name *</label>
                    <input 
                      type="text" 
                      required 
                      value={newProd.name} 
                      onChange={e => setNewProd({...newProd, name: e.target.value})}
                      className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none focus:border-purple-600" 
                    />
                  </div>
                  <div className="grid grid-cols-2 gap-4">
                    <div>
                      <label className="block text-xs font-medium text-gray-400 mb-1">Buying Price (Meesho Price) *</label>
                      <input 
                        type="number" 
                        required 
                        value={newProd.buying_price} 
                        onChange={e => setNewProd({...newProd, buying_price: e.target.value})}
                        className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none focus:border-purple-600" 
                      />
                    </div>
                    <div>
                      <label className="block text-xs font-medium text-gray-400 mb-1">Selling Price *</label>
                      <input 
                        type="number" 
                        required 
                        value={newProd.selling_price} 
                        onChange={e => setNewProd({...newProd, selling_price: e.target.value})}
                        className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none focus:border-purple-600" 
                      />
                    </div>
                  </div>
                  {newProd.selling_price && newProd.buying_price && (
                    <div className="p-3 bg-purple-950/50 border border-purple-800 rounded-xl text-sm text-purple-300">
                      Calculated Gross Margin: ₹{Number(newProd.selling_price) - Number(newProd.buying_price)}
                    </div>
                  )}
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Image URL *</label>
                    <input 
                      type="text" 
                      required 
                      value={newProd.image_url} 
                      onChange={e => setNewProd({...newProd, image_url: e.target.value})}
                      className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none focus:border-purple-600" 
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Description *</label>
                    <textarea 
                      required 
                      rows={3}
                      value={newProd.short_desc} 
                      onChange={e => setNewProd({...newProd, short_desc: e.target.value})}
                      className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none focus:border-purple-600"
                    ></textarea>
                  </div>
                  <div className="flex gap-4 pt-4">
                    <button type="submit" className="flex-1 bg-purple-600 hover:bg-purple-500 text-white font-bold py-3.5 rounded-xl transition">Save Product</button>
                    <button type="button" onClick={() => setActivePage('admin_products')} className="bg-gray-800 hover:bg-gray-700 px-6 py-3.5 rounded-xl font-medium">Cancel</button>
                  </div>
                </form>
              </div>
            )}

            {activePage === 'admin_orders' && (
              <div className="space-y-6">
                <h1 className="text-3xl font-bold">Manage Orders</h1>
                <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                  <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                      <thead>
                        <tr className="border-b border-gray-800 text-gray-400">
                          <th className="pb-3">Order #</th>
                          <th className="pb-3">Customer</th>
                          <th className="pb-3">Phone</th>
                          <th className="pb-3">Address</th>
                          <th className="pb-3">Amount</th>
                          <th className="pb-3">Status</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-gray-800">
                        {adminOrders.map((ord: any) => (
                          <tr key={ord.id}>
                            <td className="py-3 font-bold text-purple-400">{ord.order_number}</td>
                            <td className="py-3">{ord.customer_name}</td>
                            <td className="py-3">{ord.phone}</td>
                            <td className="py-3 text-xs text-gray-400">{ord.address}, {ord.city} - {ord.pincode}</td>
                            <td className="py-3 font-semibold">₹{ord.total_amount}</td>
                            <td className="py-3">
                              <select 
                                value={ord.order_status} 
                                onChange={(e) => updateOrderStatus(ord.id, e.target.value)}
                                className="bg-gray-900 border border-gray-700 text-xs rounded-lg px-2 py-1 text-white outline-none"
                              >
                                <option value="Pending">Pending</option>
                                <option value="Confirmed">Confirmed</option>
                                <option value="Processing">Processing</option>
                                <option value="Ordered on Meesho">Ordered on Meesho</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Out for Delivery">Out for Delivery</option>
                                <option value="Delivered">Delivered</option>
                                <option value="Cancelled">Cancelled</option>
                              </select>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            )}

            {activePage === 'admin_customers' && (
              <div className="space-y-6">
                <h1 className="text-3xl font-bold">Customers Management</h1>
                <div className="bg-gray-950 p-6 rounded-2xl border border-gray-800">
                  <div className="overflow-x-auto">
                    <table className="w-full text-left text-sm">
                      <thead>
                        <tr className="border-b border-gray-800 text-gray-400">
                          <th className="pb-3">ID</th>
                          <th className="pb-3">Name</th>
                          <th className="pb-3">Email</th>
                          <th className="pb-3">Phone</th>
                          <th className="pb-3">Orders</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-gray-800">
                        {adminCustomers.map((cust: any) => (
                          <tr key={cust.id}>
                            <td className="py-3 text-purple-400 font-bold">#{cust.id}</td>
                            <td className="py-3 font-medium">{cust.name}</td>
                            <td className="py-3 text-gray-400">{cust.email}</td>
                            <td className="py-3 text-gray-400">{cust.phone || 'N/A'}</td>
                            <td className="py-3 font-semibold">{cust.order_count || 0}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            )}

            {activePage === 'admin_settings' && (
              <div className="max-w-xl bg-gray-950 p-8 rounded-3xl border border-gray-800 space-y-6">
                <h1 className="text-2xl font-bold">Website Settings</h1>
                <div className="space-y-4">
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Website Name</label>
                    <input type="text" defaultValue="FashionHub" className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none" />
                  </div>
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Support Email</label>
                    <input type="email" defaultValue="support@fashionhub.com" className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none" />
                  </div>
                  <div>
                    <label className="block text-xs font-medium text-gray-400 mb-1">Support Phone</label>
                    <input type="text" defaultValue="+91 98765 43210" className="w-full bg-gray-900 border border-gray-800 px-4 py-3 rounded-xl text-white outline-none" />
                  </div>
                  <button onClick={() => alert('Settings saved successfully!')} className="bg-purple-600 hover:bg-purple-500 text-white font-bold py-3 px-6 rounded-xl transition">Save Settings</button>
                </div>
              </div>
            )}
          </div>
        </div>
      )}
    </div>
  );
}
