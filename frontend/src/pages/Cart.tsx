import { apiFetch } from "../api/api";

type CartItem = {
  id: number;
  name: string;
  price: number;
  stock: number;
  quantity: number;
};

type CartProps = {
  cart: CartItem[];
  setCart: React.Dispatch<React.SetStateAction<CartItem[]>>;
};

export function Cart({ cart, setCart }: CartProps) {
  const clear = () => setCart([]);

  const checkout = async () => {
    const order = await apiFetch<{ id: number }>("/orders", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-USER-ID": "1",
        "X-ROLE": "ADMIN",
      },
      body: JSON.stringify({ items: cart }),
    });

    await apiFetch(`/orders/${order.id}/checkout`, { method: "POST" });

    clear();
    alert("Pedido pagado");
  };

  return (
    <div className="cart">
      <h2>Carrito</h2>

      {cart.length === 0 ? (
        <p>El carrito está vacío</p>
      ) : (
        cart.map((i) => (
          <div key={i.id}>
            {i.name} x {i.quantity}
          </div>
        ))
      )}

      <button onClick={checkout} disabled={cart.length === 0}>
        Checkout
      </button>
      <button onClick={clear} disabled={cart.length === 0}>
        Vaciar carrito
      </button>
    </div>
  );
}
