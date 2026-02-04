import { createContext, useContext, useState } from "react";

type Role = "ADMIN" | "CUSTOMER";

interface AuthState {
  customerId: string;
  role: Role;
}

interface AuthContextType {
  auth: AuthState | null;
  login: (customerId: string, role: Role) => void;
  logout: () => void;
}

const AuthContext = createContext<AuthContextType>({} as AuthContextType);

export const AuthProvider = ({ children }: { children: React.ReactNode }) => {
  const [auth, setAuth] = useState<AuthState | null>(
    JSON.parse(localStorage.getItem("auth") || "null")
  );

  const login = (customerId: string, role: Role) => {
    const data = { customerId, role };
    localStorage.setItem("auth", JSON.stringify(data));
    setAuth(data);
  };

  const logout = () => {
    localStorage.removeItem("auth");
    setAuth(null);
  };

  return (
    <AuthContext.Provider value={{ auth, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = () => useContext(AuthContext);
