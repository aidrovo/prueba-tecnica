import { useState } from "react";
import { useAuth } from "../auth/AuthContext";

export default function Login() {
  const { login } = useAuth();
  const [customerId, setCustomerId] = useState("");
  const [role, setRole] = useState<"ADMIN" | "CUSTOMER">("CUSTOMER");

  return (
    <div>
      <h2>Login</h2>

      <input
        placeholder="Customer ID"
        value={customerId}
        onChange={e => setCustomerId(e.target.value)}
      />

      <select value={role} onChange={e => setRole(e.target.value as any)}>
        <option value="CUSTOMER">Customer</option>
        <option value="ADMIN">Admin</option>
      </select>

      <button onClick={() => login(customerId, role)}>Entrar</button>
    </div>
  );
}
