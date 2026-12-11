const API_URL =
  import.meta.env.VITE_AUTH_API_URL || (import.meta.env.DEV ? "http://localhost:8080" : "") + "/api/login.php";

async function submitAuth(payload) {
  const response = await fetch(API_URL, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(payload),
  });
  const data = await response.json();

  if (!response.ok || !data.success) {
    throw new Error(data.message || "Authentication failed.");
  }

  return data;
}

export function loginCustomer({ email, password }) {
  return submitAuth({
    mode: "login",
    email,
    password,
  });
}

export function signupCustomer({
  username,
  telephone,
  email,
  password,
  address,
}) {
  return submitAuth({
    mode: "signup",
    username,
    telephone,
    email,
    password,
    address,
  });
}
