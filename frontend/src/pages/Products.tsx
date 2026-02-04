import { useEffect, useState } from "react";
import { apiFetch } from "../api/api";
import { useCart } from "../cart/CartContext";

interface Product {
  id: number;
  name: string;
  price: number;
}

export default function Products() {
  const [products, setProducts] = useState<Product[]>([]);
  const { add } = useCart();

  useEffect(() => {
    apiFetch<Product[]>("/products").then(setProducts);
  }, []);

  return (
    <div>
      <h2>Catálogo</h2>

      {products.map(p => (
        <div key={p.id}>
          {p.name} - ${p.price}
          <button
            onClick={() =>
              add({
                productId: p.id,
                name: p.name,
                price: p.price,
                quantity: 1,
              })
            }
          >
            Agregar
          </button>
        </div>
      ))}
    </div>
  );
}
