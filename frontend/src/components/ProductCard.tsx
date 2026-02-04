type Product = {
  id: number;
  name: string;
  price: number;
  stock: number;
};

type ProductCardProps = {
  product: Product;
  onAddToCart: () => void; // ✅ callback desde App
};

export function ProductCard({ product, onAddToCart }: ProductCardProps) {
  return (
    <div className="card">
      <h3>{product.name}</h3>
      <div className="price">${product.price}</div>
      <div className="stock">Stock: {product.stock}</div>
      <button className="button" onClick={onAddToCart}>
        Agregar al carrito
      </button>
    </div>
  );
}
