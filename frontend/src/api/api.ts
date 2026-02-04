export async function apiFetch<T>(
  url: string,
  options?: RequestInit
): Promise<T> {
  const res = await fetch(`http://localhost:8000${url}`, {
    headers: {
      "Content-Type": "application/json",
      "X-USER-ID": "1",
      "X-ROLE": "ADMIN",
      ...options?.headers,
    },
    ...options,
  });

  if (!res.ok) {
    throw new Error("API Error");
  }

  return res.json();
}
