import "./styles/main.css";
import { ProductCard } from "./components/ProductCard";
import { Cart } from "./pages/Cart";
import { useEffect, useState } from "react";
import { apiFetch } from "./api/api";

type Product = {
  id: number;
  name: string;
  price: number;
  stock: number;
};

type CartItem = Product & { quantity: number };

function App() {
  const [products, setProducts] = useState<Product[]>([]);
  const [cart, setCart] = useState<CartItem[]>([]);

  useEffect(() => {
    apiFetch<Product[]>("/products", {
      headers: {
        "X-USER-ID": "1",
        "X-ROLE": "ADMIN",
      },
    }).then(setProducts);
  }, []);

  // Función para agregar productos al carrito
  const addToCart = (product: Product) => {
    setCart((prev) => {
      const existing = prev.find((item) => item.id === product.id);
      if (existing) {
        return prev.map((item) =>
          item.id === product.id
            ? { ...item, quantity: Math.min(item.quantity + 1, product.stock) }
            : item
        );
      } else {
        return [...prev, { ...product, quantity: 1 }];
      }
    });
  };

  return (
    <div className="container">
      <div className="header">
        <h1>Productos</h1>
      </div>

      {products.length === 0 ? (
        <p className="empty">No hay productos disponibles</p>
      ) : (
        <div className="products-grid">
          {products.map((p) => (
            <ProductCard key={p.id} product={p} onAddToCart={() => addToCart(p)} />
          ))}
        </div>
      )}

      <Cart cart={cart} setCart={setCart} />
    </div>
  );
}

export default App;
